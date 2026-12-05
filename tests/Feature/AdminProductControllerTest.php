<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_migration_preserves_existing_users_and_defaults_to_customer(): void
    {
        $user = User::factory()->create();
        $migration = '2026_12_05_230618_add_is_admin_to_users_table';
        $path = "database/migrations/{$migration}.php";
        $batch = DB::table('migrations')->where('migration', $migration)->value('batch');

        $this->artisan('migrate:rollback', ['--batch' => $batch, '--path' => [$path]])->assertSuccessful();
        $this->assertFalse(Schema::hasColumn('users', 'is_admin'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => $user->email]);

        $this->artisan('migrate', ['--path' => [$path]])->assertSuccessful();
        $this->assertFalse($user->refresh()->is_admin);
    }

    public function test_guest_is_redirected_to_login_for_all_panel_operations(): void
    {
        $attributes = $this->productAttributes();
        $product = Product::create($attributes + ['image_path' => '']);

        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
        $this->post(route('admin.products.store'), $attributes)->assertRedirect(route('login'));
        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('login'));

        $this->assertNotSoftDeleted($product);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_registration_cannot_grant_admin_access_or_reach_product_operations(): void
    {
        $attributes = $this->productAttributes();
        $product = Product::create($attributes + ['image_path' => '']);

        $this->post(route('register.store'), [
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.test',
            'password' => 'contrasena-de-prueba',
            'password_confirmation' => 'contrasena-de-prueba',
            'is_admin' => true,
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertFalse(User::query()->where('email', 'cliente@example.test')->sole()->is_admin);
        $this->get(route('home'))->assertOk()->assertDontSee('Administración');
        $this->get(route('admin.products.index'))->assertForbidden();
        $this->post(route('admin.products.store'), ['sku' => 'OTRO-SKU'] + $attributes)->assertForbidden();
        $this->delete(route('admin.products.destroy', $product))->assertForbidden();

        $this->assertNotSoftDeleted($product);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_can_open_the_panel_from_home_and_add_a_product_with_exact_price(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $attributes = ['price_cop' => '9007199254740993', 'stock' => '0'] + $this->productAttributes();

        $url = route('admin.products.index');
        $this->get(route('home'))->assertOk()->assertSeeHtml('href="'.$url.'"');
        $this->get($url)->assertOk()
            ->assertSeeInOrder([$url, 'aria-current="page"', 'Administración'], false)
            ->assertSeeHtml('name="_token"');

        $this->post(route('admin.products.store'), $attributes)
            ->assertRedirect($url)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['image_path' => '', 'deleted_at' => null] + $attributes);
        $this->get($url)->assertOk()
            ->assertSee($attributes['name'])
            ->assertSeeHtml('href="'.route('catalog.show', $attributes['sku']).'"');
        $this->get(route('catalog.show', $attributes['sku']))->assertOk()
            ->assertSee('9.007.199.254.740.993');
    }

    public function test_invalid_category_stock_price_and_sku_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->from(route('admin.products.index'))->post(route('admin.products.store'), [
            'category_id' => 9999,
            'price_cop' => '12.50',
            'stock' => '-1',
            'sku' => ['formato no válido'],
        ] + $this->productAttributes())
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHasErrors(['category_id', 'price_cop', 'stock', 'sku']);

        $this->withCookie(config('session.cookie'), session()->getId())
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Selecciona una categoría existente.');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_active_and_retired_skus_cannot_be_reused(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $attributes = $this->productAttributes();
        $product = Product::create($attributes + ['image_path' => '']);

        $this->post(route('admin.products.store'), $attributes)->assertSessionHasErrors('sku');
        $product->delete();
        $this->post(route('admin.products.store'), $attributes)->assertSessionHasErrors('sku');

        $this->assertDatabaseCount('products', 1);
        $this->assertSoftDeleted($product);
    }

    public function test_retirement_hides_the_product_and_preserves_order_history(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $product = Product::create($this->productAttributes() + ['image_path' => '']);
        $order = Order::create(['user_id' => User::factory()->create()->id]);
        $snapshot = [
            'product_id' => $product->id,
            'product_sku' => $product->sku,
            'product_name' => 'Nombre al confirmar',
            'quantity' => 2,
            'unit_price_cop' => 3000,
        ];
        $item = $order->items()->create($snapshot);

        $this->get(route('admin.products.index'))->assertOk()
            ->assertSeeHtml('name="_method" value="DELETE"');
        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->get(route('catalog.show', $product->sku))->assertNotFound();
        $this->get(route('catalog.index'))->assertOk()->assertDontSee($product->name);
        $this->assertSoftDeleted($product);
        $this->assertDatabaseHas('order_items', ['id' => $item->id, 'order_id' => $order->id] + $snapshot);
        $this->assertTrue($item->fresh()->product->is($product));
    }

    /** @return array{category_id: int, sku: string, name: string, color: string, material: string, description: string, price_cop: int, stock: int} */
    private function productAttributes(): array
    {
        return [
            'category_id' => Category::create(['name' => 'Pruebas de papelería'])->id,
            'sku' => 'ADMIN-PRUEBA-01',
            'name' => 'Libreta sintética',
            'color' => 'Verde',
            'material' => 'Papel',
            'description' => 'Artículo sintético para pruebas.',
            'price_cop' => 3500,
            'stock' => 12,
        ];
    }
}
