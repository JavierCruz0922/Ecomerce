# Confirmación de pruebas · T07/P11–P12 · PR #16 · MR !5

Guía para que el inspector reproduzca las pruebas sin conocimientos de Git. Si un paso falla, deténgase, tome una captura y avise a JavierCruz0922 (autor) en el comentario del PR/MR.

## A. Identificación

| Dato | Valor |
| --- | --- |
| Tarea | [T07 · Carrito y validación estricta de stock](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7) · prompts P11 (backend) y P12 · requisitos R05, R06 y R09 |
| Solicitudes | [PR #16](https://github.com/JavierCruz0922/Ecomerce/pull/16) (`github/javiercruz0922/issue-7-carrito-pedidos`) · [MR !5](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5) (`gitlab/javiercruz0922/issue-7-carrito-pedidos`) |
| SHA base | `c979a8d03df68dfc66f9b47f69dfb153e63fe9da` |
| SHA funcional probado (igual en ambas plataformas) | `622c42f9dbf79410d328747a26ef47c525b602d9` |
| SHA final | Es el commit que publica esta carpeta. Lo encontrará en la nota técnica del PR/MR y en la pestaña **Commits**. Entre `622c42f` y el SHA final solo se agregaron archivos de `docs/PR-16-MR-5/`. |
| Tipo de entrega | Funcional: código, migración, vistas y pruebas |
| Plan de pruebas | [docs/PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md) en esta misma versión |
| Resultados del agente | [RESULTADOS_PRUEBAS.md](RESULTADOS_PRUEBAS.md) · [índice de evidencias](evidencias/INDICE.md) |
| Entorno verificado por el agente | Windows 11, PHP 8.5.12 con pdo_sqlite y pdo_pgsql, Composer 2.11.1, Node 26.13.1, npm 11.20.0 |
| Tiempo orientativo | La preparación (pasos B y C) tardó unos 5 minutos en la ejecución del agente, sin contar descargas. No es el tiempo del inspector. |

Antes de empezar, abra la pestaña **Commits** del PR o del MR y compruebe que el último commit coincide con el SHA final publicado en la nota técnica. Si hay un commit más reciente, consulte al autor antes de probar o aprobar.

## B. Obtener la versión exacta

1. Descargue el ZIP del commit funcional desde una sola de estas opciones, con su sesión iniciada:
   - GitHub: <https://github.com/JavierCruz0922/Ecomerce/archive/622c42f9dbf79410d328747a26ef47c525b602d9.zip>
   - GitLab: <https://gitlab.com/javiercruz0922/ecomerce/-/archive/622c42f9dbf79410d328747a26ef47c525b602d9/ecomerce-622c42f9dbf79410d328747a26ef47c525b602d9.zip>
2. Extráigalo en una carpeta nueva, por ejemplo `Documentos\Pruebas-T07`. La carpeta correcta contiene `artisan`, `composer.json` y el texto `622c42f` en su nombre. No use una descarga de `main`.
3. En Visual Studio Code: **File → Open Folder** y elija esa carpeta. Luego **Terminal → New Terminal** y compruebe que dice `powershell`.

## C. Preparación y pruebas automáticas

Pegue cada bloque en la terminal y compare con el resultado esperado. Todo usa una base SQLite nueva dentro de la carpeta de prueba; no toca bases compartidas.

```powershell
php --version
composer install
npm ci
npm run build
```

Esperado: PHP 8.5.x; Composer termina sin errores; `npm run build` termina con `✓ built in ...`.

```powershell
php artisan test
```

Esperado: `Tests: 86 passed (2124 assertions)`. Debe decir `passed` y no `warnings` ni `failed`. Tome una captura de la línea final.

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate --seed
php artisan db:seed --class=KicfCatalogSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

Esperado: `Application key set successfully`; la migración `2026_12_05_235411_add_checkout_token_to_orders_table` aparece como `DONE`; el seeder informa `Insertados: 20. Existentes: 0. Rechazados: 0.`; el servidor muestra `Server running on [http://127.0.0.1:8000]`. Deje esta terminal abierta y use el navegador. Para detener el servidor, pulse `Ctrl+C`.

Opcional, solo si tiene PostgreSQL local con la base `kicf_development` configurada en `.env`: `php tests/run-postgres-tests.php tests/Feature --filter 'CartControllerTest|OrderControllerTest|StoreNavigationTest'`. Esperado: 25 pruebas aprobadas y el mensaje `Removed temporary PostgreSQL schema ...`. Si no tiene PostgreSQL, registre «No ejecutada: sin PostgreSQL local».

## D. Confirmación manual en el navegador

Use datos sintéticos: correo `inspector.t07@example.test`, nombre `Cliente Sintetico`, contraseña `ClaveSintetica-2026`; para el segundo cliente, `otro.t07@example.test`. PAP001 (Bolígrafo azul) cuesta $ 1.500 COP y empieza con 50 unidades.

| Caso / requisito | Pantalla o URL | Pasos y datos | Resultado esperado | Evidencia del agente | Resultado del inspector |
| --- | --- | --- | --- | --- | --- |
| M01 · R05 · QA-09 | <http://127.0.0.1:8000/catalogo/PAP001> | Sin iniciar sesión, escriba `0` en **Cantidad** y pulse el botón de agregar. Repita con `-1`. | El navegador o el servidor rechaza la cantidad; el carrito sigue vacío. | [E08 H04](evidencias/E08-preparacion-manual-y-humo-http.txt) | Conforme / No conforme / Bloqueado |
| M02 · R09 · QA-10 | Misma página | Escriba `51` y agregue. | Mensaje «Solo hay 50 unidades disponibles de Bolígrafo azul»; no se agrega nada. | [E08 H05](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M03 · R05–R06 · QA-08, QA-13 | Misma página y <http://127.0.0.1:8000/carrito> | Agregue `2` unidades y abra **Carrito**. | Mensaje «Producto agregado al carrito»; subtotal y **Total $ 3.000 COP**. | [E08 H06–H07](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M04 · R09 · QA-11 | Carrito | Cambie la cantidad a `60` y pulse **Actualizar**. Después ponga `3`, pulse **Actualizar**, y luego **Quitar**. | Con 60: rechazo y se conserva la cantidad anterior. Con 3: total $ 4.500 COP. Al quitar: carrito vacío. Vuelva a agregar 2 unidades para seguir. | Pruebas `CartControllerTest` en [E02](evidencias/E02-regresion-sqlite.txt) | |
| M05 · R01 · QA-14 | <http://127.0.0.1:8000/pedido> | Sin sesión, pulse **Continuar al pedido**. | Le envía a **Iniciar sesión** (`/iniciar-sesion`). | [E08 H08](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M06 · R01 | <http://127.0.0.1:8000/registro> | Regístrese con el primer correo sintético. | Tras registrarse llega a la confirmación del pedido y el carrito conserva PAP001 × 2. | [E08 H09–H10](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M07 · R06 · QA-13 | Confirmación del pedido | Pulse el botón para confirmar. | Página «Pedido confirmado · No se realizó ningún pago», Pedido #1 con PAP001, 2 × $ 1.500, total $ 3.000 COP. Abra de nuevo `/catalogo/PAP001`: el stock bajó de 50 a 48. | [E08 H11–H12](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M08 · idempotencia | Página del pedido | Pulse **Atrás** en el navegador hasta la confirmación y envíela otra vez. | Vuelve al mismo Pedido #1; no aparece un pedido #2 y el stock sigue en 48. | [E08 H13](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M09 · privacidad | <http://127.0.0.1:8000/pedidos/1> | Cierre sesión, regístrese con el segundo correo y abra esa dirección. | Página 404: un cliente no ve pedidos ajenos. | [E08 H14](evidencias/E08-preparacion-manual-y-humo-http.txt) | |
| M10 · QA-19 | No requiere navegador | Lea [E06](evidencias/E06-postgresql-concurrencia.txt). Si tiene PostgreSQL, puede repetir con los scripts de `evidencias/scripts/`. | Dos compradores por la última unidad: uno confirma y otro es rechazado, stock final 0. Misma confirmación enviada dos veces a la vez: un solo pedido. | [E06](evidencias/E06-postgresql-concurrencia.txt) | Conforme por lectura / Reproducido / No ejecutada |

Revise también la pestaña **Files changed** (GitHub) o **Changes** (GitLab): 16 archivos, +1105 −5 líneas. A 150 líneas por hora la revisión completa toma unas 7 h 20 min; puede dividirla por bloques (servicio y controladores, vistas, pruebas).

## E. Entrega del resultado

1. Capture cada resultado con `Win + Shift + S` y guárdelo en una carpeta personal fuera de la copia de prueba. Para la terminal, seleccione el texto y cópielo en un archivo `.txt`.
2. Anote los minutos efectivos de inspección, sin contar interrupciones.
3. Copie el modelo que le corresponda de [NOTAS_REVISION.md](NOTAS_REVISION.md), complételo con lo que usted observó y péguelo como comentario en el PR o MR, adjuntando sus capturas.
4. Si todo es conforme: en GitHub, **Files changed → Review changes → Approve → Submit review**; en GitLab, **Approve**. Si hay defectos, use el modelo de devolución. No pulse **Merge**.

No necesita hacer commits, push ni editar código.
