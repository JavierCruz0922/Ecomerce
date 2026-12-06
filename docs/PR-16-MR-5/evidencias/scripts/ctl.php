<?php

// Crea o elimina únicamente un esquema temporal ecomerce_conc_<hex> en kicf_development.
// Uso: php ctl.php create | php ctl.php drop <schema>

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$root = getcwd();
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$connection = DB::connection();
if ($connection->getDriverName() !== 'pgsql' || $connection->getDatabaseName() !== 'kicf_development') {
    fwrite(STDERR, "Se requiere pgsql/kicf_development.\n");
    exit(2);
}

if (($argv[1] ?? '') === 'create') {
    $schema = 'ecomerce_conc_'.bin2hex(random_bytes(6));
    $connection->statement('CREATE SCHEMA "'.$schema.'"');
    echo $schema, "\n";
    exit(0);
}

if (($argv[1] ?? '') === 'drop' && preg_match('/^ecomerce_conc_[0-9a-f]{12}$/', $argv[2] ?? '') === 1) {
    $connection->statement('DROP SCHEMA "'.$argv[2].'" CASCADE');
    echo "Esquema temporal {$argv[2]} eliminado.\n";
    exit(0);
}

fwrite(STDERR, "Uso inválido.\n");
exit(2);
