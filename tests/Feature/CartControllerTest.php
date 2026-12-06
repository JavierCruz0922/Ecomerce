<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_product_and_view_server_calculated_total(): void
    {
        $product = $this->createProduct(price: 1500, stock: 5);

        $this->from(route('catalog.index'))->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => '2',
            'price_cop' => 1,
        ])->assertRedirect(route('catalog.index'))
            ->assertSessionHas('status', 'Producto agregado al carrito.');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('$ 3.000 COP')
            ->assertSee('Continuar al pedido')
            ->assertDontSee('name="price_cop"')
            ->assertSessionHas('shopping_cart', [$product->id => 2]);

        $this->assertSame(5, $product->fresh()->stock);
    }

    #[DataProvider('invalidQuantities')]
    public function test_invalid_quantities_are_rejected_without_changing_cart(mixed $quantity, string $message): void
    {
        $product = $this->createProduct(price: 800, stock: 4);

        $this->from(route('cart.index'))->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => $quantity,
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors(['quantity' => $message])
            ->assertSessionMissing('shopping_cart');

        $this->assertSame(4, $product->fresh()->stock);
    }

    public static function invalidQuantities(): array
    {
        return [
            'zero' => [0, 'La cantidad debe ser de al menos una unidad.'],
            'negative' => [-1, 'La cantidad debe ser de al menos una unidad.'],
            'fractional' => [1.5, 'La cantidad debe ser un número entero.'],
            'text' => ['muchas', 'La cantidad debe ser un número entero.'],
        ];
    }

    public function test_repeated_additions_cannot_exceed_inventory_and_keep_valid_quantity(): void
    {
        $product = $this->createProduct(price: 800, stock: 3);

        $this->from(route('catalog.index'))
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect(route('catalog.index'));

        $this->from(route('cart.index'))->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors([
                'quantity' => "Solo hay 3 unidades disponibles de {$product->name}.",
            ]);

        $this->assertSame(3, $product->fresh()->stock);
        $this->get(route('cart.index'))
            ->assertSessionHas('shopping_cart', [$product->id => 2])
            ->assertSeeHtml('value="2"')
            ->assertSee('$ 1.600 COP');
    }

    public function test_customer_can_update_and_remove_a_cart_item(): void
    {
        $product = $this->createProduct(price: 1000, stock: 5);
        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);

        $this->put(route('cart.update', $product->sku), ['quantity' => 3])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Cantidad actualizada.');

        $this->get(route('cart.index'))->assertSeeHtml('value="3"')->assertSee('$ 3.000 COP');

        $this->delete(route('cart.destroy', $product->id))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Producto eliminado del carrito.')
            ->assertSessionMissing('shopping_cart');

        $this->get(route('cart.index'))->assertSee('Tu carrito está vacío.');
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_editing_quantity_above_inventory_keeps_previous_valid_quantity(): void
    {
        $product = $this->createProduct(price: 1000, stock: 3);
        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);

        $this->from(route('cart.index'))->put(route('cart.update', $product->sku), ['quantity' => 4])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors([
                'quantity' => "Solo hay 3 unidades disponibles de {$product->name}.",
            ])
            ->assertSessionHas('shopping_cart', [$product->id => 2]);

        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_retired_products_cannot_be_added_to_the_cart(): void
    {
        $product = $this->createProduct(price: 1000, stock: 3);
        $product->delete();

        $this->from(route('catalog.index'))->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('catalog.index'))
            ->assertSessionHasErrors(['product_id' => 'El producto ya no está disponible.'])
            ->assertSessionMissing('shopping_cart');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    }

    public function test_guest_cart_survives_login_and_remains_available_to_the_customer(): void
    {
        $product = $this->createProduct(price: 1200, stock: 4);
        $user = User::factory()->create(['password' => 'password']);

        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('$ 2.400 COP')
            ->assertSessionHas('shopping_cart', [$product->id => 2]);
    }

    private function createProduct(int $price, int $stock): Product
    {
        return Category::create(['name' => 'Material escolar'])->products()->create([
            'sku' => 'PAP001',
            'name' => 'Cuaderno de prueba',
            'color' => 'Azul',
            'material' => 'Papel',
            'description' => 'Producto de prueba',
            'image_path' => 'PAP001.jpg',
            'price_cop' => $price,
            'stock' => $stock,
        ]);
    }
}
