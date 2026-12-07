# Incidencias del catálogo KICF

## T07 · Error 500 al confirmar un pedido

**Reportó:** Javier Leonardo Cruz Aguilar (JLCA). **Fecha:** 06/12/2026, Bogotá. **Estado:** corregido y verificado en el entorno local. [T07 en GitLab](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7).

| Campo | Registro |
| --- | --- |
| Entorno | Laravel 13.40.0, PHP 8.5.12, `localhost:8000` y PostgreSQL local `kicf_development`, esquema `public`. |
| Usuario de prueba | `jc@jc.com` (cuenta de la reproducción manual local). |
| Fase de detección | Prueba manual de confirmación de pedido. |
| Impacto | La respuesta HTTP 500 impidió confirmar el pedido desde el resumen. |
| Evidencia visual aportada por JLCA | La captura muestra el resumen previo a la confirmación, con un bolígrafo azul por 1.500 COP y tres lápices de grafito HB por 3.600 COP, para un total de 5.100 COP. |

### Pasos y resultado

1. Iniciar sesión con la cuenta de prueba `jc@jc.com`, agregar al carrito los productos indicados y abrir **Confirmar pedido**.
2. Comprobar que el resumen muestra el total de **5.100 COP**.
3. Pulsar **Confirmar pedido**. La aplicación envía `POST /pedido`.

Se esperaba que la aplicación revalidara las existencias, guardara el pedido y abriera su detalle. La solicitud falló al intentar insertar en `orders`. El mensaje relevante del registro fue:

```text
Illuminate\Database\QueryException — Internal Server Error
SQLSTATE[42703]: Undefined column: 7 ERROR:
no existe la columna «checkout_token» en la relación «orders»
```

### Causa y corrección

El checkout usa `orders.checkout_token` para reconocer reintentos y evitar pedidos duplicados. La base local se había quedado con el esquema anterior: la migración que agrega la columna y el índice único sobre `(user_id, checkout_token)` figuraba como pendiente. También estaba pendiente la migración de `users.is_admin`.

Se confirmó la conexión a la base local con `php artisan migrate:status --no-interaction` y se aplicaron las dos migraciones pendientes mediante `php artisan migrate --no-interaction`. Se verificaron ambas columnas y el índice único. Los conteos de usuarios, productos, pedidos y líneas de pedido se conservaron durante la intervención. [Diagnóstico y comandos](../../BASE_DATOS_POSTGRESQL.md#error-42703-al-confirmar-un-pedido).

### Verificación

La ejecución dirigida de `OrderControllerTest` en un esquema temporal de PostgreSQL pasó con **7 pruebas y 137 aserciones**. El runner eliminó el esquema al terminar. La captura aportada corresponde al resumen previo al fallo.

**Validación de Claude, agente de validación técnica (IA), 06/12/2026.** Se trabajó sobre `main` `1d303ee`.

- **Base local.** `kicf_development`, esquema `public`, tiene las seis migraciones aplicadas, la columna `orders.checkout_token` y el índice `orders_user_id_checkout_token_unique`. Se consultó en solo lectura.
- **Reproducción.** Se hizo por HTTP en un esquema PostgreSQL temporal de `kicf_development`, con `php artisan serve`, un usuario sintético y la compra del reporte. Sin la migración, el resumen mostró 5.100 COP y `POST /pedido` respondió 500 con `SQLSTATE[42703]`. No se creó pedido ni se descontó stock.
- **Corrección.** Tras `php artisan migrate`, el mismo carrito se confirmó con 302 a `/pedidos/1`: un PAP001 por 1.500 COP y tres PAP002 por 1.200 COP, total 5.100 COP. El stock bajó de 50 a 49 y de 60 a 57. No hubo errores nuevos en el registro. El esquema temporal se eliminó.
- **Regresión PostgreSQL.** El comando dirigido documentado volvió a pasar con 7 pruebas y 137 aserciones, y la suite completa con 25 pruebas y 792 aserciones.

No se requiere cambio de código: el fallo provenía de una base local sin migrar. JLCA confirmó el 06/12/2026 en `localhost:8000` el pedido #1 de 5.100 COP con el mismo carrito, sin error 500 y con `checkout_token` guardado; el stock bajó exactamente lo comprado ([E08](../../PR-19-MR-8/evidencias/E08-jlca-confirmacion-manual.txt)). [Evidencias del PR #19 y el MR !8](../../PR-19-MR-8/RESULTADOS_PRUEBAS.md).

## Registro de usuario sin tabla `users` en SQLite en memoria

**Diagnóstico, 29/11/2026.** La petición `POST /registro` devolvió `no such table: users` durante la regla `unique` del correo. La traza confirma que ese proceso usaba SQLite `:memory:`; la conexión PostgreSQL configurada localmente apunta a `kicf_development` y contiene la tabla `users`. Una base SQLite en memoria de otro proceso no conserva las migraciones, por lo que ejecutar `migrate` en una terminal separada no corrige esa instancia. El checkout inspeccionado tampoco contenía la ruta de autenticación, así que la traza procedía de otro proceso o checkout y no permitía atribuir el fallo a una migración ausente de PostgreSQL.

Para validar T04/P08, el PR #9 incorpora `tests/run-postgres-tests.php` y `phpunit.pgsql.xml`. El ejecutor toma la conexión de `.env`, exige PostgreSQL `kicf_development`, crea un esquema temporal aislado, ejecuta las pruebas de persistencia, autenticación y navegación, y elimina el esquema al finalizar. Las pruebas no migran ni modifican `public`. Para el servidor manual, detener y reiniciar el proceso desde el checkout de autenticación y comprobar antes de abrir el registro que la conexión efectiva es `pgsql/kicf_development`.

La suite PostgreSQL enfocada pasó con 16 pruebas y 653 aserciones; el procedimiento y sus límites están en el [plan de pruebas](../../PLAN_PRUEBAS.md#ejecutar-pruebas-de-t04p08-en-postgresql). No se publicaron credenciales. Responsable: JLCA.

## PHPUnit en un clon sin clave de aplicación

En el primer SHA del PR #2, la prueba HTTP de Inicio fallaba en una copia limpia sin `.env` ni `APP_KEY` heredada. El commit `1dc5883` añadió a `phpunit.xml` una clave pública exclusiva de pruebas compatible con AES-256. Al repetir en SQLite en memoria, pasaron 26 pruebas y 271 aserciones con salida 0. [Reproducción y corrección](https://github.com/JavierCruz0922/Ecomerce/pull/2).

## Compilación de vistas Blade en PowerShell

Las rutas temporales usadas en el procedimiento aislado impedían compilar vistas en Windows. El PR #3 corrigió la configuración del entorno. El PR #4 la revalidó mediante el procedimiento del plan y registró 38 pruebas y 525 aserciones. [PR #3](https://github.com/JavierCruz0922/Ecomerce/pull/3#issuecomment-7073060462) · [PR #4](https://github.com/JavierCruz0922/Ecomerce/pull/4#issuecomment-7073313506) · [Procedimiento de SQLite aislado](../../PLAN_PRUEBAS.md#ejecutar-phpunit-en-sqlite-aislado).

## Imágenes ausentes en el servidor de desarrollo

**Resuelta el 22/11/2026 en desarrollo local.** El puerto 8000 seguía sirviendo una previsualización temporal cuya raíz pública carecía de los originales versionados. PAP001 devolvía HTTP 404. En el checkout de `main` estaban los 20 archivos. Al usar esa raíz se detectaron además una SQLite sin productos y un manifiesto de paquetes obsoleto que impedía registrar Livewire.

Se verificó un respaldo de SQLite, se cargaron 20 productos y cuatro categorías con `KicfCatalogSeeder` y se inició el servidor desde `main`. Se regeneró el manifiesto con `php artisan package:discover`, se limpiaron las vistas con `php artisan view:clear` y se compiló el frontend. Las demás tablas coincidieron con el respaldo. Los precios y las existencias cargados coincidieron con la fuente.

Edge verificó 20 imágenes y cero marcadores a 1440, 768 y 390 px. Las 20 URL estáticas y las 20 actualizaciones Livewire devolvieron HTTP 200. Se verificaron además el detalle, los créditos y los filtros. La regresión pasó con 57 pruebas y 1.238 aserciones. La recuperación se hizo en el entorno local sobre `00af441`. [Seguimiento del PR #6](https://github.com/JavierCruz0922/Ecomerce/pull/6#issuecomment-7081342321) · [Avances por PR](../03-Desarrollo/Avances-PR-KICF.md).
