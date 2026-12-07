# Evidencias del PR #19 y el MR !8

Ejecución T07-42703-20261206 de Claude, agente de validación técnica (IA), sobre el código de `main` `1d303ee`. La rama solo cambia documentación. Los SHA finales están en las solicitudes.

- [E01 · Alcance y diff](E01-git-diff.txt). Agente.
- [E02 · Reproducción y corrección del 42703](E02-reproduccion-42703.txt). Agente. Caso de la incidencia; cubre QA-14 y QA-17.
- [E03 · PostgreSQL](E03-postgresql.txt). Agente. `OrderControllerTest` dirigido y suite completa; cubre QA-18.
- [E04 · Base local en solo lectura](E04-base-local-solo-lectura.txt). Agente.
- [E05 · Enlaces y anclas](E05-enlaces.txt). Agente.
- [Script de reproducción](scripts/reproducir-42703.sh).
- [E06 · Pedido #1 en localhost:8000](E06-jlca-pedido-1.png). JLCA. 5.100 COP, sin error 500.
- [E07 · Tabla `orders` en pgAdmin](E07-jlca-pgadmin-orders.png). JLCA. Pedido 1 con `checkout_token`.
- [E08 · Confirmación manual en la base local](E08-jlca-confirmacion-manual.txt). JLCA; registro de Claude con las salidas aportadas. Migraciones, pedidos #1 y #2, stock y registro de errores.
