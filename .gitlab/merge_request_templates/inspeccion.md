## Tarea

Related to #

<!-- Completa el IID real de GitLab. La referencia por URL completa también es válida. Si el cierre depende de confirmar el mirror o quedan criterios pendientes, conserva Related to # y cierra el elemento solo después de verificar la entrega completa. Si está autorizado cerrar al fusionar y se cumplen todos los criterios aplicables, sustituye por Closes #N (por ejemplo, Closes #20). Para una conciliación o cambio sin tarea, elimina la línea y justifica. No infieras el IID a partir del número de PR GitHub ni del ID académico. -->

- Título de la tarea:
- Autor (usuario de GitLab):
- Enlace de la tarea principal en GitLab:
- IID y tipo del elemento GitLab (Issue/Task):
- Enlace del issue de GitHub, únicamente si ya existe y aplica:
- Enlace del PR de GitHub equivalente, si aplica:

## Alcance

- ID académico y prompt:
- Enlace del issue asociado en GitLab:
- Cambio y criterios de aceptación:
- Dependencias y límites:

## Qué cambia

<!-- Describe en pocas líneas qué se construyó o modificó, los archivos afectados y el requisito cubierto. No incluyas cambios ajenos a la tarea. -->

- Resumen:
- Archivos o componentes principales:
- Criterios de aceptación cubiertos:

## Estado de Git y revisión del diff

### Rama individual obligatoria

- Cada integrante trabaja en su propia rama por tarea y por plataforma. No se comparte una rama de desarrollo entre autores ni se trabaja directamente sobre la rama de integración.
- Convención de este repositorio: `gitlab/usuario/issue-N-descripcion` (ejemplo: `gitlab/ana/issue-20-validar-registro`). Usa el número de la tarea principal y tu usuario real.
- Crea la rama desde la base vigente de este repositorio. La rama de GitHub y la de GitLab se gestionan de forma independiente; no publiques una rama en el remoto equivocado.
- Abre un MR desde tu rama hacia la rama de integración acordada. El inspector revisa el diff; si debe desarrollar cambios propios, utiliza una rama individual y un MR separado.
- No hagas push directo a la rama de integración, no fusiones sin aprobación ni sobrescribas cambios de otros integrantes.

- Rama de origen:
- Rama de destino:
- Remoto y repositorio de destino:
- SHA de la rama de origen (HEAD):

- SHA de la rama equivalente en la otra plataforma (debe corresponder al mismo commit de trabajo):
- Enlace al PR/MR equivalente y estado:

- Rama y SHA base:
- Estado del árbol de trabajo y archivos revisados:
- Resultado de revisar el diff contra la base:

## Política de integración y mirroring

- GitLab es el repositorio canónico de integración y gestión de tareas, tiempos, defectos y riesgos. GitHub conserva la revisión de PR con evidencia propia.
- Los remotos del proyecto son `origin` (GitHub) y `gitlab` (GitLab). El Push Mirroring replica `main` desde GitLab hacia GitHub. Las ramas individuales de revisión se publican por separado con el mismo SHA de trabajo; no se incluyen en el mirror.
- No fusionar de manera independiente en los dos `main`. Después de las inspecciones y pruebas de ambas plataformas, integrar mediante el MR de GitLab con historial preservado; comprobar que el mirror actualizó GitHub y que el PR tiene el estado real de integración.
- Si la tarea solo existe en GitLab, enlazarla por URL en GitHub. No utilizar referencias automáticas a números no verificados ni duplicar tareas. Las referencias de cierre en mensajes de commits también deben revisarse.
- Cuando se exige verificar la sincronización para completar la entrega, mantener el elemento GitLab abierto hasta confirmar ambos SHA y todos los criterios. Una fusión no sustituye las inspecciones.

## Cómo se prueba

<!-- Indica los pasos reproducibles que permiten a los inspectores comprobar los criterios de aceptación: preparación, ejecución, datos sintéticos, resultado esperado y resultado observado. -->

1. Preparación del entorno:
2. Ejecución y pasos de comprobación:
3. Verificación de criterios de aceptación:

## Pruebas y evidencias

Consulta el plan `docs/PLAN_PRUEBAS.md` de la rama del PR y enlaza el archivo en el SHA probado. Crea o amplía pruebas automatizadas para cada cambio funcional y enlaza sus archivos o casos. Si el cambio es solo documental, registra los controles aplicables y justifica por qué no se agregaron pruebas automatizadas.

Completa una fila por prueba o control con el comando reproducible, el resultado esperado, el resultado obtenido y el enlace a la evidencia. Identifica los controles que no aplican o que siguen sin verificar.

- SHA probado:
- Entorno y conexión aislada, si aplica:
- Pruebas creadas o ampliadas:
- Comandos y datos sintéticos para reproducir la evidencia:

| Prueba o control | Comando o script | Resultado esperado | Resultado obtenido y código de salida | Evidencia |
| --- | --- | --- | --- | --- |
| Git y diff | `git status --short --branch`, `git diff --check`, `git diff --cached --check`, `git diff --check SHA_BASE...HEAD` y `git diff SHA_BASE...HEAD` | Diff sin errores de espacios y alcance revisado | | |
| Regresión y casos del cambio | | | | |
| Controles aplicables de la matriz | | | | |

## Revisión personal del autor

- [ ] Revisé el código con la lista de chequeo de revisión de código de la wiki.
- [ ] Registré el tiempo de la revisión en la tarea, con la fase Revisión de código.
- [ ] Registré como defecto cada error que encontré en la revisión.
- [ ] Verifiqué que mi rama es individual y pertenece a GitLab.
- [ ] Comprobé el diff completo frente a la base, sin cambios fuera del alcance.
- [ ] Verifiqué que las pruebas y evidencias corresponden al SHA que se somete a inspección.
- [ ] No incluí credenciales, secretos ni datos personales reales en código o evidencias.

- [ ] Ejecuté las pruebas automatizadas aplicables y registré resultados y evidencias; si el cambio es exclusivamente documental, justifiqué las pruebas no aplicables.
- [ ] Contrasté cada criterio de aceptación con evidencia y dejé explícitos los criterios pendientes.
- [ ] Enlacé la evidencia reproducible correspondiente al SHA revisado.

- Enlace a la lista de chequeo de la wiki:
- Tiempo registrado (minutos y enlace):
- Defectos registrados (ID y enlace; indicar ninguno si corresponde):

## Revisión cruzada

- Segundo integrante:
- Resultado y enlace de la revisión:


## Inspección

### Ejecución humana y validación funcional

La automatización y la revisión del agente no sustituyen estos controles. Cada inspector registra el SHA probado, pasos, entorno, resultado y evidencia. Para cambios exclusivamente documentales, se puede justificar que la ejecución funcional/pruebas no aplican; la inspección humana del diff, enlaces y criterios documentales sigue siendo obligatoria.

- [ ] Inspector 1 ejecutó el código desde el SHA propuesto y registró entorno, pasos y resultado; si no aplica por ser documental, dejó la justificación.
- [ ] Inspector 1 reprodujo las pruebas automatizadas aplicables y registró comando/resultado; si no aplica por ser documental, dejó la justificación.
- [ ] Inspector 1 validó cada criterio de aceptación funcional/documental y enlazó evidencia.
- [ ] Inspector 2 ejecutó el código desde el SHA propuesto y registró entorno, pasos y resultado; si no aplica por ser documental, dejó la justificación.
- [ ] Inspector 2 reprodujo las pruebas automatizadas aplicables y registró comando/resultado; si no aplica por ser documental, dejó la justificación.
- [ ] Inspector 2 validó cada criterio de aceptación funcional/documental y enlazó evidencia.

<!-- Solicita explícitamente la revisión en el campo Reviewers/Revisores de GitLab; escribir una mención en la descripción no sustituye la asignación. El inspector designado es @barbosajc205. Completa el segundo inspector con un integrante diferente del autor y del primero. Si el inspector designado es el autor o no está disponible, registra el motivo y acuerda un reemplazo independiente. No se considera completada la inspección por el solo hecho de llenar esta tabla. -->

| Campo | Registro |
| --- | --- |
| Inspector 1 | @barbosajc205 |
| Inspector 2 | |
| SHA inspeccionado | |
| Líneas agregadas (pestaña Changes (Cambios)) | |
| Líneas eliminadas / total revisado (si aplica) | |
| Tiempo de inspección de cada inspector | Inspector 1: ___ min; Inspector 2: ___ min |
| Defectos encontrados (números de los elementos) | |
| Resultado (aprobado o requiere corrección) | Inspector 1: ___; Inspector 2: ___; consolidado: ___ |

Cada inspector revisa por su cuenta la pestaña **Changes (Cambios)**, comenta en la línea donde encuentra un defecto, registra el defecto en GitLab como elemento con enlace al MR y registra su tiempo en la tarea con la fase **Inspección**. La tasa recomendada es de máximo 150 líneas por hora por inspector. Documenta las líneas efectivamente revisadas y el tiempo real; divide cambios grandes en bloques cuando sea necesario.

| Inspector | Fecha | Líneas revisadas | Tiempo (min) | Defectos (ID/enlaces) | Decisión | Enlace a revisión y registro de tiempo |
| --- | --- | ---: | ---: | --- | --- | --- |
| Inspector 1 | | | | | | |
| Inspector 2 | | | | | | |

## Corrección y reinspección

<!-- El autor corrige los defectos en su propia rama. No marques un defecto como resuelto sin evidencia de corrección. Los inspectores verifican la versión corregida y registran el resultado. Si no hubo defectos, indica No aplica. -->

| Defecto (ID/enlace) | Corrección y commit | Evidencia de nueva prueba | Inspector y resultado | Estado |
| --- | --- | --- | --- | --- |
| | | | | |

- SHA final inspeccionado y probado:
- Enlaces a aprobaciones de ambos inspectores:
- Riesgos asociados (ID/enlace o ninguno):

## Criterios para autorizar la integración canónica en GitLab

- [ ] La rama es individual, el destino es correcto y no hay conflictos pendientes.
- [ ] La tarea, el alcance y los criterios de aceptación están documentados.
- [ ] Las pruebas y los controles aplicables están aprobados, con evidencia del SHA final.
- [ ] La revisión personal y sus tiempos están registrados.
- [ ] Los dos inspectores independientes han completado la inspección y aprobado el SHA final.
- [ ] Los defectos que impiden la aceptación están corregidos y reinspeccionados; cualquier excepción no bloqueante tiene aceptación explícita y seguimiento documentado.
- [ ] Las conversaciones de revisión pendientes están resueltas y los controles de CI requeridos, si existen, han finalizado correctamente.
- [ ] El PR de GitHub equivalente está vinculado y se verificó su estado si el trabajo se entrega en ambas plataformas.

## Verificación posterior a la integración

- MR GitLab fusionado (URL, fecha y SHA real):
- PR GitHub (URL, estado real, SHA revisado):
- SHA `main` GitLab:
- SHA `main` GitHub:
- Estado del Push Mirroring y fecha de última actualización exitosa:
- Tarea GitLab (URL, estado previo/final y nota de trazabilidad):
- Controles pendientes o motivo de no cierre:

<!-- No completar con datos supuestos. Si el PR de GitHub queda abierto tras la integración por mirror, comprobar que el commit está en origin/main y cerrar con nota de integración solo cuando corresponda; no fusionarlo de nuevo ni declararlo merged si la plataforma no lo reconoce. -->

<!-- Una modificación posterior a la aprobación exige revisar el nuevo diff, actualizar las pruebas y renovar las aprobaciones que correspondan antes de fusionar. El autor no puede aprobar su propia inspección. La integración canónica la realiza una persona autorizada en GitLab, conforme a las reglas del repositorio. GitHub recibe el cambio por mirror; no ejecutar una segunda fusión. -->