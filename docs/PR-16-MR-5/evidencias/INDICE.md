# Índice de evidencias · T07 · PR #16 · MR !5

Ejecución `T07-claude-20261205-01` del 05/12/2026, Bogotá. SHA probado `622c42f9dbf79410d328747a26ef47c525b602d9`. Los archivos son salidas reales; se revisaron para que no contengan credenciales ni rutas personales. Las evidencias humanas se adjuntan en los comentarios de cada inspector.

| Archivo | Caso del plan | Origen | Fecha (Bogotá) | SHA | Descripción |
| --- | --- | --- | --- | --- | --- |
| [E01-git-diff.txt](E01-git-diff.txt) | QA-21 | Agente | 05/12/2026 19:07 | 622c42f | `git diff --check` y estadística frente a `c979a8d` |
| [E02-regresion-sqlite.txt](E02-regresion-sqlite.txt) | Regresión, QA-08 a QA-18 | Agente | 05/12/2026 19:07 | 622c42f | `php artisan test --compact`: 86 pruebas, 2124 aserciones |
| [E03-pint.txt](E03-pint.txt) | Formato | Agente | 05/12/2026 19:07 | 622c42f | `pint --test` aprobado |
| [E04-build.txt](E04-build.txt) | Build | Agente | 05/12/2026 19:08 | 622c42f | `npm run build` correcto |
| [E05-postgresql.txt](E05-postgresql.txt) | Suite dirigida PostgreSQL | Agente | 05/12/2026 19:08 | 622c42f | 25 pruebas, 682 aserciones; esquema temporal eliminado |
| [E06-postgresql-concurrencia.txt](E06-postgresql-concurrencia.txt) | QA-19 e idempotencia concurrente | Agente | 05/12/2026 19:09 | 622c42f | Dos procesos con conexiones PostgreSQL independientes; 5 escenarios |
| [E07-migracion-reversion-postgresql.txt](E07-migracion-reversion-postgresql.txt) | Migración nueva | Agente | 05/12/2026 19:10 | 622c42f | `migrate`, `rollback --step=1`, `migrate` |
| [E08-preparacion-manual-y-humo-http.txt](E08-preparacion-manual-y-humo-http.txt) | QA-01, QA-08 a QA-11, QA-13, QA-14 | Agente | 05/12/2026 19:17–19:20 | 622c42f | Preparación de la guía y flujo HTTP H01–H14 |
| [E09-regresion-entorno-limpio.txt](E09-regresion-entorno-limpio.txt) | Regresión sin advertencias ocultas | Agente | 05/12/2026 19:15 | 622c42f | `php artisan test` y `phpunit --display-all-issues` en entorno limpio |
| [scripts/conc.php](scripts/conc.php), [scripts/ctl.php](scripts/ctl.php) | QA-19 | Agente | 05/12/2026 | — | Scripts usados en E06 y E07; solo operan en esquemas `ecomerce_conc_*` de `kicf_development` |
| [scripts/humo.sh](scripts/humo.sh) | Flujo HTTP | Agente | 05/12/2026 | — | Script usado en E08 contra `php artisan serve` en el puerto 8017 |
