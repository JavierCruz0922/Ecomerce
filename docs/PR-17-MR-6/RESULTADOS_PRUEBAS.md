# Resultados de pruebas del agente · T14/P04 · PR #17 · MR !6

| Dato | Valor |
| --- | --- |
| Tarea | [T14](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14) · P04 (CI); P16 pendiente |
| Solicitudes | [PR #17](https://github.com/JavierCruz0922/Ecomerce/pull/17) · [MR !6](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6) |
| Ejecución | `T14-claude-20261205-01` · Claude, Inspector 2 técnico (IA) · 05/12/2026, 19:11–19:21, Bogotá (UTC-05:00): pruebas locales y GitLab · `T14-claude-20261205-02` · 05/12/2026, 20:20–20:30: GitHub Actions con `gh` y pipeline de GitLab del SHA final · `T14-claude-20261205-03` · 05/12/2026, 20:35–20:45: revalidación de la corrección de O1 en `c69f485` |
| SHA base | `c979a8d03df68dfc66f9b47f69dfb153e63fe9da` |
| SHA probado | `ff8452c3049ae65fd3095c27bbf449923c406da9` (copia limpia con `git worktree`) y, tras la corrección de O1, `c69f485198d1b20341f0957cbb10553a8099bad8` (CI de ambas plataformas) |
| SHA de la entrega revisada | `d6f52906260cf7e0757e8fb16b6b7ddd52c28081`. Solo agrega `docs/PR-17-MR-6/ENTREGA_DESARROLLO.md` respecto del SHA probado. |
| Entorno local | Windows 11, PHP 8.5.12, Composer 2.11.1, Node 26.13.1 (el CI usa Node 24), SQLite en memoria |
| Plan | [docs/PLAN_PRUEBAS.md](../PLAN_PRUEBAS.md) · guía humana: [CONFIRMACION_PRUEBAS.md](CONFIRMACION_PRUEBAS.md) |

## Resultados

| ID | Criterio de la entrega | Comando o acción | Esperado | Obtenido | Estado | Evidencia |
| --- | --- | --- | --- | --- | --- | --- |
| E01 | Diff y alcance | `git diff --check c979a8d...HEAD`, `git diff --stat` | Sin errores; solo CI | exit 0; 2 archivos, +91 | Conforme | [E01](evidencias/E01-git-diff.txt) |
| E02 | Criterio 2: instalación desde el lock y plataforma | `composer validate --no-check-publish`, `composer install`, `composer check-platform-reqs` | Válido e instalable | `composer.json is valid`; instalación y plataforma exit 0 | Conforme | [E02](evidencias/E02-composer.txt) |
| E03 | Criterio 2: Pint | `php vendor/bin/pint --test` | passed | passed, exit 0 | Conforme | [E03](evidencias/E03-pint.txt) |
| E04 | Criterio 3: JUnit | `php artisan test --compact --log-junit phpunit-results.xml` | Pruebas aprobadas y JUnit generado | 67 pruebas, 1833 aserciones, exit 0; JUnit con 0 errores y 0 fallos | Conforme | [E04](evidencias/E04-phpunit-junit.txt), [XML](evidencias/E04-phpunit-results.xml) |
| E05 | Criterio 2: build Vite | `npm ci --no-audit`, `npm run build` | Compila | exit 0 y `✓ built` | Conforme | [E05](evidencias/E05-frontend-build.txt) |
| E06 | Regresión sin advertencias ocultas | `php artisan test` y `phpunit --display-all-issues` en entorno limpio con `.env` vacío | Sin advertencias | 67 passed; `OK (67 tests, 1833 assertions)` | Conforme | [E06](evidencias/E06-regresion-entorno-limpio.txt) |
| E07 | Criterio 1: ejecución en GitLab del SHA funcional y del final | API de GitLab: pipelines 3158946438 (`ff8452c`) y 3158949338 (`d6f5290`) | Dos jobs en verde | Ambas `success`; `phpunit` y `assets` en verde; imágenes `composer:2` (PHP 8.5.13) y `node:24-bookworm` | Conforme | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) |
| E07 | Criterio 3: JUnit en GitLab | `test_report` de ambas pipelines | 67 pruebas | total 67, success 67, failed 0, error 0; artefacto `junit` cargado | Conforme | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) |
| E07 | Criterio 2: salida de PHPUnit en CI | Log del job `phpunit` | `67 passed` | **`Tests: 66 warnings, 1 passed (1833 assertions)`**. Reproducido en local sin `.env`; desaparece con un `.env` vacío. Ver O1 | No conforme (observación O1) | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) |
| — | Criterio 3: credenciales y datos | Lectura de YAML y logs de GitLab | Sin secretos ni producción | Sin variables secretas ni bases externas. El log de GitLab incluye en la línea de subida de artefactos un fragmento del token del job, generado por el runner y no por el proyecto; se omitió de la evidencia | Conforme | [E07](evidencias/E07-diagnostico-advertencias-ci.txt) |
| E08 | Criterio 1: ejecución en GitHub Actions de los tres SHA | `gh run list`, `gh run view`, `gh pr checks 17` | Dos jobs en verde por SHA | Runs 47585200828 (`ff8452c`), 47585380918 (`d6f5290`) y 47588041117 (`71c2696`): `success`; jobs **PHP 8.5 and SQLite** (11/11 pasos) y **Vite build** (8/8) en verde | Conforme | [E08](evidencias/E08-github-actions-resumen.txt), [logs E09](evidencias/E09-github-actions-run-47588041117.txt) |
| E10 | Criterio 3: artefacto JUnit en GitHub | `gh run download` de los tres runs | Artefacto disponible y limpio | `phpunit-results` presente en los tres runs (7 días); JUnit 67 pruebas, 1833 aserciones, 0 errores, 0 fallos | Conforme | [E10](evidencias/E10-github-junit-run-47588041117.xml) |
| E08 | Criterio 3: credenciales en GitHub | Logs de los dos jobs | Solo lectura y sin secretos | `GITHUB_TOKEN`: `Contents: read`, `Metadata: read`; `persist-credentials: false`; tokens enmascarados `***` | Conforme | [E08](evidencias/E08-github-actions-resumen.txt) |
| E08 | Criterio 2: salida de PHPUnit en GitHub | Log del job **PHP 8.5 and SQLite** | `67 passed` | **`Tests: 66 warnings, 1 passed (1833 assertions)`** en los tres runs: O1 se reproduce también en GitHub | No conforme (O1) | [E09](evidencias/E09-github-actions-run-47588041117.txt) |
| E08 | Criterio 1: pipeline de GitLab del SHA final | API de GitLab, pipeline 3159027667 (`71c2696`) | Dos jobs en verde | `success`; `phpunit` y `assets` en verde; JUnit 67/67; log con `66 warnings, 1 passed` | Conforme, con O1 | [E08](evidencias/E08-github-actions-resumen.txt) |
| E11 | Corrección de O1 (`c69f485`) | `git diff 71c2696 c69f485`; `gh run view 47593211082`; pipeline GitLab 3159127330 | `touch .env` antes de PHPUnit; `67 passed` sin advertencias | Diff de 2 líneas, exactamente la corrección pedida. GitHub: jobs en verde (12/12 y 8/8), `Tests: 67 passed (1833 assertions)`. GitLab: jobs en verde, `Tests: 67 passed (1833 assertions)`, JUnit 67/67 | Conforme | [E11](evidencias/E11-revalidacion-correccion-o1.txt), [E12](evidencias/E12-github-actions-run-47593211082.txt), [E13](evidencias/E13-github-junit-run-47593211082.xml) |
| — | Criterio 4: ejecución en `main` tras integrar | — | — | Depende de la integración autorizada | No aplica (pendiente de integración) | — |

## Observaciones

**O1 · Advertencias falsas en la salida de PHPUnit del CI. Defecto de la configuración de CI de T14, devuelto a Codex. Corregido en `c69f485` y verificado en ambas plataformas ([E11](evidencias/E11-revalidacion-correccion-o1.txt)).** Se reproducía en GitLab y en GitHub Actions para los tres SHA. El runner no tiene `.env`. En cada prueba de Feature, Laravel intenta leerlo con `@file_get_contents` (phpdotenv) y la impresora de `php artisan test` cuenta ese fallo silenciado como advertencia. Las 67 pruebas pasan y el JUnit está limpio, pero 66 advertencias falsas en cada ejecución ocultarían una advertencia real. Corrección propuesta, de una línea por plataforma antes de las pruebas:

- `.gitlab-ci.yml`, job `phpunit`, antes de `php artisan test`: `- touch .env`
- `.github/workflows/ci.yml`, job `phpunit`, antes de `php artisan test`: `- run: touch .env`

**O2 · Imágenes de GitLab sin fijar.** `composer:2` y `node:24-bookworm` son etiquetas que cambian con el tiempo; el script ya falla si PHP deja de ser 8.5. GitHub sí fija las acciones por SHA. Fijar las imágenes por digest daría la misma reproducibilidad; es una mejora opcional.

**O3 · `phpunit-results.xml` no está en `.gitignore`.** Al reproducir los comandos en local, el archivo queda sin rastrear y podría subirse por error. Mejora opcional.

**O4 · Formato de salida para agentes.** Cuando `php artisan test` detecta un agente (Claude Code o Codex), la salida JSON resumida no muestra advertencias. Por eso O1 no apareció en las comprobaciones de desarrollo. Conviene que las evidencias del agente incluyan una ejecución en entorno limpio, como E06.

**O5 · Aviso de obsolescencia de Node.js 20 en GitHub Actions (configuración de la plataforma, no es un defecto del código).** GitHub informa `Node.js 20 is deprecated` para `actions/upload-artifact@ea165f8d…` y la fuerza a ejecutarse en Node.js 24. El artefacto se sube correctamente. Mejora sugerida: fijar por SHA una versión de `actions/upload-artifact` que declare Node.js 24.

Resultado del Inspector 2: **CONFORME en `c69f485`**. O1 fue devuelto a Codex, corregido y revalidado. O2, O3 y O5 son mejoras no bloqueantes. El par PR #17 / MR !6 pasa a Ready for review para la inspección humana.

## Pendientes

- Inspección humana del Inspector 1 (@barbosajc205 en GitLab; Juanito205 en GitHub).
- P16 y la ejecución de CI en `main` después de la integración autorizada.

## Cierre de la verificación integral · 06/12/2026

T14 se cerró con ambos pipelines aprobados y el espejo GitLab hacia GitHub comprobado. El periodo anterior de divergencia queda como evidencia histórica. [Informe integral sobre d64654d](../VERIFICACION-INTEGRAL-20261206/INFORME_VERIFICACION_INTEGRAL.md).
