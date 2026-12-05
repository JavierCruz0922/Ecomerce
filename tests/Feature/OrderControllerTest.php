<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_checkout_redirects_to_login_and_returns_to_the_order_review(): void
    {
        $product = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $user = User::factory()->create(['password' => 'password']);

        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $this->post(route('orders.store'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('shopping_cart', [$product->id => 2]);
        $this->get(route('orders.create'))->assertRedirect(route('login'));
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(4, $product->fresh()->stock);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('orders.create'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('orders.create'))
            ->assertOk()
            ->assertSee('Confirmar pedido')
            ->assertSee('$ 2.400 COP')
            ->assertSee('no realiza pagos');
    }

    public function test_confirmation_uses_database_prices_records_snapshots_and_decrements_inventory(): void
    {
        $notebook = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $pen = $this->createProduct('PAP002', 'Bolígrafo', 2500, 3);

        $this->post(route('cart.store'), [
            'product_id' => $notebook->id,
            'quantity' => 2,
            'price_cop' => 1,
        ])->assertRedirect();
        $this->post(route('cart.store'), [
            'product_id' => $pen->id,
            'quantity' => 1,
            'price_cop' => 1,
        ])->assertRedirect();

        $notebook->update(['price_cop' => 1400]);
        $user = User::factory()->create(['password' => 'password']);
        $this->get(route('orders.create'))->assertRedirect(route('login'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('orders.create'));

        $checkout = $this->get(route('orders.create'))
            ->assertOk()
            ->assertSee('$ 5.300 COP')
            ->assertSeeHtml('name="checkout_token"');

        $confirmation = ['checkout_token' => $checkout->viewData('checkoutToken')];
        $response = $this->post(route('orders.store'), $confirmation);
        $order = Order::query()->with('items')->sole();
        $response->assertRedirect(route('orders.show', $order))
            ->assertSessionMissing('shopping_cart');
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame([
            ['product_sku' => 'PAP001', 'product_name' => 'Cuaderno', 'quantity' => 2, 'unit_price_cop' => 1400],
            ['product_sku' => 'PAP002', 'product_name' => 'Bolígrafo', 'quantity' => 1, 'unit_price_cop' => 2500],
        ], $order->items->sortBy('product_sku')->map(static fn (OrderItem $item): array => [
            'product_sku' => $item->product_sku,
            'product_name' => $item->product_name,
            'quantity' => $item->quantity,
            'unit_price_cop' => $item->unit_price_cop,
        ])->values()->all());
        $this->assertSame(2, $notebook->fresh()->stock);
        $this->assertSame(2, $pen->fresh()->stock);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Pedido #'.$order->id)
            ->assertSee('$ 5.300 COP');

        $this->post(route('orders.store'), $confirmation)
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHasNoErrors();

        $this->withSession([
            'shopping_cart' => [$notebook->id => 2, $pen->id => 1],
            'shopping_cart_checkout_token' => $confirmation['checkout_token'],
        ])->post(route('orders.store'), $confirmation)
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionMissing('shopping_cart');

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(2, $notebook->fresh()->stock);
        $this->assertSame(2, $pen->fresh()->stock);
    }

    public function test_replaying_a_confirmation_preserves_a_new_cart_and_allows_a_new_order(): void
    {
        $product = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $this->actingAs(User::factory()->create());
        $cartItem = ['product_id' => $product->id, 'quantity' => 1];

        $this->post(route('cart.store'), $cartItem);
        $initialToken = $this->get(route('orders.create'))->assertOk()->viewData('checkoutToken');
        $this->assertSame($initialToken, $this->get(route('orders.create'))->assertOk()->viewData('checkoutToken'));
        $this->post(route('orders.store'), ['checkout_token' => $initialToken])->assertRedirect();
        $order = Order::query()->sole();

        $this->post(route('cart.store'), $cartItem);
        $newToken = $this->get(route('orders.create'))->assertOk()->viewData('checkoutToken');
        $this->assertNotSame($initialToken, $newToken);
        $this->post(route('orders.store'), ['checkout_token' => $initialToken])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('shopping_cart', [$product->id => 1]);
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(3, $product->fresh()->stock);

        $this->post(route('orders.store'), ['checkout_token' => $newToken])
            ->assertRedirect(route('orders.show', Order::query()->where('checkout_token', $newToken)->sole()));
        $this->assertDatabaseCount('orders', 2);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_a_cart_change_invalidates_an_unsubmitted_confirmation(): void
    {
        $product = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $this->actingAs(User::factory()->create());
        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1]);
        $oldToken = $this->get(route('orders.create'))->assertOk()->viewData('checkoutToken');

        $this->put(route('cart.update', $product->sku), ['quantity' => 2])->assertRedirect(route('cart.index'));
        $this->from(route('orders.create'))->post(route('orders.store'), ['checkout_token' => $oldToken])
            ->assertRedirect(route('orders.create'))
            ->assertSessionHasErrors('cart')
            ->assertSessionHas('shopping_cart', [$product->id => 2]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_stock_changes_before_confirmation_reject_the_order_and_preserve_the_cart(): void
    {
        $product = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $user = User::factory()->create();

        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 3])
            ->assertRedirect();
        $token = $this->actingAs($user)->get(route('orders.create'))->assertOk()->viewData('checkoutToken');
        $product->update(['stock' => 2]);

        $this->from(route('orders.create'))->post(route('orders.store'), ['checkout_token' => $token])
            ->assertRedirect(route('orders.create'))
            ->assertSessionHasErrors([
                'cart' => 'El inventario de Cuaderno cambió. Quedan 2 unidades; ajusta el carrito.',
            ])
            ->assertSessionHas('shopping_cart', [$product->id => 3]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_failed_item_creation_rolls_back_order_items_and_inventory(): void
    {
        $first = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $second = $this->createProduct('PAP002', 'Bolígrafo', 2500, 3);
        $user = User::factory()->create();

        $this->post(route('cart.store'), ['product_id' => $first->id, 'quantity' => 1]);
        $this->post(route('cart.store'), ['product_id' => $second->id, 'quantity' => 1]);
        $token = $this->actingAs($user)->get(route('orders.create'))->assertOk()->viewData('checkoutToken');

        Event::listen('eloquent.creating: '.OrderItem::class, static function (OrderItem $item) use ($second): void {
            if ($item->product_id === $second->id) {
                throw new \RuntimeException('Simulated order-item persistence failure.');
            }
        });

        $this->from(route('orders.create'))->post(route('orders.store'), ['checkout_token' => $token])
            ->assertServerError()
            ->assertSessionHas('shopping_cart', [$first->id => 1, $second->id => 1])
            ->assertSessionHas('shopping_cart_checkout_token', $token);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame(4, $first->fresh()->stock);
        $this->assertSame(3, $second->fresh()->stock);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $product = $this->createProduct('PAP001', 'Cuaderno', 1200, 4);
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $order = Order::create(['user_id' => $owner->id]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_sku' => $product->sku,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price_cop' => $product->price_cop,
        ]);

        $this->actingAs($otherCustomer)->get(route('orders.show', $order))->assertNotFound();
    }

    private function createProduct(string $sku, string $name, int $price, int $stock): Product
    {
        return Category::firstOrCreate(['name' => 'Material escolar'])->products()->create([
            'sku' => $sku,
            'name' => $name,
            'color' => 'Azul',
            'material' => 'Papel',
            'description' => 'Producto de prueba',
            'image_path' => 'PAP001.jpg',
            'price_cop' => $price,
            'stock' => $stock,
        ]);
    }
}
