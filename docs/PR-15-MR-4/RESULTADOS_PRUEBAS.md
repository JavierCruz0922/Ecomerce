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

## Inspección técnica de Claude (Inspector 2)

**Ejecución T04-P13-CLAUDE-20261206 · 06/12/2026, Bogotá.** Claude, agente de validación técnica (IA), ejecutó la validación sobre los SHA finales `7a9063ba78ff4c61bf3e26232d489344cf9aee0c` (GitLab) y `789dacdf906d29b1ec1b099e6ce87f4cccb7c30b` (GitHub). Ambos tienen el mismo árbol, `3ce5c09eacf79fec5ac9af0a399165a867b88cef`, y la misma base, `c438520`. La ejecución partió de una copia limpia sin `.env` ni cachés.

| Control | Comando | Observado | Evidencia |
| --- | --- | --- | --- |
| SQLite aislado | Bloque del plan | 93 pruebas, 2.230 aserciones, salida 0 | [E05](evidencias/E05-claude-sqlite-20261206.txt) |
| PostgreSQL aislado | `php tests/run-postgres-tests.php` | 25 pruebas, 792 aserciones, salida 0 y esquema eliminado | [E06](evidencias/E06-claude-postgresql-20261206.txt) |
| Pint, rutas, Composer, build, diff y CI | Ver E07 | Salida 0 en todos los controles. CI correcto en GitHub y GitLab | [E07](evidencias/E07-claude-controles-20261206.txt) |

Se revisaron 385 líneas agregadas y 5 eliminadas de código, pruebas y configuración, además de la documentación de entrega. No se encontraron defectos funcionales. El agente no verificó el foco de teclado ni el ancho de 390 px porque no hubo navegador disponible. Esa comprobación corresponde al Inspector 1.

### Defectos de entrega

| ID | Defecto | Corrección solicitada | Responsable |
| --- | --- | --- | --- |
| I2-01 | Las descripciones del PR #15 y del MR !4 indican como HEAD `b590370` y `67a5e95`, y como SHA probado `505d25d` y `519b5ad`. Sus enlaces apuntan a esas versiones. La guía remite al «SHA indicado en la solicitud», por lo que el Inspector 1 reproduciría una versión anterior a la conciliación con T07. | Registrar la base `c438520`, los SHA funcionales `958476a` y `3139554` y los SHA finales. Enlazar la guía, los resultados y el índice a la versión final. | Codex |
| I2-02 | Ambas descripciones marcan como completadas las casillas de los Inspectores 1 y 2 y los criterios de integración. Esto incluye «Los dos inspectores independientes han completado la inspección y aprobado el SHA final». La nota del Inspector 1 indica que no reprodujo las pruebas, y el Inspector 2 no había ejecutado pruebas sobre el SHA final. | Dejar pendientes las casillas humanas y de integración que no tengan evidencia. Las casillas del Inspector 2 quedan respaldadas por E05–E07 una vez se corrija I2-01. | Codex |
| I2-03 | Las aprobaciones del Inspector 1 son anteriores al cambio funcional `958476a`/`3139554` (conflicto de rutas con T07). En GitHub, la revisión corresponde a `b590370`; en GitLab, la aprobación es del 06/12 a las 15:47 UTC. | Renovar la inspección sobre el SHA final después de reproducir la guía. | Inspector 1 |
| I2-04 | La guía exige comandos Git y no ofrece la alternativa sin Git con un enlace ZIP al commit exacto, como pide la instrucción permanente §4.B. | Añadir los enlaces ZIP autenticados de cada SHA final y explicar cómo reconocer la carpeta. | Codex |

Resultado técnico: **requiere corrección**. Las solicitudes vuelven a **Draft** hasta corregir I2-01, I2-02 e I2-04 y reinspeccionar el nuevo SHA.

### Corrección documental de Codex

La base de integración sigue siendo `c438520f751d36e5640e84a3763783ff1cf3a05d`. Los commits de la conciliación funcional son `958476a76151235725ca52e07f7c9060c0c78333` (GitLab) y `31395545d26d2cea43eff7a6b657db1321bdc275` (GitHub). E05–E07 corresponden a `7a9063b` y `789dacd`, que incluyen el ajuste de Pint. Los SHA finales de la entrega documental se indican en las descripciones de las solicitudes junto con los enlaces de réplica.

| Hallazgo | Corrección para reinspección |
| --- | --- |
| I2-01 | Registrar por separado base, commit funcional, versión probada por Claude y HEAD de cada solicitud. Fijar los enlaces de la guía, el informe y el índice al HEAD. |
| I2-02 | Conservar los controles de revisión y dejar pendientes las inspecciones y los criterios de integración que requieren evidencia del nuevo HEAD. |
| I2-04 | Ofrecer la descarga ZIP del SHA final desde la descripción y documentar cómo reconocer y abrir la carpeta sin Git. |

El delta de esta corrección es documental. Los controles de entrega son `git diff --check`, la equivalencia de ambos árboles, la comparación contra los SHA probados y la verificación de referencias y enlaces. Se reutiliza la evidencia funcional E05–E07 de Claude. La reinspección del nuevo HEAD, la reproducción humana y la decisión sobre I2-03 continúan pendientes.

## Validación posterior a la integración

**T04-P13-POSMERGE-20261206 · Codex · 06/12/2026, Bogotá.** SHA probado `9a1537cb08bdb14c68790bf7ac03af0222005247`, publicado en ambos `main`. Base `c438520f751d36e5640e84a3763783ff1cf3a05d`. La posición de segundo progenitor corresponde al HEAD del MR !4, `5bd18c1`. El HEAD del PR #15, `c24403a`, y el merge de GitLab tienen el mismo árbol `0af25be4fdad749940e32d88fd8e719171cc08de`. El PR de GitHub seguía abierto al corte porque su commit no pertenece al historial de `main`.

| Control | Comando o fuente | Resultado esperado | Resultado observado |
| --- | --- | --- | --- |
| Integridad Git | `git rev-list --left-right --count origin/main...gitlab/main`, `git diff --exit-code gitlab/main 5bd18c1` y `git diff --exit-code 5bd18c1 c24403a` | Mismo `main`, mismos archivos de entrega. T04, T07 y T14 quedan en la historia canónica. | Divergencia `0 0`, diffs vacíos y ancestría confirmada. |
| SQLite completo | Bloque de SQLite aislado de `docs/PLAN_PRUEBAS.md` | PDO en memoria, claves foráneas activas y regresión exitosa. | 93 pruebas, 2.230 aserciones y salida 0. |
| PostgreSQL dirigido | `php tests/run-postgres-tests.php tests/Feature --filter 'AdminProductControllerTest|CustomUserTest|StoreAuthenticationTest|StoreNavigationTest|CartControllerTest|OrderControllerTest'` | Pasa el flujo integrado con `kicf_development` y se elimina el esquema temporal. | 42 pruebas, 1.076 aserciones, salida 0 y esquema eliminado. Se cubrió rechazo de compra anónima, permisos, carrito, pedidos, inventario y reversión. |
| Dependencias, formato y compilación | `composer install --no-interaction --prefer-dist --no-progress`, `composer validate --no-check-publish`, `php vendor/bin/pint --test --format agent`, `npm.cmd run build` | Instalación desde el lockfile, validación, formato y artefactos correctos. | Códigos 0. Vite informó la advertencia de la dependencia opcional `fontaine`. |
| CI del merge | [GitLab](https://gitlab.com/javiercruz0922/ecomerce/-/pipelines/3161633991) y [GitHub Actions](https://github.com/JavierCruz0922/Ecomerce/actions/runs/47720020441) | Ambas plataformas ejecutan CI sobre el SHA integrado. | Ambos finalizaron con éxito. |

Claude reinspeccionó `5bd18c1` y `c24403a` antes de integrar. La aprobación de GitHub observada para T04 es la revisión documental en `b590370`. GitLab registra a @barbosajc205 como aprobador en el MR !4 y su respuesta de aprobaciones no identifica el SHA revisado. Queda pendiente evidencia de la réplica visual en móvil y teclado. La matriz integral R01–R09 y la validación de concurrencia del proyecto se siguen en T09 y T13. [Registro de la reinspección](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/4#note_4410251890) · [E08](evidencias/E08-validacion-posmerge-20261206.txt).

## Cierre de la verificación integral · 06/12/2026

T04 se cerró con la autorización y la administración verificadas en la ejecución integral. El PR #15 quedó cerrado tras comprobar la integración canónica del MR !4. [Informe integral sobre d64654d](../VERIFICACION-INTEGRAL-20261206/INFORME_VERIFICACION_INTEGRAL.md).
