# Índice de evidencias

Ejecución técnica del agente T04-P13-20261205 sobre `519b5ad6403830f82b4b2edceaa238c69c249590`. El [informe de resultados](../RESULTADOS_PRUEBAS.md) identifica el árbol funcional equivalente de GitHub y los comandos.

- [E01 · SQLite](E01-regresion.txt) · Regresión general y QA-15/QA-16.
- [E02 · PostgreSQL](E02-postgresql.txt) · Auth, permisos e historial en esquema aislado.
- [E03 · Controles](E03-controles.txt) · Formato, compilación, rutas protegidas y diff.
- [E04 · Conciliación con T07 y T14](E04-conciliacion-20261206.txt) · Revalidación técnica de Codex del 06/12/2026, QA-14, QA-15, QA-16 y regresión de navegación de QA-20.
- [E05 · SQLite](E05-claude-sqlite-20261206.txt), [E06 · PostgreSQL](E06-claude-postgresql-20261206.txt) y [E07 · Controles y revisión](E07-claude-controles-20261206.txt). Agente: Claude, Inspector 2 (IA), 06/12/2026, sobre los SHA finales `7a9063b` (GitLab) y `789dacd` (GitHub), árbol `3ce5c09`.
- Evidencia humana pendiente de aportar en las solicitudes.
- [E08 · Integridad y regresión de `main`](E08-validacion-posmerge-20261206.txt). Validación posterior a la fusión por Codex el 06/12/2026 sobre `9a1537c`. Cubre la integración técnica de T04, T07 y T14.
