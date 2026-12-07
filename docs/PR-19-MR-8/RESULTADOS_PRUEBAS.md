# Resultados técnicos · Incidencia T07 · 42703

**Ejecución T07-42703-20261206 · 06/12/2026, Bogotá.** La ejecutó Claude, agente de validación técnica (IA). Claude también redactó la corrección documental, así que esta validación no es independiente. La revisión independiente corresponde al Inspector 1.

| Referencia | Valor |
| --- | --- |
| Base | `main` `1d303eedb932803dff173508cda7d8340c7bd079`, igual en GitHub y GitLab |
| Commit documental | `918451d` |
| Código probado | El de la base. La rama no cambia código ([E01](evidencias/E01-git-diff.txt)) |
| SHA final | Se registra en la descripción de cada solicitud |

## Causa

El checkout guarda `orders.checkout_token` para que un reintento no duplique el pedido. En la base local de JLCA, después de actualizar `main`, faltaban las migraciones `2026_12_05_230618_add_is_admin_to_users_table` y `2026_12_05_235411_add_checkout_token_to_orders_table`. El `INSERT` en `orders` falló con `SQLSTATE[42703]` y se devolvió un error 500. El código es correcto: la base no estaba migrada.

## Controles

| Control | Comando | Esperado | Observado | Evidencia |
| --- | --- | --- | --- | --- |
| Alcance y espacios | `git diff --stat` y `git diff --check` frente a la base | Solo documentación y sin errores | Solo documentación, salida 0 | [E01](evidencias/E01-git-diff.txt) |
| Reproducción y corrección | `reproducir-42703.sh` | Sin la migración: 500 con 42703 y sin pedido. Tras `migrate`: 302 y pedido de 5.100 COP | Igual a lo esperado. Stock de 50 a 49 y de 60 a 57. Cero errores nuevos. Esquema eliminado | [E02](evidencias/E02-reproduccion-42703.txt) |
| PostgreSQL dirigido | `php tests/run-postgres-tests.php tests/Feature --filter OrderControllerTest` | 7 pruebas y 137 aserciones, como indica la documentación | 7 y 137, salida 0 | [E03](evidencias/E03-postgresql.txt) |
| PostgreSQL completo | `php tests/run-postgres-tests.php` | Sin fallos | 25 pruebas y 792 aserciones, salida 0 | [E03](evidencias/E03-postgresql.txt) |
| Base local | `migrate:status` y consulta de esquema en solo lectura | Seis migraciones, columna e índice presentes | Conforme. Lote 2 aplicado. 0 pedidos | [E04](evidencias/E04-base-local-solo-lectura.txt) |
| Enlaces y anclas | Comprobación de enlaces relativos y anclas en los documentos modificados | Todos los destinos existen | Ver E05 | [E05](evidencias/E05-enlaces.txt) |
| Confirmación manual (JLCA) | Compra en `localhost:8000` y consultas en pgAdmin | Pedido de 5.100 COP sin error 500, token guardado y stock descontado | Pedido #1 de 5.100 COP y pedido #2 de 3.600 COP. Stock PAP001 de 50 a 49 y PAP002 de 60 a 54. Sin 42703 nuevos | [E06](evidencias/E06-jlca-pedido-1.png), [E07](evidencias/E07-jlca-pgadmin-orders.png), [E08](evidencias/E08-jlca-confirmacion-manual.txt) |
| CI | GitHub Actions y GitLab CI sobre el SHA final | Correctas | Se registra en las solicitudes | — |

## Pendiente

- Inspección del Inspector 1.
