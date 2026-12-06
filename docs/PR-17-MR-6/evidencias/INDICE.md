# Índice de evidencias · T14 · PR #17 · MR !6

Ejecución `T14-claude-20261205-01` del 05/12/2026, Bogotá. SHA probado `ff8452c3049ae65fd3095c27bbf449923c406da9`. Los archivos son salidas reales; se retiraron las rutas locales y la línea del log de GitLab que contiene un fragmento de token del runner. Las evidencias humanas se adjuntan en los comentarios de cada inspector.

| Archivo | Criterio | Origen | Fecha (Bogotá) | SHA | Descripción |
| --- | --- | --- | --- | --- | --- |
| [E01-git-diff.txt](E01-git-diff.txt) | Alcance del diff | Agente | 05/12/2026 19:11 | ff8452c | `git diff --check` y estadística frente a `c979a8d` |
| [E02-composer.txt](E02-composer.txt) | 2 | Agente | 05/12/2026 19:11 | ff8452c | `composer validate`, `install` y `check-platform-reqs` |
| [E03-pint.txt](E03-pint.txt) | 2 | Agente | 05/12/2026 19:11 | ff8452c | `pint --test` aprobado |
| [E04-phpunit-junit.txt](E04-phpunit-junit.txt) | 2 y 3 | Agente | 05/12/2026 19:11 | ff8452c | `php artisan test --compact --log-junit`: 67 pruebas, 1833 aserciones |
| [E04-phpunit-results.xml](E04-phpunit-results.xml) | 3 | Agente | 05/12/2026 19:11 | ff8452c | JUnit generado en local, con rutas relativas |
| [E05-frontend-build.txt](E05-frontend-build.txt) | 2 | Agente | 05/12/2026 19:12 | ff8452c | `npm ci --no-audit` y `npm run build` |
| [E06-regresion-entorno-limpio.txt](E06-regresion-entorno-limpio.txt) | 2 | Agente | 05/12/2026 19:15 | ff8452c | `php artisan test` y `phpunit --display-all-issues` en entorno limpio con `.env` vacío |
| [E07-diagnostico-advertencias-ci.txt](E07-diagnostico-advertencias-ci.txt) | 1, 2 y 3; observación O1 | Agente | 05/12/2026 19:20 | ff8452c y d6f5290 | Pipelines de GitLab 3158946438 y 3158949338, reporte JUnit, extractos de log, reproducción y causa de las 66 advertencias |
| [E08-github-actions-resumen.txt](E08-github-actions-resumen.txt) | 1, 2 y 3; O1 y O5 | Agente | 05/12/2026 20:25 | ff8452c, d6f5290 y 71c2696 | Ejecución `T14-claude-20261205-02`: PR #17, runs de GitHub Actions, jobs, artefactos, permisos del token y pipeline 3159027667 de GitLab |
| [E09-github-actions-run-47585200828.txt](E09-github-actions-run-47585200828.txt) | 1 y 2 | Agente | 05/12/2026 20:25 | ff8452c | Log completo de GitHub Actions (`gh run view --log`, sin códigos de color) |
| [E09-github-actions-run-47585380918.txt](E09-github-actions-run-47585380918.txt) | 1 y 2 | Agente | 05/12/2026 20:25 | d6f5290 | Log completo de GitHub Actions |
| [E09-github-actions-run-47588041117.txt](E09-github-actions-run-47588041117.txt) | 1 y 2 | Agente | 05/12/2026 20:25 | 71c2696 | Log completo de GitHub Actions del SHA final |
| [E10-github-junit-run-47585200828.xml](E10-github-junit-run-47585200828.xml) | 3 | Agente | 05/12/2026 20:25 | ff8452c | Artefacto `phpunit-results` descargado con `gh run download` |
| [E10-github-junit-run-47585380918.xml](E10-github-junit-run-47585380918.xml) | 3 | Agente | 05/12/2026 20:25 | d6f5290 | Artefacto `phpunit-results` |
| [E10-github-junit-run-47588041117.xml](E10-github-junit-run-47588041117.xml) | 3 | Agente | 05/12/2026 20:25 | 71c2696 | Artefacto `phpunit-results` del SHA final |
