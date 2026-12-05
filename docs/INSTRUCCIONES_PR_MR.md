# Instrucciones de trabajo, Pull Requests y Merge Requests

## 1. Objetivo y alcance

Complementar la plantilla existente de revisión con ramas individuales, trazabilidad de tareas, revisión personal, dos inspectores independientes, registro de defectos, reinspección y seguimiento de riesgos. Se mantienen el ID académico, el prompt, el vínculo a GitLab, el plan `docs/PLAN_PRUEBAS.md`, la evidencia del SHA probado y la revisión cruzada.

## 2. Política de repositorios Ecomerce

| Configuración | Valor |
| --- | --- |
| GitHub | `origin` → `https://github.com/JavierCruz0922/Ecomerce.git` |
| GitLab | `gitlab` → `https://gitlab.com/javiercruz0922/ecomerce.git` |
| Integración canónica y gestión académica | GitLab |
| Rama predeterminada | `main`, verificar configuración real |
| Push Mirroring | GitLab → GitHub; `Keep divergent refs` activado, limitar a `main` (filtro si disponible o solo ramas protegidas comprobando su alcance) |
| Ramas de trabajo | Exclusivas de cada integrante, tarea y plataforma; fuera del mirror |
| Tareas, defectos, riesgos y tiempos | Registro oficial en GitLab; GitHub enlaza la URL real |

El primer traspaso desde GitHub hacia GitLab es una conciliación de historiales, no un mirror bidireccional. Ante divergencias, respaldar ambos SHA y conciliar por MR que preserve la ancestría. No usar push forzado ni desactivar la protección de referencias divergentes. En adelante se abre PR y MR para revisar el mismo commit, pero se integra únicamente en GitLab. El mirror actualiza GitHub. No fusionar los dos `main` de forma independiente. Si una exigencia académica requiere dos fusiones nativas, acordar una estrategia diferente antes de actuar.

## 3. Archivos de configuración

| Plataforma | Ruta en la raíz del repositorio | Finalidad |
| --- | --- | --- |
| GitHub | `.github/pull_request_template.md` | Plantilla general de PR con inspección |
| GitHub | `.github/ISSUE_TEMPLATE/riesgo.md` | Plantilla de issue de riesgo |
| GitLab | `.gitlab/merge_request_templates/inspeccion.md` | Plantilla de MR con inspección |
| GitLab | `.gitlab/issue_templates/riesgo.md` | Plantilla de issue de riesgo |

En GitHub, sustituir la plantilla existente en su ubicación efectiva por la nueva versión (evitar plantillas generales duplicadas). En GitLab, seleccionar `inspeccion` al crear el MR; si el proyecto debe usarla por defecto, configurar dicha plantilla según las opciones disponibles o gestionar una plantilla `default.md` con el mismo contenido, si se autoriza. Las plantillas deben quedar integradas en la rama predeterminada para que se utilicen al abrir nuevos elementos. No modificar otros archivos de configuración existentes sin revisarlos.

## 4. Ramas individuales por plataforma e integrante

Cada autor tendrá una rama exclusiva por tarea en cada plataforma en que deba entregar. Las ramas no se comparten entre integrantes; los inspectores pueden revisar y probar la rama de otro autor sin añadir commits a ella. Si un inspector desarrolla una corrección propia, deberá utilizar su propia rama y abrir un PR/MR independiente, salvo procedimiento acordado y documentado.

| Plataforma | Patrón de rama | Ejemplo |
| --- | --- | --- |
| GitHub | `github/usuario/issue-N-descripcion` | `github/ana/issue-20-validar-registro` |
| GitLab | `gitlab/usuario/issue-N-descripcion` | `gitlab/ana/issue-20-validar-registro` |

`main` es la base prevista; verificar la rama predeterminada real. Conservar ramas anteriores con sus nombres originales; aplicar esta convención a trabajo nuevo. Las ramas de instalación de estas plantillas también serán independientes, por ejemplo `github/usuario/docs-plantillas-inspeccion` y `gitlab/usuario/docs-plantillas-inspeccion`.

### Ejemplo con el mismo clon y dos remotos (PowerShell)

Antes de crear ramas, comprobar que ambas `main` están sincronizadas y que no existen cambios locales sin guardar. Sustituir los nombres de ejemplo por los usuarios reales y el IID confirmado de la tarea.

```powershell
git remote -v
git status --short --branch
git fetch origin
git fetch gitlab
git rev-parse origin/main
git rev-parse gitlab/main
# Solo si ambos SHA son iguales y el arbol esta limpio:
git switch -c gitlab/ana/issue-20-validar-registro gitlab/main
# Realizar cambios, probar y agregar solo archivos de la tarea.
git add ruta/del/archivo
git diff --cached --check
git commit -m "feat: implementar requisito de registro"
# Crear la rama GitHub desde el MISMO commit, no desarrollar dos versiones.
git branch github/ana/issue-20-validar-registro HEAD
git push -u gitlab gitlab/ana/issue-20-validar-registro
git push -u origin github/ana/issue-20-validar-registro
```

Abrir el PR hacia `main` de GitHub y solicitar revisión a `@Juanito205` y segundo inspector. Abrir el MR hacia `main` de GitLab, seleccionar `inspeccion` y solicitar a `@barbosajc205` y segundo inspector. Vincular ambas solicitudes y la tarea. Si los inspectores detectan defectos, corregir en la rama propia, publicar el mismo SHA corregido en ambas ramas con actualizaciones no forzadas y renovar las inspecciones. Nunca compartir ramas entre autores ni modificar una rama ajena.

## 5. Tareas y trazabilidad

- Usar el issue principal de GitLab como referencia académica, según la plantilla original. En ambos PR/MR se registra su URL completa, el ID académico y el prompt.
- GitLab: usar `Related to #N` si el cierre depende de la sincronización final, si el MR es parcial o si hay pendientes. Usar `Closes #N` únicamente cuando el IID sea real, el MR completa la tarea y se autoriza el cierre automático al integrar. Verificar también patrones de cierre en mensajes de commits importados.
- GitHub: enlazar el issue o work item de GitLab por URL completa; no utilizar su IID en `Closes #N`. No duplicar tareas. Solo usar referencias locales de cierre para un issue GitHub existente, verificado y autorizado.
- El cierre automático depende de la rama predeterminada y de la configuración correspondiente. Si el destino es una rama intermedia, verificar el cierre al integrar finalmente.
- Vincular PR y MR, verificar su SHA y completar ambas inspecciones antes de integrar únicamente el MR GitLab, sin squash/rebase que pierda el commit revisado. Confirmar ambos SHA después del mirror y el estado real del PR. Si el PR no se reconoce como fusionado, cerrar con nota de integración comprobada, sin una segunda fusión. Agregar una nota de evidencia a la tarea GitLab; cerrar solo cuando estén satisfechos todos sus criterios, incluidas las inspecciones y sincronización exigidas. No inferir IID por número de PR o ID académico.

## 6. Inspección y revisión cruzada

| Plataforma | Inspector designado | Segundo inspector |
| --- | --- | --- |
| GitHub | [@Juanito205](https://github.com/Juanito205) | Integrante distinto del autor y del primer inspector; pendiente de designación |
| GitLab | [@barbosajc205](https://gitlab.com/barbosajc205) | Integrante distinto del autor y del primer inspector; pendiente de designación |

1. El autor completa su revisión personal con la lista de la wiki, registra el tiempo en la tarea en la fase Revisión de código y registra cada defecto identificado.
2. Solicita formalmente los dos revisores en la interfaz de GitHub o GitLab. La mención escrita en Markdown no asigna revisores automáticamente. Si el designado es el autor o no está disponible, acordar un sustituto independiente y documentarlo.
3. Cada inspector examina el diff de forma individual, comenta cada defecto en su línea, crea o enlaza su elemento de defecto en GitLab y registra el tiempo real en la tarea en la fase Inspección. Las revisiones y comentarios de código permanecen en la plataforma donde ocurrieron.
4. Registrar las líneas revisadas, el tiempo y la decisión de cada inspector. La tasa recomendada es de máximo 150 líneas por hora por inspector (por ejemplo, 150 líneas requieren al menos 60 minutos a esa tasa). Usar tiempos reales, no inventar registros.
5. Si existen defectos, el autor los corrige en su rama, enlaza los commits y las evidencias. Los inspectores reinspeccionan las correcciones y actualizan su decisión. Las aprobaciones deben corresponder a la versión final.
6. El integrante de revisión cruzada puede ser uno de los inspectores, si realiza ambas actividades y queda evidencia, pero no sustituye el requisito de dos inspectores independientes.
7. Fusionar solo el MR GitLab cuando se cumplan los controles de aceptación de ambas plataformas. El responsable autorizado verifica el SHA, el estado de CI, las aprobaciones y los defectos pendientes.

## 7. Pruebas y evidencia

Registrar el SHA base y el SHA final de la rama, consultar `docs/PLAN_PRUEBAS.md` en el SHA probado y completar la matriz de pruebas con comandos reproducibles, resultados esperados y obtenidos, códigos de salida y enlaces a evidencia. Para cambios documentales justificar los controles y la ausencia de pruebas automatizadas adicionales. No marcar una prueba como exitosa sin ejecutarla.

Ejemplo de comprobación local, reemplazando `SHA_BASE` por el SHA real registrado:

```bash
git status --short --branch
git rev-parse HEAD
git diff --check
git diff --cached --check
git diff --check SHA_BASE...HEAD
git diff --stat SHA_BASE...HEAD
git diff SHA_BASE...HEAD
```

El diff frente a la base debe cubrir los cambios comprometidos en la rama; los controles de árbol de trabajo e índice son adicionales. Si hay cambios posteriores, registrar el nuevo SHA y repetir los controles afectados. Mantener un entorno aislado cuando aplique y usar datos sintéticos.

## 8. Gestión de riesgos

Mantener GitLab como registro oficial. Crear, con autorización, la etiqueta `riesgo` en cada repositorio donde se use la plantilla; crear o acordar las etiquetas de impacto y probabilidad. La plantilla de GitLab contiene `/label ~riesgo`, sujeto a permisos y a que exista la etiqueta. La de GitHub usa `labels: riesgo` en el encabezado YAML. Verificar que la etiqueta se aplicó y, de ser necesario, asignarla manualmente.

Identificar descripción, consecuencia, impacto, probabilidad, responsable y fecha. Registrar medidas preventivas y acciones de mitigación. Cada semana, el responsable comenta el estado, los cambios de impacto/probabilidad y las acciones; actualizar etiquetas y documentar el cierre. Si el riesgo se materializa, documentar el incidente y ejecutar el plan de mitigación. Si existe en ambas plataformas, enlazar ambos registros y mantener un único seguimiento principal.

## 9. Configuración administrativa recomendada

La plantilla documenta requisitos; no impide técnicamente una fusión ni crea ramas o revisores de forma automática. Cuando el plan y los permisos lo permitan, configurar protección de la rama de integración, impedir pushes directos, exigir PR/MR, dos aprobaciones independientes, resolución de conversaciones y CI satisfactoria cuando aplique. Configurar renovación de aprobaciones cuando cambie el código, restricciones para evitar autoaprobación y excepciones administrativas controladas. Verificar que los usuarios designados sean miembros con permisos de revisión, y que la segunda persona esté designada antes de comenzar la inspección.

Para la instalación, crear un commit documental con las cinco rutas del paquete (las dos carpetas nativas y este documento), publicar ese mismo commit en ramas de documentación separadas por plataforma, revisar y abrir PR/MR vinculados. Aprobar ambas solicitudes y fusionar solo el MR GitLab; verificar el mirror y la disponibilidad de las plantillas en ambas ramas predeterminadas. No modificar `docs/PLAN_PRUEBAS.md` ni otros archivos sin revisión. No dar por aplicadas las reglas administrativas hasta verificarlas. Si GitHub bloquea al mirror por reglas de protección, solicitar una solución autorizada y limitada, no desactivar controles globalmente.

## 10. Fuentes técnicas

- GitHub: [Crear una plantilla de pull request](https://docs.github.com/en/communities/using-templates-to-encourage-useful-issues-and-pull-requests/creating-a-pull-request-template-for-your-repository), [Vincular PR e issues](https://docs.github.com/en/issues/tracking-your-work-with-issues/using-issues/linking-a-pull-request-to-an-issue), [Configurar plantillas de issues](https://docs.github.com/en/communities/using-templates-to-encourage-useful-issues-and-pull-requests/configuring-issue-templates-for-your-repository).
- GitLab: [Plantillas de descripción](https://docs.gitlab.com/user/project/description_templates/), [Gestión de issues](https://docs.gitlab.com/user/project/issues/managing_issues/), [Merge requests](https://docs.gitlab.com/user/project/merge_requests/).

## 11. Estado de preparación

Repositorios identificados por el usuario; integración y configuración todavía no verificadas. La convención de ramas y el flujo de integración canónica son la estrategia acordada para evitar divergencias. Falta verificar los historiales reales, los permisos, el segundo inspector de cada plataforma y las reglas administrativas. La instrucción maestra del paquete explica la conciliación y la actualización de la tarea del PR #9; no reemplaza este procedimiento permanente ni el plan de pruebas existente.

## 12. Ejecución humana y validación de aceptación

Antes de aprobar, los dos inspectores independientes ejecutan el código cuando aplique, reproducen las pruebas automatizadas aplicables y validan cada criterio de aceptación en el SHA propuesto. Cada uno registra pasos, entorno, comando, resultado, evidencia, tiempo real y defectos; las correcciones requieren reinspección. La aprobación no se basa solo en el merge ni en los resultados del agente/CI. Para cambios exclusivamente documentales, se puede justificar que la ejecución funcional y las pruebas no aplican, pero se mantiene la inspección humana del diff, enlaces, criterios y evidencia documental.