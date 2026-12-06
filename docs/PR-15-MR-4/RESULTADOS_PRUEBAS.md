# Resultados técnicos de T04/P13

**Ejecución T04-P13-20261205 · 05/12/2026, Bogotá.** PHP 8.5.12, Laravel 13.40, PHPUnit 12.5.43 y Vite 8.3.6. Se probaron datos sintéticos.

| Referencia | GitLab | GitHub |
| --- | --- | --- |
| Base | `88d796f49dc4798621e3b37f97ed3c02ed274d1e` | `13fd881002a1509ada70e686c6066a52ed2a5dca` |
| Commit funcional | `519b5ad6403830f82b4b2edceaa238c69c249590` | `505d25d426bafdee780d84665b40c2d8da6bc40a` |

La ejecución se realizó sobre el commit funcional de GitLab. El árbol funcional de ambas ramas es `b79109da1c82c8c5520ef29b545492567340a5ff`. Las solicitudes registran el SHA final con las evidencias documentales.

| Control | Comando | Esperado | Observado |
| --- | --- | --- | --- |
| SQLite en memoria | `php artisan test --compact` | Regresión, roles, historial y esquema sin fallos | 74 pruebas, 1.939 aserciones, salida 0. [E01](evidencias/E01-regresion.txt) |
| PostgreSQL aislado | `php tests/run-postgres-tests.php` | Pasan autenticación, panel e historial en esquema temporal | 23 pruebas, 766 aserciones, salida 0 y esquema eliminado. [E02](evidencias/E02-postgresql.txt) |
| Estilo, compilación y diff | `php vendor/bin/pint --dirty --format agent`, `npm.cmd run build`, `git diff --check BASE...HEAD` | Sin errores de formato, compilación o espacios | Salida 0. Vite informó una dependencia opcional de *font fallback*. [E03](evidencias/E03-controles.txt) |
| Rutas protegidas | `php artisan route:list --path=administracion -v --no-interaction` | GET, POST y DELETE con autenticación y gate | Se observaron las tres rutas con el middleware requerido, salida 0. [E03](evidencias/E03-controles.txt) |

La migración de rol se revirtió y reaplicó dentro de las bases de prueba. Se corrigió la prueba de rollback del catálogo para apuntar al lote real, ya que el catálogo dejó de ser la última migración. El caso de validación comprobó el seguimiento de la misma sesión al mostrar errores. Los resultados corresponden a la ejecución posterior a ambas correcciones.

QA-15 y QA-16 cuentan con pruebas de roles, campos inválidos, SKU repetido, retiro y conservación del pedido. QA-20 tiene evidencia HTML de navegación y estado activo. El navegador aislado no estaba disponible; quedan por reproducir foco de teclado y ancho móvil. QA-14 integral corresponde al flujo de T07, cuya rama local aún requiere idempotencia. La reproducción y la decisión de los inspectores están pendientes.

## Revalidación de la conciliación

**Ejecución T04-P13-20261206 · 06/12/2026, Bogotá.** Codex probó el árbol conciliado con el `main` común `c438520f751d36e5640e84a3763783ff1cf3a05d`. Las ramas de origen antes del cruce eran `67a5e95a25b04b6c9252cb3b6f141cd0ff4885bc` en GitLab y `b590370cc40b1a03a52e5fae46374a48e16462d3` en GitHub. SHA funcional de GitLab: `958476a76151235725ca52e07f7c9060c0c78333`. SHA funcional de GitHub: `31395545d26d2cea43eff7a6b657db1321bdc275`. Árbol funcional probado: `e358cafec39fa4f5619d7f83f1d3126f0647b979`.

El único conflicto fue `routes/web.php`. Se conservaron las rutas administrativas de T04 y las de carrito y pedidos de T07. Las pruebas existentes cubren los puntos de entrada de ambos módulos. El árbol conciliado incorpora la migración de rol de T04 y la migración de idempotencia ya integrada con T07.

| Control | Comando | Esperado | Observado |
| --- | --- | --- | --- |
| SQLite | Bloque de SQLite aislado de `docs/PLAN_PRUEBAS.md` | PDO en memoria, claves foráneas activas y regresión sin fallos | 93 pruebas, 2.230 aserciones, salida 0. |
| PostgreSQL | `php tests/run-postgres-tests.php` con conexión local a `kicf_development` | Autenticación, permisos, historial y navegación pasan. El esquema temporal se elimina. | 25 pruebas, 792 aserciones, salida 0 y esquema eliminado. |
| Rutas | `php artisan route:list --path=RUTA -v --no-interaction` para `administracion`, `carrito` y `pedido` | Se conservan rutas y middleware de cada módulo | 3 administrativas con `auth` y `can:manage-products`, 4 de carrito y 3 de pedidos con `auth`. |
| Formato, compilación y diff | `php vendor/bin/pint --test routes/web.php`, `npm.cmd run build`, `git diff --cached --check gitlab/main` | Formato correcto, compilación exitosa y diff sin problemas de espacios | Salida 0. Vite avisó de la dependencia opcional `fontaine`. |
| Sincronización | `git ls-remote` sobre ambos `main` y `git rev-list --left-right --count origin/main...gitlab/main` | Mismo SHA y cero commits exclusivos | Ambos en `c438520`, divergencia `0 0`. |

[Salida resumida E04](evidencias/E04-conciliacion-20261206.txt). La comprobación visual de foco y ancho móvil y la réplica por el inspector sobre el SHA publicado siguen pendientes.

### Bloqueo de CI detectado al publicar

La primera [ejecución de GitHub Actions](https://github.com/JavierCruz0922/Ecomerce/actions/runs/47716457282/job/146293759496) se detuvo en `php vendor/bin/pint --test` antes de ejecutar PHPUnit. Pint señaló `docs/PR-16-MR-5/evidencias/scripts/conc.php`, incorporado por el MR !5. El ajuste aplica el formato de Pint; la revisión del diff confirmó que las dos cadenas generan la misma salida. Pint completo pasó localmente después de corregirlo. El script original está disponible en `c438520`.
