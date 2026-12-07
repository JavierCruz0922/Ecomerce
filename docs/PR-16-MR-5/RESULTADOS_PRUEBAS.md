# Resultados de pruebas del agente · T07/P11–P12 · PR #16 · MR !5

| Dato | Valor |
| --- | --- |
| Tarea | [T07](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7) · P11 backend y P12 · R05, R06, R09 |
| Solicitudes | [PR #16](https://github.com/JavierCruz0922/Ecomerce/pull/16) · [MR !5](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5) |
| Ejecución | `T07-claude-20261205-01` · Claude (agente de pruebas) · 05/12/2026, 19:07–19:21, Bogotá (UTC-05:00) |
| SHA base | `c979a8d03df68dfc66f9b47f69dfb153e63fe9da` |
| SHA probado | `622c42f9dbf79410d328747a26ef47c525b602d9` (copia limpia con `git worktree`, dependencias instaladas desde `composer.lock` y `package-lock.json`) |
| SHA de la entrega revisada | `7b3e6cb45b3cce2c7b0e5fe2229923c5f0bc1885`. Solo agrega `docs/PR-16-MR-5/ENTREGA_DESARROLLO.md` respecto del SHA probado. |
| Entornos | SQLite en memoria (`phpunit.xml`); PostgreSQL local `kicf_development` con un esquema temporal por ejecución, eliminado al terminar; SQLite en archivo nuevo para la prueba HTTP |
| Plan | [docs/PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md) · guía humana: [CONFIRMACION_PRUEBAS.md](CONFIRMACION_PRUEBAS.md) |

## Resultados

| ID | Criterio o caso del plan | Comando o acción | Esperado | Obtenido | Estado | Evidencia |
| --- | --- | --- | --- | --- | --- | --- |
| E01 | Git y diff (QA-21) | `git diff --check c979a8d...HEAD`, `git diff --stat` | Sin errores de espacios; alcance de T07 | exit 0; 16 archivos, +1105 −5, todos dentro del alcance declarado en la entrega | Conforme | [E01](evidencias/E01-git-diff.txt) |
| E02 | Regresión completa | `php artisan test --compact` | Todas aprobadas | 86 pruebas, 2124 aserciones, exit 0 (formato JSON de agente) | Conforme | [E02](evidencias/E02-regresion-sqlite.txt) |
| E09 | Regresión sin ocultar advertencias | `php artisan test` y `php vendor/bin/phpunit --display-all-issues` en entorno limpio con `.env` vacío | Sin advertencias ni deprecaciones | 86 passed (2124); `OK (86 tests, 2124 assertions)`; exit 0 | Conforme | [E09](evidencias/E09-regresion-entorno-limpio.txt) |
| E03 | Formato | `php vendor/bin/pint --test` | passed | passed, exit 0 | Conforme | [E03](evidencias/E03-pint.txt) |
| E04 | Build | `npm run build` | Compila | `✓ built`, exit 0 (Node 26 local; CI usa Node 24) | Conforme | [E04](evidencias/E04-build.txt) |
| E05 | Suite dirigida PostgreSQL | `php tests/run-postgres-tests.php tests/Feature --filter 'CartControllerTest\|OrderControllerTest\|StoreNavigationTest'` | Aprobadas y esquema eliminado | 25 pruebas, 682 aserciones, exit 0; esquema temporal eliminado | Conforme | [E05](evidencias/E05-postgresql.txt) |
| E06 | QA-19 concurrencia: dos compradores por la última unidad | Dos procesos PHP con conexiones PostgreSQL independientes llaman a `ShoppingCart::checkout()` en el mismo milisegundo; 3 repeticiones | A lo sumo uno confirma; stock ≥ 0 | 3/3: un pedido confirmado, el otro rechazado con «Quedan 0 unidades»; stock final 0; 1 pedido, 1 línea | Conforme | [E06](evidencias/E06-postgresql-concurrencia.txt) |
| E06 | Idempotencia con envío simultáneo de la misma confirmación | Mismo usuario y mismo token en dos procesos, stock 5; 2 repeticiones | Un solo pedido y un solo descuento | 2/2: ambos procesos devuelven el mismo `order_id`; stock 5 → 4; 1 pedido | Conforme | [E06](evidencias/E06-postgresql-concurrencia.txt) |
| E07 | Migración nueva: reversión y reaplicación | `migrate`, `migrate:rollback --step=1`, `migrate` en esquema PostgreSQL temporal | Revierte y reaplica | Las tres operaciones DONE; columna `checkout_token` e índice `orders_user_id_checkout_token_unique` presentes al final | Conforme | [E07](evidencias/E07-migracion-reversion-postgresql.txt) |
| E08 | Preparación manual de la guía | `.env` desde `.env.example`, `key:generate`, `migrate --seed`, `KicfCatalogSeeder` | Pasos reproducibles | Todos exit 0; 20 productos, PAP001 stock 50 | Conforme | [E08](evidencias/E08-preparacion-manual-y-humo-http.txt) |
| E08 | QA-01, QA-08 a QA-11, QA-13, QA-14 por HTTP | Script `humo.sh` contra `php artisan serve` | Ver casos H01–H14 | 200 en inicio y catálogo; cantidad 0 rechazada; 51 rechazada con «Solo hay 50 unidades»; total $ 3.000 COP; pedido sin sesión → `/iniciar-sesion`; tras registro, pedido #1, stock 50 → 48; reenvío del token → mismo pedido #1, stock 48; otro cliente → 404 | Conforme | [E08](evidencias/E08-preparacion-manual-y-humo-http.txt) |
| — | QA-12 precio manipulado | Revisión de código y pruebas | Precio desde la BD | El formulario no envía precio; `ShoppingCart` toma `price_cop` de la fila bloqueada. Cubierto por `test_confirmation_uses_database_prices_records_snapshots_and_decrements_inventory` | Conforme | [E02](evidencias/E02-regresion-sqlite.txt) |
| — | QA-18 fallo a mitad de la escritura | Prueba `test_failed_item_creation_rolls_back_order_items_and_inventory` | Rollback total | Aprobada en SQLite y PostgreSQL | Conforme | [E02](evidencias/E02-regresion-sqlite.txt), [E05](evidencias/E05-postgresql.txt) |
| — | QA-20 interfaz móvil, teclado y texto alternativo | Navegador a 390, 768 y 1440 px | Usable y accesible | El agente no ejecutó un navegador gráfico; la prueba HTTP verifica HTML, no la presentación | No ejecutada | — |
| — | CI de la rama | Pipelines del PR/MR | — | MR !5 no tiene pipeline: el CI se introduce en T14 (PR #17 / MR !6), que aún no está en `main` | No aplica (CI aún no integrado) | — |
| — | Estado del PR #16 en GitHub | API de GitHub | — | No consultado: el repositorio es privado, `gh` no está instalado y no se usó la credencial guardada | No ejecutada | — |

## Revisión de código

- `ShoppingCart::checkout()` crea el pedido con `createOrFirst` sobre la restricción única `(user_id, checkout_token)` dentro de la transacción. Bloquea los productos con `lockForUpdate()` ordenados por ID, revalida stock y precio, escribe líneas con instantáneas y descuenta. Las ejecuciones E06 confirman el comportamiento con conexiones reales.
- `OrderController::show()` responde 404 a pedidos ajenos. Las rutas de carrito y pedido usan `->block()`; el bloqueo de sesión requiere un almacén de caché con bloqueos atómicos (`database` en `.env.example`), como advierte la entrega.
- Defectos encontrados: ninguno.
- Observaciones no bloqueantes: (1) los scripts de concurrencia de esta ejecución viven en `evidencias/scripts/`; si el equipo quiere conservar QA-19 como regresión, conviene incorporarlo al runner PostgreSQL en otra tarea (T13/P15). (2) La salida en formato agente de `php artisan test` oculta advertencias; por eso se agregó E09.

## Pendientes

- Inspección humana de Inspector 1 (@Juanito205) y del segundo inspector.
- QA-20 (presentación móvil, teclado y texto alternativo), que queda para el inspector según la guía.
- Interfaz T08 coordinada con JCBM, fuera de este alcance.

## Cierre de la verificación integral · 06/12/2026

T07 se cerró tras verificar carrito, precios, stock, compra autenticada, rollback e idempotencia. Pasaron los cinco escenarios de concurrencia PostgreSQL. [Informe integral sobre d64654d](../VERIFICACION-INTEGRAL-20261206/INFORME_VERIFICACION_INTEGRAL.md).
