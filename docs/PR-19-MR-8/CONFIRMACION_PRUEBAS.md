# Confirmación de la incidencia T07 · 42703

[Tarea T07](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7) · [PR #19](https://github.com/JavierCruz0922/Ecomerce/pull/19) · [MR !8](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/8) · [Incidencia](../Ecomerce/06-Errores/Incidencias-KICF.md#t07--error-500-al-confirmar-un-pedido)

**Tipo de entrega:** documental, con reproducción técnica. No cambia código, configuración ni dependencias.

## 1. Comprobar la versión

En la solicitud, abre **Commits**. Compara el SHA completo del último commit con el **SHA de la rama de origen (HEAD)** de la descripción. Si no coinciden, consulta al autor antes de seguir.

- **Revisión documental, sin instalar nada.** Abre **Files changed** (GitHub) o **Changes** (GitLab). Lee los cambios de `docs/Ecomerce/06-Errores/Incidencias-KICF.md` y `docs/BASE_DATOS_POSTGRESQL.md`, y comprueba que sus enlaces abren el destino correcto.
- **Reproducción técnica, opcional.** Descarga el ZIP del SHA final desde la descripción, extráelo en una carpeta nueva y ábrelo en VS Code. Usa la carpeta que contiene `artisan`. Copia allí tu `.env` local, que debe apuntar a PostgreSQL `kicf_development`. No lo adjuntes ni lo publiques.

## 2. Reproducción en un esquema aislado (opcional)

En VS Code abre **Terminal → New Terminal** y elige **Git Bash**. Ejecuta:

```bash
composer install --no-interaction
bash docs/PR-19-MR-8/evidencias/scripts/reproducir-42703.sh
```

El script crea un esquema temporal `ecomerce_conc_<hex>` y deja `public` sin tocar. Revierte la migración `checkout_token`, compra un bolígrafo azul y tres lápices HB, aplica `php artisan migrate`, repite la confirmación y al final elimina el esquema.

**Resultado esperado** (compáralo con [E02](evidencias/E02-reproduccion-42703.txt)):

| Paso | Resultado esperado |
| --- | --- |
| Antes de migrar | `Total del pedido $ 5.100 COP`, `POST /pedido -> 500` y `SQLSTATE[42703]` en el registro. Pedidos: 0. Stock 50 y 60. |
| Después de `migrate` | `POST /pedido -> 302 …/pedidos/1`, `Total $ 5.100 COP` y las líneas PAP001×1 y PAP002×3. Stock 49 y 57. Cero errores nuevos. |
| Cierre | `Esquema temporal … eliminado.` |

Si el script se detiene con «Se requiere pgsql/kicf_development», tu `.env` no apunta a esa base. Detente y repórtalo.

Para la regresión de PostgreSQL, opcional, ejecuta `php tests/run-postgres-tests.php tests/Feature --filter OrderControllerTest`. Se esperan 7 pruebas y 137 aserciones, con salida 0 ([E03](evidencias/E03-postgresql.txt)).

## 3. Confirmación manual en la base local (JLCA)

| Caso | Pantalla | Pasos | Resultado esperado |
| --- | --- | --- | --- |
| Base migrada | Terminal en la carpeta habitual del proyecto | `php artisan migrate:status --no-interaction` | Seis migraciones en estado `Ran`. Las dos de diciembre aparecen en el lote 2. |
| Pedido confirmado | `http://localhost:8000` | Inicia sesión con tu cuenta local de prueba. Agrega un bolígrafo azul y tres lápices HB. Abre **Confirmar pedido** y pulsa **Confirmar pedido**. | Se abre el detalle del pedido por 5.100 COP, sin error 500. |

## 4. Entrega del resultado

Captura la pantalla con `Win + Shift + S` y adjúntala al comentario. Registra los minutos efectivos y completa el [modelo de revisión](NOTAS_REVISION.md). No necesitas hacer commits.
