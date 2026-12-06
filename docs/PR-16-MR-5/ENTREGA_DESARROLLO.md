# Entrega de desarrollo · T07/P11–P12

**Desarrollo finalizado — pendiente de validación independiente por Claude.**

Tarea académica [T07](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7), requisitos **R05, R06 y R09**. Permite preparar un carrito, revisar el total en COP y confirmar un pedido autenticado sin pagos. Las confirmaciones repetidas de la misma revisión del carrito devuelven el pedido ya creado.

- [PR #16](https://github.com/JavierCruz0922/Ecomerce/pull/16) · `github/javiercruz0922/issue-7-carrito-pedidos`
- [MR !5](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5) · `gitlab/javiercruz0922/issue-7-carrito-pedidos`
- SHA funcional común `622c42f9dbf79410d328747a26ef47c525b602d9`. Base `c979a8d03df68dfc66f9b47f69dfb153e63fe9da`.

## Implementación y archivos

- `app/Http/Controllers/CartController.php`, `app/Http/Controllers/OrderController.php`, `app/Services/ShoppingCart.php` y `routes/web.php` gestionan el carrito de sesión, el acceso autenticado al checkout, los importes a partir de datos del servidor, y la consulta del pedido únicamente por su dueño.
- `app/Models/Order.php` y `database/migrations/2026_12_05_235411_add_checkout_token_to_orders_table.php` guardan un UUID de confirmación y aplican unicidad por usuario y token. Los pedidos existentes conservan el campo nulo y sus datos. Se debe aplicar la migración antes de habilitar el flujo.
- Un cambio efectivo del carrito invalida su confirmación anterior. El token de una confirmación exitosa recupera el mismo pedido incluso al regresar con un carrito distinto. La creación del pedido, sus líneas y el descuento ocurren dentro de la misma transacción. La unicidad resuelve peticiones repetidas y los bloqueos de productos toman las filas por ID para revalidar existencias antes de descontar.
- `resources/views/cart/index.blade.php`, `resources/views/orders/create.blade.php`, `resources/views/orders/show.blade.php`, `resources/views/catalog/show.blade.php`, `resources/views/livewire/product-catalog.blade.php` y `resources/views/components/store-navigation.blade.php` conectan detalle, catálogo, carrito y pedido.
- `tests/Feature/CartControllerTest.php`, `tests/Feature/OrderControllerTest.php`, `tests/Feature/StoreNavigationTest.php` y `tests/Feature/CatalogSchemaTest.php` cubren el flujo y ajustan la prueba de rollback del catálogo al lote real de su migración.

## Dependencias y aceptación

P08 está disponible en `main` por el PR #9. El esquema y el catálogo (T02 y T05) están disponibles. T04/P13 continúa en inspección por [PR #15](https://github.com/JavierCruz0922/Ecomerce/pull/15) y [MR !4](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/4). Para una prueba integrada específica, usa un worktree desechable con los SHA funcionales de T07 y de P13 (`519b5ad6403830f82b4b2edceaa238c69c249590`). Conserva la publicación de T07 separada. Coordina con JCBM los criterios de la interfaz T08.

| Caso para Claude | Resultado esperado |
| --- | --- |
| Agregar, modificar y retirar desde el catálogo y carrito | Cantidad persistente en sesión, subtotales y total exactos, precios tomados de la base. |
| Cantidades inválidas, inventario insuficiente o producto retirado | Rechazo sin descuento ni pedido incompleto. |
| Confirmación sin sesión | Redirección al acceso; inventario y pedidos intactos. |
| Reintento con el mismo token y usuario, también tras preparar un nuevo carrito | Mismo ID, un solo pedido y descuento, carrito nuevo intacto. |
| Confirmaciones válidas distintas | Pedidos independientes. Una confirmación anterior sin ejecutar queda obsoleta si se cambió su carrito. |
| Repetición simultánea de una confirmación y competencia de compradores por la última unidad | Un pedido por confirmación, sin stock negativo. Comprobar en PostgreSQL con conexiones independientes. |
| Fallo durante la escritura de una línea | Rollback del pedido, líneas y stock. Carrito y token conservados para reintentar. |
| Retiro posterior del producto o consulta ajena del pedido | Historial conserva SKU, nombre, cantidad y precio; el pedido ajeno responde 404. |

## Comandos y datos para Claude

En el checkout del SHA, instala las dependencias fijadas con `composer install` y `npm ci`. Usa SQLite en memoria y el runner de PostgreSQL con su esquema temporal, según [el plan](../PLAN_PRUEBAS.md).

```powershell
git rev-parse HEAD
php artisan test --compact
php tests/run-postgres-tests.php tests/Feature --filter 'CartControllerTest|OrderControllerTest|StoreNavigationTest'
php vendor/bin/pint --test
npm run build
git diff --check
```

Para la réplica manual, usa dos clientes sintéticos y un SKU de prueba con precio entero COP y existencias de cuatro unidades. Prepara otra referencia con una unidad para el escenario de inventario concurrente. El seeder del catálogo y las pruebas crean los datos de base necesarios. Para correr casos concurrentes, usa sesiones o conexiones independientes en un entorno de pruebas y verifica el resultado persistido al finalizar.

## Riesgos y pendientes

El bloqueo de sesión requiere un almacén de caché con bloqueos atómicos y un controlador de sesión compatible. La restricción de base de datos protege la unicidad del pedido. La validación de concurrencia de PostgreSQL y la inspección humana siguen pendientes. Revertir la migración elimina los tokens registrados y afecta a los reintentos de pedidos previos. No se ejecutaron migraciones en bases persistentes.

Control de desarrollo de Codex sobre el incremento: Pint aprobado y PHPUnit dirigido en SQLite con 26 pruebas y 688 aserciones, salida 0. Claude conserva la responsabilidad de la regresión integral, la prueba PostgreSQL, la concurrencia y las evidencias de inspección.
