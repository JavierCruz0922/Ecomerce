<?php

// Prueba de concurrencia QA-19 para T07: dos procesos PHP independientes (dos conexiones PostgreSQL)
// llaman a ShoppingCart::checkout() al mismo instante dentro de un esquema temporal.
// Uso (cwd = raíz Laravel, DB_SEARCH_PATH = esquema temporal):
//   php conc.php setup <stock>           -> imprime JSON con ids
//   php conc.php buy <userId> <productId> <qty> <token> <startEpochMs>
//   php conc.php verify <productId>

declare(strict_types=1);

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ShoppingCart;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$root = getcwd();
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['session.driver' => 'array', 'cache.default' => 'array']);

$connection = DB::connection();
$schema = getenv('DB_SEARCH_PATH');
if ($connection->getDriverName() !== 'pgsql' || $connection->getDatabaseName() !== 'kicf_development'
    || ! is_string($schema) || ! str_starts_with($schema, 'ecomerce_conc_')) {
    fwrite(STDERR, "Conexión no aislada; se detiene.\n");
    exit(2);
}
$current = $connection->selectOne('select current_schema() as s')->s;
if ($current !== $schema) {
    fwrite(STDERR, "current_schema={$current} no coincide con {$schema}; se detiene.\n");
    exit(2);
}

$mode = $argv[1] ?? '';

if ($mode === 'setup') {
    $stock = (int) $argv[2];
    $category = Category::create(['name' => 'Concurrencia']);
    $product = $category->products()->create([
        'sku' => 'CONC01', 'name' => 'Producto sintético', 'color' => 'Azul', 'material' => 'Papel',
        'description' => 'Dato sintético de concurrencia', 'image_path' => 'none.png',
        'price_cop' => 1000, 'stock' => $stock,
    ]);
    $users = User::factory()->count(2)->create();
    echo json_encode(['product' => $product->id, 'users' => $users->pluck('id')->all()]), "\n";
    exit(0);
}

if ($mode === 'buy') {
    [$userId, $productId, $qty, $token, $start] = array_slice($argv, 2, 5);
    session()->put('shopping_cart', [(int) $productId => (int) $qty]);
    session()->put('shopping_cart_checkout_token', $token);
    $cart = app(ShoppingCart::class);
    DB::connection()->getPdo(); // abre la conexión antes de la barrera
    while ((int) (microtime(true) * 1000) < (int) $start) {
        usleep(500);
    }
    $t0 = microtime(true);
    try {
        $order = $cart->checkout((int) $userId, $token);
        $ms = round((microtime(true) - $t0) * 1000);
        echo 'pid='.getmypid()." OK order_id={$order->id} recien_creado=".($order->wasRecentlyCreated ? 'si' : 'no')." ms={$ms}\n";
    } catch (Throwable $e) {
        $ms = round((microtime(true) - $t0) * 1000);
        $msg = method_exists($e, 'errors') ? json_encode($e->errors(), JSON_UNESCAPED_UNICODE) : $e->getMessage();
        echo 'pid='.getmypid().' RECHAZO '.class_basename($e)." {$msg} ms={$ms}\n";
    }
    exit(0);
}

if ($mode === 'verify') {
    $product = Product::withTrashed()->find((int) $argv[2]);
    echo json_encode([
        'stock_final' => $product->stock,
        'pedidos' => Order::count(),
        'lineas' => DB::table('order_items')->count(),
        'unidades_vendidas' => (int) DB::table('order_items')->sum('quantity'),
    ]), "\n";
    exit(0);
}

fwrite(STDERR, "Modo desconocido\n");
exit(2);
