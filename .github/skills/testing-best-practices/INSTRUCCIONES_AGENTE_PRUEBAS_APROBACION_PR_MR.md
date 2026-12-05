# Instrucción permanente — evidencias, reproducción y aprobación de PR/MR

**Proyecto:** Ecomerce — Catálogo Virtual de Papelería KICF (B05_8, TSPi)  
**Destinatario:** agente de pruebas actual y agente responsable de las instrucciones internas del proyecto.  
**Aplicación:** nuevas entregas y nuevas ejecuciones de prueba sobre solicitudes activas.  
**Objetivo:** que un compañero sin experiencia en Git ni desarrollo pueda reproducir las pruebas, aportar su evidencia personal y registrar su decisión en GitHub, GitLab y la tarea académica correspondiente.

## 1. Modificación puntual del agente actual

Incorpora esta instrucción al agente de pruebas existente como complemento permanente. No reemplaces su plan de pruebas ni sus procedimientos de ejecución, publicación de notas, registro de defectos, Wiki o LOGT. Localiza primero el archivo real de instrucciones que utiliza el agente y modifica exclusivamente las secciones afectadas. Si hay varias configuraciones, identifica cuál está activa; no inventes archivos de configuración ni dupliques agentes.

| Mantener | Modificar o incorporar |
|---|---|
| Ejecución de pruebas y publicación de resultados en cada PR/MR. | Guardar y versionar las evidencias dentro de `docs/PR-<numero>-MR-<numero>/evidencias/`. |
| `docs/PLAN_PRUEBAS.md`, casos de aceptación, regresión y runner PostgreSQL existentes. | Generar una guía particular de confirmación manual, con pasos y comandos exactos, para cada par de solicitudes. |
| Referencias académicas, tareas, ramas individuales, inspectores, Wiki y LOGT. | Incluir enlaces directos a la guía y evidencias, y bloques de texto que el inspector pueda copiar al PR/MR y a la tarea. |
| Corrección y reinspección de defectos. | Registrar por separado la versión funcional probada y el SHA final inspeccionado. |
| Validaciones automáticas del agente. | Separarlas expresamente de la ejecución y aprobación humanas. |

No alteres la configuración administrativa de los repositorios, no agregues nuevas aprobaciones técnicas obligatorias, no cambies los 24 checks de las plantillas y no crees un flujo de inspección paralelo. La resolución obligatoria de conversaciones continúa desactivada; los defectos bloqueantes sí deben corregirse y reinspeccionarse conforme al procedimiento humano. No vuelvas a abrir tareas ni solicites revisión retroactiva de cambios ya fusionados: se consideran validados por un humano por decisión del responsable, sin inventar eventos de aprobación.

La ausencia de una aprobación en un PR/MR nuevo no impide el desarrollo independiente. Respeta las dependencias académicas y la aceptación requerida antes de la nueva integración.

## 2. Ruta única de documentación y evidencias

La documentación de reproducción debe quedar dentro del repositorio, junto con las pruebas, accesible desde las ramas fuente de las solicitudes. El mismo conjunto de evidencias debe estar disponible en ambas plataformas cuando se trate de una entrega equivalente.

Convención obligatoria: `docs/PR-<numero>-MR-<numero>/`, sin caracteres `#` ni `!` en nombres de carpetas. Ejemplo de nomenclatura para el PR #14 y MR !3 (no implica que deban volver a abrirse o modificarse):

```text
docs/
├── PLAN_PRUEBAS.md                    # Plan oficial existente: conservar
└── PR-14-MR-3/
    ├── CONFIRMACION_PRUEBAS.md         # Punto de entrada para el compañero
    ├── RESULTADOS_PRUEBAS.md          # Resultados técnicos del agente
    ├── NOTAS_REVISION.md              # Modelos para copiar en PR/MR y tarea
    └── evidencias/
        ├── INDICE.md                  # Inventario, ejecución, caso, SHA y enlace
        ├── E01-regresion.txt           # Ejemplo: salida real de una ejecución
        ├── E02-postgresql.txt          # Ejemplo: solo si corresponde
        └── E03-caso-manual.png         # Ejemplo: captura real y anonimizada
```

Los archivos E01–E03 son ejemplos, no evidencias generadas ni archivos obligatorios para todos los cambios. Crea únicamente los que correspondan a controles reales. Usa identificadores estables y descriptivos; conserva las ejecuciones anteriores mediante subcarpetas con fecha/ejecución o sufijos cuando exista una nueva corrida. No sobrescribas evidencia histórica ni publiques carpetas vacías como pruebas.

- `CONFIRMACION_PRUEBAS.md` incluye la tarea, su prompt, las dos solicitudes, versiones, requisitos, comandos copiables, datos de prueba y pasos visuales de comprobación.
- `RESULTADOS_PRUEBAS.md` registra los resultados técnicos reales del agente, incluyendo errores y pendientes. No simula la ejecución del inspector.
- `NOTAS_REVISION.md` contiene modelos de comentario con los datos técnicos ya precargados y espacios para que el humano registre su resultado real. No se presenta como acta firmada ni como aprobación anticipada.
- `evidencias/INDICE.md` enlaza con rutas relativas los archivos de evidencia y los casos del plan; distingue `Agente` de `Humano`. La evidencia humana puede permanecer adjunta al comentario del revisor; enlazarla posteriormente desde el registro académico sin modificar retroactivamente el commit revisado.

Si aún no existen los números del PR y MR, obtén los números al crear o identificar las solicitudes conforme al flujo vigente y luego fija la ruta. Mientras tanto, utiliza un directorio temporal fuera de la rama o del repositorio y no publiques carpetas provisionales. No crees solicitudes adicionales solo para adjuntar pruebas. Si excepcionalmente la entrega tiene una única plataforma, usa `PR-<numero>` o `MR-<numero>`, registra el motivo y evita duplicar evidencia al vincular la otra.

No migres carpetas históricas ni elimines archivos anteriores salvo autorización expresa. La nueva ruta se aplica a las ejecuciones futuras.

## 3. Orden de trabajo del agente de pruebas

1. Identifica la tarea académica real (Txx/Pxx), URL/IID de GitLab, alcance, criterios de aceptación y dependencias. Comprueba los números y las ramas de ambas solicitudes. Distingue T13/P15 (PostgreSQL, ID técnico T15) de T15/P20 (gestión de cuenta).
2. Localiza el plan de pruebas y los comandos/scripts reales de la rama. Verifica las dependencias y el entorno aislado. Registra el SHA funcional a probar, la base y el diff.
3. Ejecuta los controles pertinentes. Conserva stdout/stderr, código de salida, fecha/hora, entorno, datos sintéticos y resultado observado. Para una prueba física, registra qué pantalla se abrió, qué acción se hizo y qué respuesta se observó; no inventes capturas si no existe capacidad real de ejecutar el navegador.
4. Guarda las evidencias limpias dentro de la ruta definida y genera los tres MD más el índice. No copies credenciales, tokens, `.env`, cadenas de conexión sensibles, datos de usuarios reales ni logs sin revisar. No publiques respaldos reales, dependencias instaladas, archivos temporales o volúmenes pesados. Si una evidencia no puede versionarse razonablemente, usa un adjunto autorizado y enlázalo desde el índice.
5. Revisa los archivos generados, verifica rutas y enlaces, y publica únicamente en las ramas individuales correspondientes. Usa el mismo contenido funcional y documental en ambas ramas; comprueba equivalencia en lugar de asumir que los SHA son iguales. No hagas checkout sobre cambios locales de otros autores ni los incluyas en los commits.
6. Verifica los SHA finales, los diffs y la disponibilidad de los enlaces para los revisores. Actualiza la descripción o la nota de pruebas del PR/MR con enlaces directos a los archivos de la rama revisada. Mantén las 24 casillas existentes y marca únicamente las del autor cuya evidencia esté acreditada; deja las casillas humanas pendientes.
7. Publica la nota técnica real en las solicitudes y en la tarea GitLab, conservando las notas de ejecuciones anteriores. Usa como clave de deduplicación tarea + par PR/MR + SHA probado + identificador de ejecución. Si ya existe la nota de esa ejecución, complétala o evita repetirla.
8. Solicita la inspección al usuario designado y al segundo inspector independiente cuando esté asignado. Si falta alguno, deja el dato pendiente. El agente no se autentica ni actúa como el revisor, no aprueba en su nombre, no marca sus checks y no fabrica tiempos de inspección.
9. Cuando llegue la revisión humana, recupera su comentario y adjuntos, verifica autor, SHA, decisión y evidencias, registra el enlace y actualiza la trazabilidad de la tarea y LOGT sin duplicar tiempo. Si se solicitan correcciones, espera el nuevo código para repetir controles afectados; no sustituyas una prueba fallida por una nota favorable.

### 3.1. Identificar el SHA sin circularidad

| Dato | Qué registrar |
|---|---|
| SHA base | Commit de referencia con el que se compara la entrega. |
| SHA probado | Commit exacto del código sobre el que se ejecutaron las pruebas. |
| SHA final de PR/MR | Último commit de la rama fuente, incluida la publicación de las evidencias. Puede variar entre plataformas. |
| SHA inspeccionado | SHA final que el humano abrió y revisó realmente. |

Las evidencias forman parte del repositorio; al añadirlas se genera un nuevo commit. No intentes incluir en ese mismo commit su propio SHA final. Registra el SHA funcional probado dentro de los MD y, tras el push, registra los SHA finales en la descripción/comentario de cada solicitud y en las notas de seguimiento. El inspector confirma ese SHA antes de aprobar.

Si entre el SHA probado y el SHA final solo se añadieron evidencias documentales sin alterar código, configuración de ejecución, scripts, dependencias o casos de prueba, registra el diff que lo demuestra y conserva el resultado técnico con su SHA real. Si una regla vigente exige ejecutar en el SHA final, haz la confirmación en un entorno aislado y publica la salida en un comentario/adjunto, sin crear un bucle de commits de evidencia. Si hay cambio funcional o de pruebas, repite los controles afectados y solicita reinspección del nuevo SHA. No presentes un resultado antiguo como si hubiera sido ejecutado sobre un SHA nuevo.

## 4. Contenido obligatorio de CONFIRMACION_PRUEBAS.md

Genera este archivo en cada entrega, con los valores reales completos. Su lector debe poder terminar la revisión sin conocer ramas, commits, migraciones ni comandos de Git. No le obligues a deducir nombres de carpetas, URLs, usuarios de prueba o comandos. Si falta información, escribe el bloqueo y a quién debe reportarlo.

### A. Identificación y acceso

- Tarea, prompt, requisito y enlace directo a la tarea GitLab.
- PR GitHub y MR GitLab, sus enlaces y el SHA funcional probado de cada uno.
- Enlace a la evidencia y a la versión exacta del plan de pruebas.
- Tipo de entrega: funcional, documental, configuración o mixta.
- Requisitos mínimos del entorno, software y versiones efectivamente verificadas.
- Tiempo orientativo solo si está respaldado por la ejecución; no utilizarlo como tiempo efectivo del inspector.
- Indicar cómo confirmar el último commit desde la pestaña **Commits** y el SHA reportado en la descripción. Si cambió, consultar al autor antes de repetir o aprobar.

### B. Obtener la versión sin conocimientos de Git

Para un cambio documental, basta acceder a la solicitud, abrir los archivos modificados, leer los documentos y comprobar sus enlaces y coherencia. No exigir instalación de Laravel ni PostgreSQL si no aplican.

Para cambios funcionales, incluye la alternativa más sencilla que se haya comprobado: descargar el código ZIP desde un enlace autenticado al commit de la rama, extraerlo en una carpeta nueva de pruebas y abrirla en Visual Studio Code; o usar un entorno de pruebas autorizado que esté identificado con la misma versión. Proporciona el enlace exacto y explica cómo reconocer la carpeta correcta. No usar una descarga de `main` ni un ZIP sin versión identificada. Si no existe entorno funcional reproducible, no declarar la prueba humana aprobada.

En Windows, indicar cómo abrir la carpeta en VS Code, abrir **Terminal → New Terminal**, seleccionar PowerShell y pegar cada bloque. Explicar qué salida debe ver, en qué paso debe detenerse si hay error y qué captura debe adjuntar. No pedir permisos de administrador, tokens ni cambios de seguridad para una revisión ordinaria.

### C. Preparación y comandos de pruebas

Presenta los comandos de la tarea en orden, ya adaptados a las rutas y herramientas reales. Incluye solo los necesarios, con el resultado esperado debajo de cada bloque. No inventes scripts ni ordenes ejecutar todos los comandos de ejemplo de la sección 5 indiscriminadamente.

Antes de ejecutar una prueba que pueda escribir datos, comprobar que la aplicación y la conexión apuntan a una base aislada de pruebas, nunca a producción ni a una base compartida con datos que puedan perderse. Proporcionar datos sintéticos y, si es necesario, cuentas de prueba de roles cliente/administrador sin credenciales reales ni secretos publicados. Si no puede garantizarse aislamiento, detener esa prueba y registrar el bloqueo.

### D. Confirmación física o manual (la ejecuta el compañero)

Por cada criterio de aceptación, generar una fila concreta con acciones que una persona pueda replicar. La guía no debe limitarse a decir «ejecute las pruebas» o «compruebe que funciona».

| Caso/requisito | Pantalla o URL exacta | Pasos y datos de prueba | Resultado esperado | Evidencia del agente | Evidencia/resultado del inspector |
|---|---|---|---|---|---|
| ID real del plan | Ruta real verificada | 1. Abrir. 2. Introducir datos sintéticos indicados. 3. Pulsar el botón indicado. | Mensaje, estado o dato concreto que debe aparecer. | Enlace al archivo real | Completar: conforme / no conforme / bloqueado; adjuntar evidencia propia. |

Incluir rutas exactas de acceso, botones, roles, datos permitidos, validaciones negativas y forma de reconocer el resultado. Cuando corresponda, el agente debe especificar cómo comprobar el efecto en el sistema, por ejemplo cantidades de stock, permisos de acceso o persistencia de un registro. No inventes esos casos para una tarea que no los contempla.

Para pruebas documentales, sustituir los pasos de aplicación por revisión de archivos, enlaces, criterios, reglas y alcance del diff. Las capturas manuales pueden mostrar el archivo o el enlace comprobado. Si no hay cambios funcionales, registrar **No aplica: cambio exclusivamente documental**, no afirmar que se ejecutaron pruebas de aplicación.

### E. Entrega del resultado

Indica cómo capturar una pantalla en Windows (`Win + Shift + S`), conservar una salida de terminal y adjuntarla en el comentario de la solicitud. Explica cómo registrar los minutos efectivos, descontando interrupciones, y completar el modelo de `NOTAS_REVISION.md`. El inspector no necesita hacer commits, push, subir archivos por CLI ni editar el código para entregar su revisión.

## 5. Comandos recomendados para el agente

Los siguientes son ejemplos seguros de inspección y ejecución habitual en PowerShell. El agente debe verificar el proyecto real y seleccionar los comandos que apliquen; debe sustituir variables y marcadores antes de incorporarlos a una guía particular.

### 5.1. Identificación y revisión del cambio (agente, entorno Git)

```powershell
git status --short --branch
git rev-parse HEAD
git diff --check
git diff --cached --check
# Completar con SHA base comprobado de la solicitud:
$shaBase = '<SHA_BASE_REAL>'
git diff --check "$shaBase...HEAD"
git diff --stat "$shaBase...HEAD"
git diff --name-status "$shaBase...HEAD"
```

Para comprobar la publicación documental sin cambio funcional:

```powershell
$shaProbado = '<SHA_PROBADO_REAL>'
$shaFinal = '<SHA_FINAL_REAL>'
git diff --name-status $shaProbado $shaFinal
git diff --stat $shaProbado $shaFinal
git diff --check $shaProbado $shaFinal
```

Inspeccionar el contenido de las diferencias, no solo los nombres de archivo. Si el revisor usa ZIP, no exigirle estos comandos: no tendrá necesariamente el directorio `.git`.

### 5.2. Preparación y pruebas Laravel (solo cuando corresponda)

```powershell
php --version
composer --version
# Solo si la guia verificada requiere instalar dependencias:
composer install
# Si el proyecto usa Node y dispone del lockfile correspondiente:
node --version
npm --version
npm ci
```

El agente debe incorporar los comandos reales de preparación de `.env` local de pruebas, clave de aplicación y base aislada si son necesarios, sin publicar secretos. No ejecutar `composer update`, `npm update`, `migrate:fresh`, `migrate:reset`, `db:wipe` ni seeds destructivos sobre bases compartidas o no comprobadas. Respetar el runner PostgreSQL aislado ya existente; no inventar su nombre ni sustituir sus parámetros.

Ejemplo de captura de una regresión (ejecutar únicamente después de confirmar que la configuración de pruebas utiliza una base aislada):

```powershell
$dir = 'docs/PR-<numero>-MR-<numero>/evidencias'
New-Item -ItemType Directory -Force -Path $dir | Out-Null
php artisan test 2>&1 | Tee-Object -FilePath (Join-Path $dir 'E01-regresion.txt')
$codigoSalida = $LASTEXITCODE
"Exit code: $codigoSalida" | Add-Content -Path (Join-Path $dir 'E01-regresion.txt')
$codigoSalida
```

Sustituir el directorio de ejemplo por la ruta real. Revisar si el log contiene secretos y depurarlo antes de publicar. Usar el comando de pruebas específico, filtros, runner PostgreSQL y controles de formato que establezca el plan vigente. No declarar éxito solo por el código de salida: comprobar también conteos y resultados esperados.

Ejemplo de arranque local, solo si el proyecto lo admite y después de preparar la configuración de pruebas:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Indicar la URL y las pantallas reales verificadas, el comando de frontend que corresponda (si requiere una segunda terminal), y cómo detener el servidor (`Ctrl+C`). No suponer que un puerto, cuenta de prueba o ruta concreta funcionará sin comprobarlo. El revisor puede guardar su propia evidencia en una carpeta personal fuera de la copia del repositorio y adjuntarla desde el navegador.

### 5.3. Comprobación de las solicitudes y publicación (agente)

Usar las sesiones autenticadas existentes. Si el agente no reconoce `glab` por PATH en Windows, utilizar la ruta absoluta ya conocida. Ejemplos para verificar solicitudes sin modificar configuración ni exponer datos sensibles:

```powershell
$glab = 'C:\Users\serpe\AppData\Local\Programs\glab\glab.exe'
& $glab auth status
$mr = '<NUMERO_MR_REAL>'
& $glab api "projects/89287753/merge_requests/$mr" |
    ConvertFrom-Json |
    Select-Object iid, state, sha, source_branch, target_branch, web_url
```

Si está disponible y autenticado GitHub CLI:

```powershell
$pr = '<NUMERO_PR_REAL>'
gh pr view $pr --repo JavierCruz0922/Ecomerce --json number,state,headRefOid,headRefName,baseRefName,url,reviewRequests,reviews
```

Si CLI o API no permite alguna operación, informar el bloqueo y dejar el texto completo listo para pegar desde la interfaz. No pedir nuevas credenciales si la sesión válida ya existe. Para tareas GitLab, confirmar el tipo de work item y el endpoint válido antes de publicar; usar la interfaz o API autorizada y verificar el comentario creado. No deducir el IID de la tarea a partir del número del PR o MR.

## 6. Formato de RESULTADOS_PRUEBAS.md e índice

Encabezado: tarea, prompt, PR/MR, fecha y zona horaria Bogotá (UTC-05:00), SHA probado, entorno aislado, alcance y enlace al plan. Registrar la ejecución del agente y el identificador de la corrida.

| ID | Criterio/caso del plan | Comando o acción exacta | Esperado | Obtenido | Salida/resultado | Evidencia |
|---|---|---|---|---|---|---|
| E01 | ID real | Comando real | Resultado esperado | Resultado real | Exit code y conteos, o estado manual | [Archivo de evidencia](evidencias/archivo-real.txt) |

Estados permitidos: `Conforme`, `No conforme`, `No ejecutada`, `Bloqueada`, `No aplica (motivo)`. No sustituir estos estados por un aprobado global si existen casos pendientes o fallidos. Cuando una prueba sea manual no inventar un código de salida. Si la ejecución cubre solo parte del alcance, precisar qué falta.

El índice de evidencias debe incluir archivo, caso, origen (agente/humano), fecha, SHA y breve descripción. Enlazar imágenes y logs reales usando rutas relativas. Verificar que la guía y las evidencias se abran en la rama de GitHub y de GitLab; en la descripción publicar enlaces fijados al commit publicado, no exclusivamente a `main`.

## 7. Cómo debe revisar y aprobar el compañero

Los usuarios de inspección designados son `@Juanito205` en GitHub y `@barbosajc205` en GitLab; confirmar los revisores reales de cada solicitud y la asignación del segundo inspector independiente. El compañero no debe autoaprobar su propio cambio.

1. Abrir el PR/MR asignado y leer el alcance y la tarea enlazada.
2. Abrir `CONFIRMACION_PRUEBAS.md` desde el enlace publicado en la descripción. Confirmar el SHA final de la pestaña **Commits**.
3. Revisar los archivos cambiados: **Files changed** (GitHub) o **Changes** (GitLab). Verificar el alcance y los criterios indicados. Usar comentarios sobre líneas concretas para reportar observaciones.
4. Leer los resultados del agente y ejecutar por cuenta propia las pruebas físicas y controles que le corresponden. Conservar capturas o resultados propios. Una captura del agente es referencia, no evidencia de la ejecución humana.
5. Anotar conteos de líneas, minutos efectivos y defectos. La tasa recomendada de inspección se mantiene en máximo 150 líneas/hora por inspector; dividir revisiones amplias si corresponde. Si el mismo humano reutiliza una revisión entre plataformas, registrar el tiempo una sola vez y únicamente añadir el tiempo adicional real de la segunda; verificar los SHA de cada plataforma.
6. Copiar y completar el modelo de comentario de `NOTAS_REVISION.md` en la solicitud correspondiente. Adjuntar evidencia propia y marcar solo las casillas de la descripción que realmente verificó, si dispone de permiso. Si no puede editarlas, identificar los checks completados en su comentario para que se registren con su evidencia. No marcar los checks del otro inspector.
7. Si todo es conforme: en GitHub, **Files changed → Review changes → Approve → Submit review** (o el control equivalente vigente). En GitLab, utilizar **Approve** en la solicitud o al finalizar la revisión, según la interfaz y permisos disponibles. No confundir **Comment**, «Viewed», marcar casillas o añadir una reacción con una aprobación formal. Si no aparece la opción, registrar «No fue posible emitir aprobación formal» y explicar el motivo; no simular la aprobación.
8. Si hay defectos: comentar el punto concreto, registrar el defecto con enlace a la tarea y solicitar cambios cuando el control esté disponible. Si no está disponible, dejar explícito «Requiere corrección; no aprobado». El autor corrige en su rama, el agente ejecuta las pruebas pertinentes y el inspector verifica el nuevo SHA.
9. Copiar el bloque correspondiente a la tarea GitLab y publicarlo como nota/comentario, no sobrescribir la descripción de la tarea. Adjuntar o enlazar la revisión y evidencia. Si el inspector no tiene permiso de comentar la tarea, entregar el texto al responsable para su registro atribuido al autor humano y con el enlace original.
10. No pulsar **Merge**, no eliminar ramas y no cambiar configuraciones. La integración definitiva sigue siendo autorizada exclusivamente en GitLab; verificar el mirroring posterior hacia GitHub. Una revisión favorable individual no sustituye el segundo inspector ni garantiza que toda la tarea esté terminada.

## 8. Modelos que el agente debe generar en NOTAS_REVISION.md

El agente debe completar de antemano tarea, prompt, enlaces, casos, rutas de evidencia, conteos objetivos comprobados y SHA de referencia disponibles. Los datos exclusivos del humano (fecha de ejecución, tiempo real, casos ejecutados, defectos, evidencia propia y decisión) deben quedar sin completar hasta la revisión. Cuando el SHA final se conozca después de publicar los MD, proporcionar el valor en la descripción/comentario, y el inspector lo copia tras confirmarlo. No publicar los siguientes modelos como si fueran aprobaciones reales.

### 8.1. Nota técnica del agente para cada PR/MR y tarea

```text
### Evidencia técnica de pruebas — [Txx/Pxx] — [ID de ejecución]

Tarea GitLab: [URL]
PR GitHub: [URL] | MR GitLab: [URL]
SHA de código probado: [SHA por plataforma]
SHA final de la solicitud: [SHA verificado después del push]
Fecha/hora y entorno: [datos reales; base aislada si aplica]
Alcance: [criterios efectivamente cubiertos]

Guía de confirmación humana: [enlace a CONFIRMACION_PRUEBAS.md]
Resultados y comandos: [enlace a RESULTADOS_PRUEBAS.md]
Índice de evidencias: [enlace a evidencias/INDICE.md]
Casos ejecutados y resultados: [resultado real por caso y conteos]
Casos pendientes, bloqueados o no aplicables: [detalle y motivo]
Defectos y riesgos: [referencias reales o ninguno después de revisar]

La evidencia anterior corresponde a la ejecución técnica del agente.
La reproducción y la decisión humana se registrarán por separado en cada solicitud.
```

### 8.2. Nota humana favorable para GitHub PR o GitLab MR

Solo utilizar este modelo si la persona ejecutó y verificó los controles aplicables y está conforme. El modelo debe ser específico a la plataforma correspondiente, con el vínculo al otro PR/MR como referencia. La acción formal de aprobar se realiza en la interfaz, además de publicar el comentario.

```text
### Inspección humana conforme — [Txx/Pxx]

Tarea: [título e ID académico, URL GitLab]
Solicitud revisada: [PR #n o MR !n y URL]
Solicitud equivalente: [URL]
Inspector: @[usuario real] — Inspector [1/2]
Fecha: [AAAA-MM-DD, Bogotá]
SHA inspeccionado: [último SHA confirmado de esta solicitud]
Guía utilizada: [enlace a CONFIRMACION_PRUEBAS.md]
Resultados técnicos consultados: [enlace a RESULTADOS_PRUEBAS.md]

Confirmo que revisé los cambios y reproduje personalmente los controles
aplicables indicados a continuación:
- [ID caso]: [acción que ejecuté y resultado que observé].
- [ID caso]: [acción que ejecuté y resultado que observé].
Controles no aplicables: [motivo concreto, si corresponde].
Evidencia propia: [captura, adjunto o enlace real].

Líneas agregadas: [n]; eliminadas: [n]; total efectivamente revisado: [n].
Tiempo efectivo de inspección: [n] min; interrupciones excluidas: [n o desconocido].
Defectos encontrados: [ninguno tras revisar, o IDs corregidos y reinspeccionados].
Resultado de mi inspección: CONFORME — APROBADO por este inspector.

Mi decisión se limita al alcance y SHA indicados. No estoy autorizando una
fusión independiente en GitHub ni certificando la revisión de otro inspector.
```

Para una entrega documental, la frase «reproduje personalmente los controles» puede referirse a lectura del diff, validación de enlaces y coherencia de documentos; especificar que las pruebas funcionales no aplican. No afirmar que se abrió o ejecutó la aplicación si no ocurrió.

Si la opción de aprobación formal no está disponible, reemplazar la última decisión por `CONFORME en la revisión manual; aprobación formal pendiente por [motivo]`, en vez de registrar un evento inexistente.

### 8.3. Nota humana de devolución

```text
### Inspección humana — requiere corrección — [Txx/Pxx]

Tarea: [URL] | PR/MR: [URL] | Inspector: @[usuario]
SHA revisado: [SHA] | Fecha: [fecha] | Tiempo efectivo: [n] min
Caso o criterio incumplido: [ID]
Defecto: [ID/enlace si existe; archivo y línea o pantalla]
Pasos reproducidos: [pasos concretos]
Resultado esperado: [criterio]
Resultado observado: [hecho]
Evidencia propia: [adjunto/enlace]
Corrección solicitada: [qué debe corregirse]
Resultado: NO APROBADO. Pendiente de corrección y reinspección.
```

Si falta entorno, permisos o datos de prueba, indicar `BLOQUEADO / NO REPRODUCIDO` y el impedimento; no clasificar automáticamente como defecto de código ni declarar conforme.

### 8.4. Bloque directo para pegar en la tarea GitLab — inspección conforme

Este bloque se genera con el ID y URL reales de la tarea; no se debe utilizar `Closes` en el comentario. Un inspector puede registrar sus revisiones de ambas plataformas en una sola nota si corresponden a la misma tarea, dejando claro qué SHA y evidencia revisó en cada una.

```text
### TSPi — Registro de inspección y confirmación de pruebas [Txx/Pxx]

Fecha: [fecha, Bogotá UTC-05:00]
Tarea: [título, ID académico y enlace]
Inspector: @[usuario real] — fase: Inspección
PR GitHub: [URL] — SHA inspeccionado: [SHA o no revisado por mí]
MR GitLab: [URL] — SHA inspeccionado: [SHA o no revisado por mí]
Revisión formal/comentario de GitHub: [enlace real o pendiente]
Revisión formal/comentario de GitLab: [enlace real o pendiente]
Guía de reproducción: [enlace]
Evidencia del agente: [enlace]
Evidencia propia de la réplica: [enlace/adjuntos]

Criterios comprobados:
- [ID]: [resultado observado personalmente].
- [ID]: [resultado observado personalmente].
Controles no aplicables/pendientes: [detalle].
Líneas efectivamente revisadas: [n y alcance].
Tiempo efectivo total: [n] minutos (sin duplicar la revisión entre plataformas).
Defectos: [ninguno tras revisar / IDs y estado de reinspección].
Resultado individual: CONFORME en los controles indicados.

Estado de aceptación: [aprobación formal registrada / pendiente de registrar].
Alcance de la tarea: [completo según criterios verificados / quedan criterios pendientes].
Integración y cierre: pendientes de las condiciones del proyecto, salvo evidencia real de que ya se cumplieron.
```

El agente debe comprobar las notas después de publicarse y trasladar al seguimiento únicamente hechos confirmados. Si la tarea se completa con el MR y se cumplen todas las condiciones, usar la referencia de cierre vigente en GitLab (`Closes #IID` en la descripción del MR). Si el incremento es parcial, usar referencia relacionada sin autocierre. En GitHub enlazar explícitamente la tarea GitLab, no utilizar su IID como issue local. Ninguna nota favorable debe cerrar por sí sola la tarea.

## 9. Criterio de aceptación de esta modificación interna

Antes de dar por terminada la actualización del agente, entregar:

- Archivo de instrucciones activo identificado y secciones concretas modificadas; conservar el comportamiento anterior que no entra en conflicto con esta instrucción.
- Confirmación de que la ruta de evidencia para nuevas ejecuciones es `docs/PR-<numero>-MR-<numero>/evidencias/`, y de que cada entrega genera su guía de confirmación física, resultados, modelos de notas e índice.
- Verificación de que los enlaces se generan para las ramas correctas, los comandos reales son reproducibles y los MD no contienen secretos ni aprobaciones ficticias.
- Confirmación de que no se alteraron ramas `main`, configuraciones administrativas, plantillas de 24 checks, registros históricos ni tareas ajenas al cambio. No publicar ni fusionar una nueva modificación del agente sin respetar el flujo de ramas y autorizaciones vigente.
- Si se realiza una ejecución de validación de la nueva ruta, identificar la solicitud real, los archivos creados y el resultado. Si no hay una solicitud activa apropiada, dejar constancia de la verificación estática y aplicar el procedimiento en la próxima entrega; no abrir un PR/MR artificial ni inventar evidencia.

**Regla final:** el agente ejecuta, documenta y facilita la réplica; el compañero reproduce, aporta evidencia propia y decide. El agente registra las notas humanas únicamente cuando existen. Una aprobación individual, una casilla marcada, un pipeline correcto o una captura automática no equivalen por sí solos al cierre integral de la tarea.
