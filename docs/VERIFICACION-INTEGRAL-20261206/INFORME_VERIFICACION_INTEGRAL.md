# Informe de verificación integral · Ecomerce KICF

**Fecha:** 06/12/2026, Bogotá (UTC-5)
**Ejecutó:** Claude, agente de validación técnica (IA). Este informe acredita la ejecución técnica del agente. No sustituye la reproducción ni la aprobación humanas.
**Versión verificada:** `main` `d64654dd9320702c01ca6bbbb0f4d03dce2a729e`, idéntico en GitHub y GitLab.
**Plan aplicado:** [docs/PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md), matriz QA-01 a QA-23.

## 1. Resultado general

| Bloque | Resultado | Evidencia |
| --- | --- | --- |
| PHPUnit en SQLite aislado (suite completa) | **APROBADO**: 93 pruebas y 2.230 aserciones, salida 0 | [E01](evidencias/E01-phpunit-sqlite.txt) |
| PHPUnit en PostgreSQL aislado (`kicf_development`, esquema temporal) | **APROBADO**: 25 pruebas y 792 aserciones, salida 0; esquema eliminado | [E02](evidencias/E02-phpunit-postgresql.txt) |
| Pint, Composer, plataforma PHP y build de Vite | **APROBADO**: salida 0 en todos | [E03](evidencias/E03-pint-composer-build.txt) |
| Migraciones en PostgreSQL: aplicar, revertir todo y reaplicar | **APROBADO**: 6/6 migraciones; solo queda la tabla `migrations` | [E04](evidencias/E04-postgresql-migraciones-seeder.txt) |
| Seeder KICF dos veces en PostgreSQL | **APROBADO**: 20 SKU únicos (PAP001–PAP020), 4 categorías y stock modificado conservado | [E04](evidencias/E04-postgresql-migraciones-seeder.txt) |
| Concurrencia PostgreSQL con dos procesos | **APROBADO**: 5/5 escenarios | [E05](evidencias/E05-postgresql-concurrencia.txt) |
| Prueba integral HTTP con la aplicación en ejecución | **APROBADO**: 52/52 controles | [E06](evidencias/E06-e2e-http.txt) |
| Presentación en Firefox, Brave y Edge | **APROBADO** con la limitación indicada en §5 | [Capturas](evidencias/capturas/) |
| CI de `main` | **APROBADO**: [GitHub Actions](https://github.com/JavierCruz0922/Ecomerce/actions/runs/47720953192) y [GitLab pipeline 3161660993](https://gitlab.com/javiercruz0922/ecomerce/-/pipelines/3161660993) | — |
| Sincronización GitHub y GitLab (QA-22) | **APROBADO**: ambos `main` en `d64654d` | — |
| Secretos y archivos sensibles (QA-21) | **APROBADO**: solo `.env.example` versionado y sin patrones de claves o tokens | — |

No se encontraron defectos funcionales. Hay un hallazgo de proceso (§6) y algunos controles quedan pendientes de verificación humana (§7).

## 2. Entorno

Windows 11 · PHP 8.5.12 · Laravel 13.40.0 · PHPUnit 12.5 · Vite 8.3.6 · PostgreSQL local `kicf_development` · Firefox, Brave y Microsoft Edge en modo *headless*.

La ejecución partió de una copia limpia obtenida con `git archive d64654d`, sin `.env` ni cachés previos. El `.env` local solo se copió temporalmente para las pruebas PostgreSQL y luego se eliminó. Los datos de prueba son sintéticos. Al terminar quedaban **0 esquemas temporales** `ecomerce_test_*` o `ecomerce_conc_*` en la base.

## 3. Tareas cerradas y funcionalidades integradas

### 3.1 Tareas cerradas en GitLab

| Tarea | Alcance | Verificación integral | Estado |
| --- | --- | --- | --- |
| [#1 T01](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/1) · Setup | Laravel, SQLite y PostgreSQL, Git con dos remotos | Dependencias y plataforma PHP válidas (E03), suites en ambos motores (E01, E02) y `main` sincronizado | APROBADO |
| [#2 T02](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/2) · Diseño de BD | Usuarios, productos, categorías y pedidos | `CatalogSchemaTest` (E01); migraciones reversibles en PostgreSQL (E04) | APROBADO |
| [#3 T03](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/3) · Poblar BD | 20 artículos iniciales e idempotencia | QA-02 y QA-03 en PostgreSQL (E04); `KicfCatalogSeederTest` (E01) | APROBADO |
| [#5 T05](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/5) · Vistas del catálogo | Catálogo, detalle, imágenes y créditos | QA-01, QA-04 (20/20 fichas con imagen 200 y `alt`), 404 de SKU inexistente y créditos (E06); capturas | APROBADO |
| [#6 T06](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/6) · Búsqueda | Búsqueda exacta o parcial y filtros | `ProductCatalogTest`, 10 métodos que cubren QA-05 a QA-07 (E01); formulario visible en las capturas | APROBADO (pruebas de componente) |
| [#11 T11](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/11) · Propuesta de 20 productos | Características, precios, existencias e imágenes | 20 SKU cargados con imagen y licencia (E04, E06, `CatalogImageCreditsTest`) | APROBADO · la regeneración del manifiesto desde el Excel queda NO VERIFICADO, porque la fuente es local |
| [#12 T12](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/12) · Livewire | Integración en la aplicación | Demo y scripts de Livewire en entorno local (E06), `LivewireDemoTest` (E01) | APROBADO |

### 3.2 Funcionalidades integradas y cierres posteriores

| Entrega | Funcionalidad | Verificación integral | Estado |
| --- | --- | --- | --- |
| PR #9 · T04/P08 | Registro, inicio y cierre de sesión | E06 P08a–g: correo duplicado, contraseña errónea, hash bcrypt, cierre de sesión y CSRF 419. `StoreAuthenticationTest` y `CustomUserTest` (QA-23) en SQLite y PostgreSQL | APROBADO |
| MR !4 / PR #15 · T04/P13 | Administración de productos | E06 QA-15a–d (invitado, cliente GET/POST 403 y enlace oculto) y QA-16a–k (alta, validaciones, retiro lógico, 404, historial, SKU reservado y carrito) | APROBADO |
| MR !5 / PR #16 · T07/P11–P12 | Carrito y confirmación idempotente | E06 QA-08 a QA-14 y QA-17, T07a–g; QA-18 en `OrderControllerTest` (E01); QA-19 con concurrencia real (E05) | APROBADO |
| MR !6 / PR #17 · T14/P04 | CI en GitLab y GitHub | Pipelines correctos en `d64654d` en ambas plataformas | APROBADO |
| PR #8 · T13 | Validación PostgreSQL 18 | Runner PostgreSQL (E02), migraciones (E04) y concurrencia (E05) | APROBADO |
| PR #11, #12 y MR !1–!3 | Documentación, plantillas y conciliación | Sin código ejecutable; `main` conciliado y sincronizado | No aplica |

El 06/12/2026 se cerraron [T04](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/4), [T07](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7), [T13](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/13) y [T14](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14) con sus observaciones. El responsable confirmó la revisión y aprobación humana de las fusiones. [T09](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/9) conserva el seguimiento de los casos manuales. El PR #15 se cerró al comprobar que el contenido del MR !4 ya estaba en ambos `main`.

## 4. Matriz QA-01 a QA-23

| ID | Caso | Resultado | Evidencia |
| --- | --- | --- | --- |
| QA-01 | Inicio con catálogo, sin bienvenida de Laravel | APROBADO | E06 |
| QA-02 | 20 registros PAP001–PAP020 | APROBADO | E04 |
| QA-03 | Seeder idempotente que conserva el stock modificado | APROBADO | E04 |
| QA-04 | Detalle con imagen correcta y `alt` en los 20 SKU | APROBADO | E06 |
| QA-05 a QA-07 | Búsqueda exacta, parcial y filtros | APROBADO (pruebas de componente Livewire) | E01 |
| QA-08 | Añadir 1 unidad con total correcto | APROBADO | E06 |
| QA-09 | Cantidades 0, -1, 1.5 y `abc` rechazadas | APROBADO | E06 |
| QA-10 | Cantidad mayor que el stock rechazada, sin alterar el stock | APROBADO | E06 |
| QA-11 | Acumulado que supera el stock rechazado | APROBADO | E06 |
| QA-12 | `price_cop` manipulado ignorado | APROBADO | E06 |
| QA-13 | Total = Σ cantidad × precio, en COP | APROBADO | E06 |
| QA-14 | Invitado que confirma es redirigido al inicio de sesión (GET y POST) | APROBADO | E06 |
| QA-15 | Cliente o invitado en administración: 403 o redirección | APROBADO | E06 |
| QA-16 | Alta, validaciones y retiro por el administrador | APROBADO | E06 |
| QA-17 | Stock que cambia entre abrir y confirmar el pedido: rechazo informado | APROBADO | E06 |
| QA-18 | Rollback ante fallo a mitad de transacción | APROBADO | E01 (`OrderControllerTest`) |
| QA-19 | Dos compras simultáneas de la última unidad en PostgreSQL | APROBADO: 3/3 con un solo pedido y stock 0; 2/2 con el mismo token y un solo pedido | E05 |
| QA-20 | Teléfono y escritorio | APROBADO con limitación (§5); foco de teclado pendiente (§7) | Capturas, E06 |
| QA-21 | Secretos y autorización | APROBADO | §1, E06 |
| QA-22 | `main` idéntico en GitHub y GitLab | APROBADO | §1 |
| QA-23 | Usuario de prueba parametrizado | APROBADO | E01, E02 (`CustomUserTest`) |

## 5. Presentación en navegadores

Se capturaron Inicio, Catálogo, Detalle (PAP002), Carrito e Inicio de sesión. Las capturas son posteriores a la prueba HTTP, por eso PAP001 aparece retirado y algunos stocks están reducidos.

| Navegador | 390 px (móvil) | 1280 px (escritorio) |
| --- | --- | --- |
| Firefox | [Inicio](evidencias/capturas/firefox-inicio-390.png) · [Catálogo](evidencias/capturas/firefox-catalogo-390.png) · [Detalle](evidencias/capturas/firefox-detalle-390.png) · [Carrito](evidencias/capturas/firefox-carrito-390.png) · [Login](evidencias/capturas/firefox-login-390.png) | [Inicio](evidencias/capturas/firefox-inicio-1280.png) · [Catálogo](evidencias/capturas/firefox-catalogo-1280.png) · [Detalle](evidencias/capturas/firefox-detalle-1280.png) · [Carrito](evidencias/capturas/firefox-carrito-1280.png) · [Login](evidencias/capturas/firefox-login-1280.png) |
| Brave | Ver la limitación | [Inicio](evidencias/capturas/brave-inicio-1280.png) · [Catálogo](evidencias/capturas/brave-catalogo-1280.png) · [Detalle](evidencias/capturas/brave-detalle-1280.png) · [Carrito](evidencias/capturas/brave-carrito-1280.png) · [Login](evidencias/capturas/brave-login-1280.png) |
| Edge | Ver la limitación | [Inicio](evidencias/capturas/edge-inicio-1280.png) · [Catálogo](evidencias/capturas/edge-catalogo-1280.png) · [Detalle](evidencias/capturas/edge-detalle-1280.png) · [Carrito](evidencias/capturas/edge-carrito-1280.png) · [Login](evidencias/capturas/edge-login-1280.png) |

- **Resultado:** en Firefox a 390 px el contenido se ajusta al ancho, sin desbordes, y la navegación pasa a dos líneas. A 1280 px los tres navegadores muestran el mismo diseño: filtros en una fila, cuadrícula de 3 columnas y ficha en dos columnas.
- **Limitación:** las capturas a 390 px de Brave y Edge quedaron recortadas durante esta ejecución y se descartaron. Para ambos navegadores, la comprobación móvil queda pendiente en modo dispositivo de DevTools (F12 → Ctrl+Shift+M → 390 px).
- El enlace «Demo Livewire» solo aparece con `APP_ENV` en `local` o `testing`. Fuera de esos entornos, la ruta responde 404.

## 6. Hallazgos

| ID | Tipo | Hallazgo | Seguimiento |
| --- | --- | --- | --- |
| H-01 | Proceso | El MR !4 de T04/P13 se fusionó el 06/12 a las 19:04:58 en Bogotá. Al revisar I2-03 no se encontró una aprobación formal del Inspector 1 vinculada al SHA final. La revisión de GitHub correspondía a `b590370` y el endpoint de aprobaciones de GitLab identifica al aprobador sin acreditar el SHA revisado. | El responsable confirmó la aprobación humana de las fusiones. La diferencia de trazabilidad quedó registrada en el cierre de T04. |
| H-02 | Trazabilidad, resuelto | T04, T07, T13 y T14 estaban abiertas durante la verificación inicial. | Las cuatro tareas se cerraron en GitLab con resultados y observaciones. |
| H-03 | Histórico, resuelto | El CI de `main` falló en `c438520` porque Pint rechazó `conc.php` de T07. T04 lo corrigió y el CI pasa desde `9a1537c`. | Ninguna. |
| H-04 | Aviso, no bloqueante | Vite informa que falta la dependencia opcional `fontaine` para las fuentes de respaldo optimizadas. | Opcional: instalarla o desactivar `optimizedFallbacks`. Requiere aprobación, porque cambia dependencias. |

## 7. Pendiente de verificación humana

- **Foco de teclado (QA-16 y QA-20):** recorrer con Tab Inicio → Administración → formulario y comprobar que el foco sea visible. Esta ejecución conservó capturas estáticas.
- **Móvil en Brave y Edge:** revisar a 390 px con el modo dispositivo de DevTools (§5).
- **Búsqueda y filtros en el navegador (QA-05 a QA-07):** ya están cubiertos por las pruebas del componente Livewire. Falta la interacción manual de escribir, aplicar y limpiar.
- **T11:** regenerar el manifiesto desde la hoja Productos del Excel local, siguiendo el procedimiento de [PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md#carga-inicial-del-catálogo-kicf).

## 8. Cómo reproducir

1. Obtener una copia del SHA `d64654d` y ejecutar `composer install --no-interaction` y `npm.cmd ci`. Conserva el [script HTTP publicado con el informe](evidencias/scripts/e2e-http.sh) para el paso 4.
2. Ejecutar el bloque de [SQLite aislado](../PLAN_PRUEBAS.md#ejecutar-phpunit-en-sqlite-aislado) y `php tests/run-postgres-tests.php`. Resultado esperado: E01 y E02.
3. Para PostgreSQL integral: `php docs/PR-16-MR-5/evidencias/scripts/ctl.php create`, luego `DB_SEARCH_PATH=<esquema> php artisan migrate` y `conc.php setup|buy|verify`, como se registra en E05. Terminar con `ctl.php drop <esquema>`.
4. Para la prueba HTTP, crea un archivo SQLite de pruebas nuevo, configura la aplicación para usar ese archivo y ejecuta las migraciones y `KicfCatalogSeeder`. Crea con `UserFactory` los usuarios sintéticos `admin.integral@example.test` con rol administrador y `cliente.integral@example.test` con rol cliente. Compila los recursos y sirve la aplicación en `127.0.0.1:8771`. Ejecuta el [script HTTP](evidencias/scripts/e2e-http.sh) con Bash, pasándole la ruta del archivo SQLite de pruebas y la raíz de la copia del SHA probado. Resultado esperado: `RESUMEN: 52 aprobados, 0 fallidos`.
