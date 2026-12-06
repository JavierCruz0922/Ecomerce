# Confirmación de pruebas · T14/P04 · PR #17 · MR !6

Guía para que el inspector compruebe la configuración de CI sin conocimientos de Git. Si un paso falla, deténgase, tome una captura y avise a JavierCruz0922 (autor) en el comentario del PR/MR.

## A. Identificación

| Dato | Valor |
| --- | --- |
| Tarea | [T14 · Validación CI y GitLab espejo de GitHub](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14) · incremento P04 (CI); P16 sigue pendiente |
| Solicitudes | [PR #17](https://github.com/JavierCruz0922/Ecomerce/pull/17) (`github/javiercruz0922/issue-14-preparacion-ci`) · [MR !6](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6) (`gitlab/javiercruz0922/issue-14-preparacion-ci`) |
| SHA base | `c979a8d03df68dfc66f9b47f69dfb153e63fe9da` |
| SHA funcional probado (igual en ambas plataformas) | `ff8452c3049ae65fd3095c27bbf449923c406da9` |
| SHA final | Es el commit que publica esta carpeta. Lo encontrará en la nota técnica del PR/MR y en la pestaña **Commits**. Entre `ff8452c` y el SHA final solo se agregaron archivos de `docs/PR-17-MR-6/`. |
| Tipo de entrega | Configuración: `.gitlab-ci.yml` y `.github/workflows/ci.yml` (2 archivos, +91 líneas) |
| Plan de pruebas | [docs/PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md) |
| Resultados del agente | [RESULTADOS_PRUEBAS.md](RESULTADOS_PRUEBAS.md) · [índice de evidencias](evidencias/INDICE.md) |

Antes de empezar, confirme en la pestaña **Commits** que el último commit coincide con el SHA final publicado en la nota técnica.

## B. Revisión principal (no requiere instalar nada)

1. Abra **Files changed** (GitHub) o **Changes** (GitLab) y lea los dos archivos. Son 91 líneas: a 150 líneas por hora, unos 40 minutos.
2. Compruebe en cada archivo:
   - PHP 8.5 con SQLite en memoria (`DB_CONNECTION: sqlite`, `DB_DATABASE: ':memory:'`).
   - Pasos `composer validate`, `composer install`, `composer check-platform-reqs`, `pint --test` y `php artisan test --log-junit phpunit-results.xml`.
   - Trabajo de frontend con Node 24, `npm ci --no-audit` y `npm run build`.
   - En GitHub: acciones fijadas por SHA, `permissions: contents: read` y `persist-credentials: false`.
   - No hay contraseñas, tokens ni bases externas.
3. Abra la pipeline del SHA final en GitLab: MR !6 → pestaña **Pipelines**. La del SHA funcional es <https://gitlab.com/javiercruz0922/ecomerce/-/pipelines/3158946438>. Compruebe que `phpunit` y `assets` están en verde y abra la pestaña **Tests**: debe mostrar 67 pruebas con 0 fallos.
4. Abra el log del job `phpunit` y busque la línea `Tests:`. Hoy dice **«66 warnings, 1 passed (1833 assertions)»**. Es la observación O1 de los resultados: las 67 pruebas pasan, pero las advertencias se deben a que el runner no tiene `.env`. Decida si la acepta como observación o pide corrección.
5. En GitHub: PR #17 → pestaña **Checks**, o <https://github.com/JavierCruz0922/Ecomerce/actions/runs/47588041117> (SHA final `71c2696`). Compruebe los jobs **PHP 8.5 and SQLite** y **Vite build** en verde y el artefacto `phpunit-results`. En el log del job de PHP, la línea `Tests:` también dice «66 warnings» (O1). El agente lo verificó en [E08](evidencias/E08-github-actions-resumen.txt).

## C. Reproducción local (opcional)

Solo si tiene PHP 8.5 con pdo_sqlite, Composer 2 y Node instalados.

1. Descargue el ZIP del SHA funcional con su sesión iniciada:
   - GitHub: <https://github.com/JavierCruz0922/Ecomerce/archive/ff8452c3049ae65fd3095c27bbf449923c406da9.zip>
   - GitLab: <https://gitlab.com/javiercruz0922/ecomerce/-/archive/ff8452c3049ae65fd3095c27bbf449923c406da9/ecomerce-ff8452c3049ae65fd3095c27bbf449923c406da9.zip>
2. Extráigalo en una carpeta nueva y ábrala en Visual Studio Code (**File → Open Folder**, luego **Terminal → New Terminal**).
3. Pegue los bloques:

```powershell
composer validate --no-check-publish
composer install --no-interaction --prefer-dist --no-progress
composer check-platform-reqs
php vendor/bin/pint --test
```

Esperado: `./composer.json is valid`, instalación sin errores, todas las dependencias con `success` y Pint aprobado.

```powershell
php artisan test --compact --log-junit phpunit-results.xml
```

Esperado sin `.env` en la carpeta: `Tests: 66 warnings, 1 passed (1833 assertions)`, igual que en CI. Para comprobar la causa, cree un `.env` vacío y repita:

```powershell
New-Item .env -ItemType File
php artisan test --compact
```

Esperado: `Tests: 67 passed (1833 assertions)`.

```powershell
npm ci --no-audit
npm run build
```

Esperado: `✓ built in ...`.

## D. Casos para registrar

| Caso | Dónde | Acción | Resultado esperado | Evidencia del agente | Resultado del inspector |
| --- | --- | --- | --- | --- | --- |
| C01 · mismo SHA | Pestaña **Commits** del PR y del MR | Comparar el commit funcional | `ff8452c` en ambas plataformas | [RESULTADOS](RESULTADOS_PRUEBAS.md) | Conforme / No conforme / Bloqueado |
| C02 · jobs GitLab | Pipelines del MR !6 | Abrir las pipelines | `phpunit` y `assets` en verde, PHP 8.5, Node 24, imágenes `composer:2` y `node:24-bookworm` | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) | |
| C03 · JUnit GitLab | Pestaña **Tests** de la pipeline | Revisar el reporte | 67 pruebas, 0 fallos, 0 errores | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) | |
| C04 · jobs GitHub | **Checks** del PR #17 | Abrir la ejecución | Dos jobs en verde y artefacto `phpunit-results` | [E08](evidencias/E08-github-actions-resumen.txt), [E09](evidencias/E09-github-actions-run-47588041117.txt) | |
| C05 · seguridad | Archivos YAML y logs | Leer | Sin credenciales impresas ni bases de producción; permisos de solo lectura en GitHub | [RESULTADOS](RESULTADOS_PRUEBAS.md) | |
| C06 · advertencias | Log del job `phpunit` | Buscar `Tests:` | Decisión del inspector sobre la observación O1 | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) | Aceptada / Requiere corrección |

## E. Entrega del resultado

Capture con `Win + Shift + S`, anote sus minutos efectivos, copie el modelo de [NOTAS_REVISION.md](NOTAS_REVISION.md) en el PR o MR con sus capturas, y apruebe o devuelva en la interfaz. No pulse **Merge**. No necesita hacer commits ni push.
