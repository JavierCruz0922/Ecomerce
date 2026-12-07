# Estado de implementación del catálogo KICF

## Estado vigente · 06/12/2026

**Responsabilidad vigente.** Javier Leonardo Cruz Aguilar (JLCA, `@javiercruz0922`) tiene asignadas T01–T15. La revisión independiente corresponde a `@barbosajc205` en GitLab y `@Juanito205` en GitHub. El [tablero de GitLab](https://gitlab.com/javiercruz0922/ecomerce/-/issues) es la fuente para asignaciones y estados. El [CSV](Seguimiento_Tareas_TSP_ampliado.csv) refleja ese registro. Las horas ejecutadas y las aprobaciones conservan su trazabilidad histórica.

La verificación integral de `d64654d` acredita 93 pruebas en SQLite, 25 en PostgreSQL, 52 controles HTTP y cinco escenarios de concurrencia. Pasaron los pipelines de GitLab y GitHub. El responsable confirmó la revisión y aprobación humana de las fusiones. [Informe y evidencias](VERIFICACION-INTEGRAL-20261206/INFORME_VERIFICACION_INTEGRAL.md).

| Tarea | Estado vigente | Resultado u observación |
| --- | --- | --- |
| [T04](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/4) | Cerrada | Autenticación, compra anónima bloqueada y administración verificadas. El PR #15 se cerró tras confirmar la integración canónica por el MR !4. Se conserva H-01 sobre la trazabilidad formal del SHA final. |
| [T07](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7) | Cerrada | Carrito, totales en COP, stock, revalidación, reversión, acceso a pedidos e idempotencia comprobados. |
| [T13](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/13) | Cerrada | Seis migraciones reversibles, seeder idempotente y cinco escenarios concurrentes aprobados en PostgreSQL. |
| [T14](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14) | Cerrada | CI y espejo comprobados. GitLab protege `main` y la API de GitHub informa que su rama espejo carece de protección. |
| [T09](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/9) | Abierta | Quedan la comprobación manual del foco, la vista móvil en Brave y Edge y la interacción con filtros en navegador. |

[Seguimiento académico](Seguimiento_Tareas_TSP_ampliado.csv) · [Cronograma e hitos](https://gitlab.com/javiercruz0922/ecomerce/-/wikis/04-Planificacion-TSP/Cronograma).

## Cortes históricos

**Corte 22/11/2026, Bogotá.** La revisión se realizó sobre la línea base de código `00af441afb89df5b4322c4db66e5c15cc1e97722`. La revalidación de las 13:05–13:45 usó la rama `chore/kicf-postgresql-baseline-validation` en `bcc3c9c`, con el mismo código de aplicación.

El [CSV académico](Seguimiento_Tareas_TSP_ampliado.csv) conserva 14 tareas y 74 horas estimadas. T13 es la tarea académica de PostgreSQL; corresponde a P15 y al ID técnico T15. El estado de las tareas distingue implementación, evidencia técnica y aceptación humana.

| Tarea | Estado anterior en el CSV | Estado verificado | Evidencia | Pendiente |
| --- | --- | --- | --- | --- |
| T01/P00–P01 · Línea base | Pendiente | PHP, Composer, conexión de Laravel y regresión comprobados para este corte. | [Validación PostgreSQL y QA](VALIDACION_POSTGRESQL_18_KICF.md) | Acreditar revisión humana y el cierre de T01. |
| T02/P06 · Esquema | Lista para revisión | Esquema integrado y cuatro migraciones aplicadas en PostgreSQL. | [PR #1](https://github.com/JavierCruz0922/Ecomerce/pull/1) · [Esquema](BASE_DATOS_POSTGRESQL.md) | Acreditar revisión cruzada. |
| T03/P07 · Datos del catálogo | Lista para revisión | Seeder integrado. Las 20 filas en PostgreSQL coinciden con el manifiesto. | [PR #3](https://github.com/JavierCruz0922/Ecomerce/pull/3) · [BD-04 a BD-07](VALIDACION_POSTGRESQL_18_KICF.md) | Acreditar revisión cruzada. |
| T04/P08 y P13 · Autenticación y administración | Pendiente | Los flujos siguen pendientes. La prueba parametrizada de usuario acredita persistencia y credenciales del modelo. | [PR #2](https://github.com/JavierCruz0922/Ecomerce/pull/2) | Acreditar dependencias de T02 y T12 antes de P08, y T05 para el cierre de P13. |
| T05/P09 · Catálogo e imágenes | Lista para revisión | Vistas, detalle, originales y créditos integrados. Validación nueva sobre PostgreSQL en la matriz. | [PR #5](https://github.com/JavierCruz0922/Ecomerce/pull/5) · [PR #6](https://github.com/JavierCruz0922/Ecomerce/pull/6) · [QA](VALIDACION_POSTGRESQL_18_KICF.md#qa-en-esta-ejecución) | Acreditar revisión cruzada. La incidencia de imágenes documentada se cerró en desarrollo local. |
| T06/P10 · Búsqueda | Pendiente. Pasó a «Lista para revisión» en este corte, con el PR #7 integrado y su evidencia. | Coincidencias y filtros integrados. Controles funcionales del corte en la matriz. | [PR #7](https://github.com/JavierCruz0922/Ecomerce/pull/7) · [QA](VALIDACION_POSTGRESQL_18_KICF.md#qa-en-esta-ejecución) | Acreditar revisión cruzada. |
| T07/P11 y P12 · Carrito y pedidos | Pendiente | El esquema soporta pedidos. El flujo de carrito y confirmación sigue pendiente. | [Esquema y relaciones](BASE_DATOS_POSTGRESQL.md#esquema-y-datos) | Implementar selección, cantidades, total, revalidación de stock y confirmación. |
| T08/P11 · Interfaz del carrito | Pendiente | La interfaz y los mensajes de stock del carrito siguen pendientes. | [Matriz de aceptación](PLAN_PRUEBAS.md#3-matriz-de-casos-de-aceptación) | Completar T07 y ejecutar las pruebas de interfaz. |
| T09/P14 y P19 · QA | Lista para revisión | PR #2 integra la preparación. La regresión aislada y los controles de navegador sobre PostgreSQL de solo lectura se repitieron en la revalidación: 57/1.238 y 47 controles aprobados. | [PR #2](https://github.com/JavierCruz0922/Ecomerce/pull/2) · [QA](VALIDACION_POSTGRESQL_18_KICF.md#qa-en-esta-ejecución) | Ejecutar la matriz integral R01–R09 y acreditar la revisión. |
| T10/P17 · Sustentación y entrega | Pendiente | El cierre académico sigue pendiente. | [Requisitos y cronograma](condiciones_y_reglas_del_proyecto.md#4-fechas-clave-del-cronograma-4-semanas) | Completar QA, recuperación de evidencia administrativa y entregables. |
| T11/P02 · Propuesta de catálogo | Completado | La fuente de 20 SKU se conserva y el cierre histórico está registrado en el tablero. | [Inventario de atribución](catalogo/FUENTES_IMAGENES.md) · [Seguimiento](Seguimiento_Tareas_TSP_ampliado.csv) | Confirmar el estado vigente del issue si se necesita evidencia administrativa actual. |
| T12/P03 · Livewire | Lista para revisión | Livewire integrado con demo restringida a `local` y `testing`. | [PR #4](https://github.com/JavierCruz0922/Ecomerce/pull/4) | Acreditar revisión y confirmar asignación y semana. |
| T13/P15 · PostgreSQL y concurrencia (T15 técnica) | Pendiente. Pasó a «En curso» en este corte. | **Abierta y en curso.** PostgreSQL 18.6 operativo y revalidado en solo lectura: 13 tablas, catálogo íntegro, respaldo legible, restauración independiente acreditada por el usuario y DDL sin diferencias. | [Validación técnica](VALIDACION_POSTGRESQL_18_KICF.md) · [Issue académico #13](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/13) | Pedidos transaccionales, concurrencia, bloqueos, sobreventa, stock simultáneo y rollback en PostgreSQL de pruebas. |
| T14/P04 y P16 · CI y espejo | Pendiente | Ambos `main` apuntan a `00af441` antes del PR de este corte. GitHub es origen de `main` y GitLab su espejo. | [GitHub](https://github.com/JavierCruz0922/Ecomerce/tree/main) · [GitLab](https://gitlab.com/javiercruz0922/ecomerce/-/tree/main) | CI y revisión cruzada. Sincronizar código solo tras una integración aprobada. A las 13:05 seguían iguales: `main` = `00af441` en ambos remotos; la rama de validación solo existe en GitHub, como corresponde mientras el PR #8 esté en revisión. La API de issues de GitLab rechaza la credencial disponible (HTTP 403). |

## Estado por tipo de evidencia

Estas categorías no son intercambiables:

- **IMPLEMENTADO:** el código existe y hay evidencia técnica.
- **VALIDADO:** la implementación se comprobó con resultado satisfactorio.
- **APROBADO:** consta una aceptación o revisión humana formal.
- **EN PROGRESO:** la implementación es parcial.
- **PENDIENTE:** no hay implementación o la evidencia no basta.
- **BLOQUEADO:** hay un impedimento verificable.

| Estado | Tareas y actividades | Evidencia |
| --- | --- | --- |
| VALIDADO | Implementación, persistencia inicial, respaldo y recuperación de PostgreSQL 18.6: `kicf_development` con 4 migraciones, 13 tablas, 20 productos, 4 categorías y 702 unidades; respaldo CUSTOM; restauración independiente; script SQL. La restauración consta como evidencia del usuario y el resto se reprodujo en solo lectura. | [BD-01 a BD-10](VALIDACION_POSTGRESQL_18_KICF.md#línea-base-y-recuperación) |
| VALIDADO, sin APROBADO | T02/P06, T03/P07, T05/P09, T06/P10 y T12/P03: integradas en `main` y comprobadas sobre PostgreSQL y SQLite. Ninguna tiene revisión formal registrada en GitHub. | [QA-01 a QA-08](VALIDACION_POSTGRESQL_18_KICF.md#qa-en-esta-ejecución) · PR #1 y #3 a #7 |
| EN PROGRESO | T13/P15 (T15 técnica): la línea base está validada, pero faltan pedidos transaccionales, concurrencia, bloqueo de filas, sobreventa y rollback. T09/P14: la preparación y la regresión existen, pero falta la matriz R01–R09. T01/P00–P01: la línea base está comprobada, pero falta la revisión humana y su cierre. | [Alcance pendiente](VALIDACION_POSTGRESQL_18_KICF.md#alcance-pendiente) |
| PENDIENTE | T04/P08 y P13, T07, T08, T10 y T14 (CI). | [CSV académico](Seguimiento_Tareas_TSP_ampliado.csv) |
| APROBADO | Ninguna tarea tiene una aprobación formal verificable. T11/P02 figura como «Completado» en el tablero por un cierre histórico, pero eso no acredita una aceptación formal, y su estado vigente en GitLab no se pudo confirmar. | [Seguimiento](Seguimiento_Tareas_TSP_ampliado.csv) |

### Bloqueos verificables

- **Issues de GitLab.** La credencial guardada para Git solo permite operaciones de repositorio: la API responde HTTP 403 a `/api/v4/user`. No se pueden leer ni comentar los issues #1 a #14, así que el avance de este corte está pendiente de publicar allí.
- **Revisión cruzada humana.** Los PR #1 a #8 no tienen ninguna revisión formal en GitHub. El plan exige acreditar T02 y T12 antes de iniciar T04/P08.
- **Responsables y semana** de T12, T13 y T14 siguen «Por acordar» en el CSV.

### Próxima actividad

Según las dependencias del CSV, la cadena que permite cerrar T13 es T04 → T07 → T08 → T09 → T13. T13 depende de T09, y las pruebas de concurrencia necesitan el flujo de pedidos de T07.

- **Siguiente actividad técnica:** **T04/P08**, registro e inicio y cierre de sesión. Sus dependencias T02, T12 y T05 están integradas y validadas.
- **Antes de empezar:** registrar la revisión cruzada humana de T02 y T12, como exige el plan. Sin esa acreditación, el siguiente trabajo es la revisión del PR #8 y de los PR #1 a #7.
- **Más adelante:** P13 (administración) también requiere T05. T07 y T08 van después de T04. El cierre de T13 espera al flujo de pedidos.

Las notas históricas `BITACORA_CUMPLIMIENTO_TSP.md`, `TAREAS_AGENTES.md` y `PROMPTS_AGENTES.md` se conservan sin cambios en el stash protegido `0c2df82`. Esta nota es el resumen de estado vigente en la bóveda.


## Verificación del 05/12/2026 · 18:15 Bogotá

- **T04/P08.** El [PR #9](https://github.com/JavierCruz0922/Ecomerce/pull/9) está fusionado desde las 13:36:15 (UTC−05:00). El merge `f05bab4081fccb839b54ad9b8be067b27478ecdf` es ancestro de ambos `main`. Validación humana asumida por instrucción del responsable, con fusión verificada. La aceptación de P13 y la prueba integral de compra anónima se siguen por separado en [T04](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/4).
- **T04/P13.** Implementación local sobre `88d796f49dc4798621e3b37f97ed3c02ed274d1e`, en la rama personal `gitlab/javiercruz0922/issue-4-administracion`. El *gate* `manage-products` protege el listado, el alta y el retiro. `users.is_admin` se agrega con valor predeterminado falso. El retiro usa `deleted_at` y conserva la relación de pedidos y sus datos históricos. Los productos nuevos usan el marcador de imagen existente hasta disponer de un recurso con licencia. Las rutas `admin.products.index`, `admin.products.store` y `admin.products.destroy` están bajo `auth` y `can:manage-products`.
- **Pruebas del worktree T04.** `php artisan test --compact`: 74 pruebas, 1.939 aserciones, salida 0, SQLite en memoria. `php tests/run-postgres-tests.php`: 23 pruebas, 766 aserciones, salida 0, esquema temporal eliminado. Los casos cubrieron registro, sesión, permisos, validación, precio exacto, navegación, reversión y reaplicación de la migración de rol en el entorno de pruebas e historial. Pint, Vite y revisión de espacios pasaron. El enlace y estado activo se comprobaron sobre el HTML. Foco real y presentación móvil siguen por reproducir en navegador aislado. El código probado es el árbol de trabajo local y el SHA funcional queda pendiente del commit.
- **T07/P11–P12.** La rama existente `feat/T07-carrito-pedidos` se revisó por separado. SQLite dio 84 pruebas/2.081 aserciones. PostgreSQL en esquema temporal, seleccionando explícitamente `tests/Feature` y filtrando `CartControllerTest|OrderControllerTest`, dio 15 pruebas/239 aserciones. Se comprobó el rechazo de compra anónima en ese borrador. Persiste un hallazgo técnico de idempotencia: la transacción bloquea productos, pero no coordina confirmaciones simultáneas del mismo carrito. El borrador queda local y T04/T07 siguen abiertas.
- **T14/P16 · espejo.** GitHub `main` = `13fd881002a1509ada70e686c6066a52ed2a5dca`; GitLab `main` = `88d796f49dc4798621e3b37f97ed3c02ed274d1e`. Mismo árbol `960aca5287c1d6f00de1f2209402d3d72c2e47cd`, un commit exclusivo por lado. El espejo está habilitado y en estado fallido. [MR !3](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/3) está abierto y sin conflicto de archivos. Su HEAD `04106b0741fc81f7851b3e393e2c09db90597c30` desciende de ambos `main`; la conciliación se encuentra preparada ahí. @barbosajc205 figura como revisor, sin aprobadores individuales en la API. [PR #14](https://github.com/JavierCruz0922/Ecomerce/pull/14) sigue abierto, con aprobación formal de @Juanito205 sobre `13ab6f08067a2a8c74c6d65d24352d2f26990a11`. El MR !3 es independiente de la rama funcional.
- **Otras tareas.** T01, T02, T03, T05, T06 y T12 figuran cerradas en GitLab. T08 sigue bajo la responsabilidad asignada a JCBM y depende de T07. T09 tiene pendiente la matriz integral. T13/P15 (ID técnico T15) requiere pruebas concurrentes de pedidos en PostgreSQL. En T14 aún faltan CI y la comprobación final del espejo. T15/P20 permanece abierta: los PR #11 y #12 fusionaron documentación de cuenta y el código de edición de perfil y contraseña sigue pendiente.

### Reanudar la sincronización

Una vez completada la inspección del [MR !3](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/3), el responsable autorizado puede fusionarlo en GitLab con la opción de *squash* desactivada para conservar ambos historiales. Luego, comprobar que el espejo terminó y que los SHA devueltos por `git ls-remote gitlab refs/heads/main` y `git ls-remote origin refs/heads/main` coinciden. El PR #14 se comprueba después del espejo. La conciliación de historiales y la revisión de P13 se gestionan en solicitudes distintas.


### Publicación de T04/P13 para inspección

- [PR #15 de GitHub](https://github.com/JavierCruz0922/Ecomerce/pull/15) desde `github/javiercruz0922/issue-4-administracion` y [MR !4 de GitLab](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/4) desde `gitlab/javiercruz0922/issue-4-administracion`. Ambas ramas se basan en su propio `main` y entregan el mismo árbol funcional.
- SHA probado `519b5ad6403830f82b4b2edceaa238c69c249590` en GitLab, equivalente a `505d25d426bafdee780d84665b40c2d8da6bc40a` en GitHub. Ver [resultados](PR-15-MR-4/RESULTADOS_PRUEBAS.md) y [guía de réplica](PR-15-MR-4/CONFIRMACION_PRUEBAS.md) en las ramas publicadas.
- Responsables de inspección solicitados: @Juanito205 (GitHub) y @barbosajc205 (GitLab). Pendiente designar el segundo inspector independiente, obtener la réplica humana y completar la prueba integral de compra anónima con T07.

### Conciliación de T04/P13 · 06/12/2026

- GitLab y GitHub apuntan a `c438520f751d36e5640e84a3763783ff1cf3a05d` en `main`. T14 (MR !6, `29eadcd`) entró antes de T07 (MR !5, `c438520`). Los PR #17 y #16 figuran fusionados en GitHub. T04/P13 todavía está fuera de `main`.
- La resolución de `routes/web.php` conserva Administración, Carrito y Pedidos con sus permisos. La [revalidación](PR-15-MR-4/RESULTADOS_PRUEBAS.md#revalidación-de-la-conciliación) corresponde al árbol conciliado de ambas solicitudes. T04/P13 sigue pendiente de reinspección e integración.

### Validación posterior a la integración · 06/12/2026

GitLab integró T04/P13 en `9a1537cb08bdb14c68790bf7ac03af0222005247` el 06/12/2026 a las 19:04:58 en Bogotá. Ambos `main` apuntaban a ese SHA al validar. El merge conserva el historial de la rama canónica `5bd18c1`. Su árbol es idéntico al del PR #15 en `c24403a`. GitHub registra el PR #15 como abierto aunque su contenido ya está en `main` por el espejo. [MR !4](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/4) · [PR #15](https://github.com/JavierCruz0922/Ecomerce/pull/15).

| Tarea | Integración verificada | Seguimiento |
| --- | --- | --- |
| T04/P08–P13 | P08 por PR #9 y P13 por MR !4, merge `9a1537c`. | El historial formal de GitHub registra una revisión documental sobre `b590370`. GitLab registra aprobación de @barbosajc205, sin SHA asociado en el endpoint de aprobaciones. La réplica visual de foco y vista móvil sigue por documentar. |
| T07/P11–P12 | MR !5 y PR #16, merge `c438520`. | Carrito y confirmación idempotente integrados. El cierre de la matriz QA y la validación de concurrencia del proyecto se siguen en T09 y T13. |
| T14/P04–P16 | MR !6 y PR #17, merge `29eadcd`. | CI y espejo GitLab hacia GitHub comprobados en `9a1537c`. El cierre de P16 conserva la dependencia T09. |

El hito 2 acredita la integración técnica de autenticación, administración y catálogo. El hito 3 acredita la integración del carrito y la validación de stock. El acta de aceptación, la matriz R01–R09 y los entregables finales se siguen en sus tareas. Las fechas previstas se conservan. [Cronograma](https://gitlab.com/javiercruz0922/ecomerce/-/wikis/04-Planificacion-TSP/Cronograma) · [Resultados posintegración](PR-15-MR-4/RESULTADOS_PRUEBAS.md#validación-posterior-a-la-integración).
