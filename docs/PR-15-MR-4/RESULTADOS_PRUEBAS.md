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
