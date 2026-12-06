# Confirmación manual de T04/P13

[Tarea T04](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/4) · [PR #15](https://github.com/JavierCruz0922/Ecomerce/pull/15) · [MR !4](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/4)

## Obtener la versión exacta

En la solicitud que vas a revisar, abre **Commits** y compara el SHA completo del último commit con el **SHA final de la rama de origen** de la descripción. Si difieren, solicita la versión correcta al autor antes de ejecutar pruebas.

### Sin Git

1. Inicia sesión en GitHub o GitLab con tu cuenta de revisor y abre el [PR #15](https://github.com/JavierCruz0922/Ecomerce/pull/15) o el [MR !4](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/4).
2. En **Pruebas y evidencias** de la descripción, pulsa **Descargar ZIP del SHA final**. Comprueba que la URL incluye el SHA completo que verificaste en **Commits**. Los enlaces de la descripción se fijan después de publicar cada versión para que identifiquen su commit exacto.
3. Extrae el ZIP en una carpeta nueva de pruebas. La carpeta extraída empieza por `Ecomerce-` en GitHub o `ecomerce-` en GitLab y su nombre incluye el SHA de la descarga. Abre en VS Code la carpeta que contiene `artisan`, `composer.json` y `docs/PR-15-MR-4/`.
4. Abre **Terminal → New Terminal** y selecciona PowerShell. Conserva una captura del SHA en **Commits** y del nombre de la carpeta extraída para adjuntarla a tu revisión.

### Con Git

Usa una copia de trabajo limpia y comprueba que `git rev-parse HEAD` devuelve el SHA final de la solicitud.

## Preparar y ejecutar las pruebas

1. Usa PHP 8.5 con PDO SQLite, Composer y una versión de Node compatible con el proyecto. La comprobación dirigida de PostgreSQL requiere PDO PostgreSQL. Prepara los recursos desde la carpeta que contiene `artisan`. Si un comando falla, detente y conserva la salida.

   ```powershell
   composer install --no-interaction
   npm.cmd ci
   npm.cmd run build
   ```

2. Ejecuta el bloque de [SQLite aislado](../PLAN_PRUEBAS.md#ejecutar-phpunit-en-sqlite-aislado). Comprueba que confirma SQLite en memoria antes de ejecutar la suite y que PHPUnit termina con código 0.
3. Si dispones de la conexión local autorizada a `kicf_development`, ejecuta `php tests/run-postgres-tests.php`. El runner crea y elimina un esquema temporal. Comprueba la salida 0 y la eliminación del esquema.
4. Para reproducir la interfaz, usa una terminal PowerShell exclusiva en esa copia limpia. Este bloque crea un archivo SQLite de prueba con un catálogo inicial y dos usuarios sintéticos locales. La contraseña de ambos es la que genera `UserFactory` en este repositorio (`password`), solo para esta réplica. Sirve la aplicación en loopback.

   ```powershell
   $testDb = Join-Path ([IO.Path]::GetTempPath()) ("ecomerce-t04-" + [guid]::NewGuid() + ".sqlite")
   New-Item -ItemType File -Path $testDb | Out-Null
   $env:APP_ENV = 'local'
   $env:APP_KEY = 'base64:' + (php -r 'echo base64_encode(random_bytes(32));')
   $env:DB_CONNECTION = 'sqlite'
   $env:DB_DATABASE = $testDb
   $env:DB_URL = 'null'
   $env:SESSION_DRIVER = 'file'
   $env:CACHE_STORE = 'array'
   php artisan migrate --no-interaction
   if ($LASTEXITCODE) { throw 'No se pudo preparar SQLite' }
   php artisan db:seed --class=KicfCatalogSeeder --no-interaction
   if ($LASTEXITCODE) { throw 'No se pudo preparar el catálogo' }
   $fixtures = @'
   <?php
   require 'vendor/autoload.php';
   $app = require 'bootstrap/app.php';
   $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
   $db = Illuminate\Support\Facades\DB::connection();
   if ($db->getDriverName() !== 'sqlite' || $db->getDatabaseName() !== getenv('DB_DATABASE')) {
       exit(2);
   }
   App\Models\User::factory()->admin()->create(['email' => 'admin@example.test']);
   App\Models\User::factory()->create(['email' => 'cliente@example.test']);
   '@
   $fixtures | php
   if ($LASTEXITCODE) { throw 'No se pudieron preparar los usuarios sintéticos' }
   php artisan serve --host=127.0.0.1 --port=8764 --no-interaction
   ```

| Caso | Acción | Resultado esperado |
| --- | --- | --- |
| QA-15 · Invitado | Abre Inicio, luego navega directamente a `/administracion/productos`. | Inicio oculta Administración. El panel redirige a inicio de sesión. |
| QA-15 · Cliente | Entra con `cliente@example.test` y repite la visita directa. | Inicio oculta Administración y la URL responde 403. |
| QA-16 · Administrador | Entra con `admin@example.test`. Desde Inicio pulsa Tab hasta Administración y luego Enter. Repite a 390 px de ancho. | El foco visible llega al enlace, Administración figura como página activa y el formulario y la lista se ajustan a la ventana. |
| QA-16 · Alta/retiro | Crea `QA-P13-001` con nombre «Libreta de prueba», categoría existente, color Verde, material Papel, descripción «Prueba T04», precio 3500 y stock 2. Intenta repetir el SKU. Luego retira la libreta. | El alta aparece en la lista y en el catálogo. Se rechaza el duplicado. La ficha retirada devuelve 404. |
| QA-16 · Historial | Reproduce `test_retirement_hides_the_product_and_preserves_order_history` mediante el filtro de PHPUnit. | Se conserva la línea del pedido con ID del producto, SKU, nombre, cantidad y precio previos. |

Detén el servidor con Ctrl+C cuando termines. Registra lo que hayas reproducido con el modelo de [notas de revisión](NOTAS_REVISION.md).

Desde Inicio, comprueba que Carrito sigue visible para invitados y clientes y que Administración solo se muestra con el rol autorizado. Con un producto en el carrito, comprueba que un invitado que intenta abrir `/pedido` se redirige a inicio de sesión. Consulta los [resultados de la conciliación](RESULTADOS_PRUEBAS.md#revalidación-de-la-conciliación).
