# Notas de revisión · T14/P04 · PR #17 · MR !6

Modelos para copiar. Los datos técnicos ya están completos. Los campos entre corchetes los llena únicamente la persona que inspecciona, con lo que ella misma hizo y observó. Estos modelos no son aprobaciones.

Datos comunes:

- Tarea: T14 · Validación CI y GitLab espejo de GitHub · <https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14>
- PR GitHub: <https://github.com/JavierCruz0922/Ecomerce/pull/17> · MR GitLab: <https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6>
- SHA funcional probado: `ff8452c3049ae65fd3095c27bbf449923c406da9` · SHA final: ver la nota técnica del PR/MR
- Diff frente a la base `c979a8d`: 2 archivos de configuración, +91 líneas
- Guía: [CONFIRMACION_PRUEBAS.md](CONFIRMACION_PRUEBAS.md) · Resultados: [RESULTADOS_PRUEBAS.md](RESULTADOS_PRUEBAS.md) · Evidencias: [evidencias/INDICE.md](evidencias/INDICE.md)

## 1. Nota técnica del agente (registrada en la sección Inspector 2)

A solicitud del responsable, esta nota se registra en el espacio de **Inspector 2** como referencia técnica. Corresponde a la ejecución de Claude, no a una inspección humana: no marca casillas, no aprueba y no sustituye al segundo inspector independiente.

```text
### Evidencia técnica de pruebas — T14/P04 — T14-claude-20261205-01
Registro en la sección Inspector 2 a solicitud del responsable. Ejecución del agente Claude; no es una aprobación humana.

Tarea GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14
PR GitHub: https://github.com/JavierCruz0922/Ecomerce/pull/17 | MR GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6
SHA de código probado: ff8452c3049ae65fd3095c27bbf449923c406da9 (GitHub y GitLab)
SHA final de la solicitud: [se publica tras el push]
Fecha/hora y entorno: 05/12/2026 19:11–19:21 Bogotá; Windows 11, PHP 8.5.12, Node 26.13.1 local; SQLite en memoria
Alcance: criterios 1 a 3 de la entrega de T14/P04 (el criterio 4 depende de la integración)

Guía de confirmación humana: docs/PR-17-MR-6/CONFIRMACION_PRUEBAS.md
Resultados y comandos: docs/PR-17-MR-6/RESULTADOS_PRUEBAS.md
Índice de evidencias: docs/PR-17-MR-6/evidencias/INDICE.md

Casos ejecutados y resultados:
- Local: composer validate, install y check-platform-reqs aprobados; Pint aprobado; 67 pruebas y 1833 aserciones con JUnit limpio; npm ci y build aprobados.
- GitLab: pipelines 3158946438 (ff8452c) y 3158949338 (d6f5290) en success; jobs phpunit y assets en verde; reporte JUnit 67/67.
- O1: el log de PHPUnit en CI dice "66 warnings, 1 passed". Causa: falta .env en el runner. Reproducido en local y corregido con un .env vacío (67 passed).
Casos pendientes o no ejecutados: GitHub Actions y estado del PR #17 no consultados por el agente; ejecución en main después de la integración.
Defectos y riesgos: sin defectos de código. O1 queda a decisión del inspector. Mejoras opcionales: O2 (fijar imágenes por digest) y O3 (ignorar phpunit-results.xml).

La evidencia anterior corresponde a la ejecución técnica del agente.
La reproducción y la decisión humana se registrarán por separado en cada solicitud.
```

## 2. Nota humana favorable (Inspector 1 o Inspector 2)

```text
### Inspección humana conforme — T14/P04

Tarea: T14 · Validación CI y GitLab espejo de GitHub · https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14
Solicitud revisada: [PR #17 https://github.com/JavierCruz0922/Ecomerce/pull/17 | MR !6 https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6]
Solicitud equivalente: [la otra URL]
Inspector: @[usuario real] — Inspector [1/2]
Fecha: [AAAA-MM-DD, Bogotá]
SHA inspeccionado: [último SHA de la pestaña Commits]
Guía utilizada: docs/PR-17-MR-6/CONFIRMACION_PRUEBAS.md
Resultados técnicos consultados: docs/PR-17-MR-6/RESULTADOS_PRUEBAS.md

Confirmo que revisé los cambios y reproduje personalmente los controles
aplicables indicados a continuación:
- C01–C05: [acción y resultado que observé en cada caso]
- C06 / observación O1: [aceptada como observación / requiere corrección]
- Reproducción local (opcional): [resultado o no ejecutada]
Controles no aplicables: [motivo, si corresponde]
Evidencia propia: [capturas o adjuntos]

Líneas agregadas: 91; eliminadas: 0; total efectivamente revisado: [n].
Tiempo efectivo de inspección: [n] min; interrupciones excluidas: [n o desconocido].
Defectos encontrados: [ninguno tras revisar, o IDs].
Resultado de mi inspección: CONFORME — APROBADO por este inspector.

Mi decisión se limita al alcance y SHA indicados. No estoy autorizando una
fusión independiente en GitHub ni certificando la revisión de otro inspector.
```

Si no aparece la opción de aprobar, cambie la última decisión por `CONFORME en la revisión manual; aprobación formal pendiente por [motivo]`.

## 3. Nota humana de devolución

```text
### Inspección humana — requiere corrección — T14/P04

Tarea: https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14 | PR/MR: [URL] | Inspector: @[usuario]
SHA revisado: [SHA] | Fecha: [fecha] | Tiempo efectivo: [n] min
Caso o criterio incumplido: [C0x, por ejemplo C06 / O1]
Defecto: [ID o enlace; archivo y línea]
Pasos reproducidos: [pasos]
Resultado esperado: [p. ej. "Tests: 67 passed" sin advertencias]
Resultado observado: [p. ej. "Tests: 66 warnings, 1 passed"]
Evidencia propia: [adjunto]
Corrección solicitada: [p. ej. agregar `touch .env` antes de `php artisan test` en ambos CI]
Resultado: NO APROBADO. Pendiente de corrección y reinspección.
```

## 4. Bloque para la tarea GitLab T14

Publíquelo como comentario, sin `Closes`: T14 sigue abierta hasta P16.

```text
### TSPi — Registro de inspección y confirmación de pruebas T14/P04

Fecha: [fecha, Bogotá UTC-05:00]
Tarea: T14 · Validación CI y GitLab espejo de GitHub · https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14
Inspector: @[usuario real] — fase: Inspección
PR GitHub: https://github.com/JavierCruz0922/Ecomerce/pull/17 — SHA inspeccionado: [SHA o no revisado por mí]
MR GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6 — SHA inspeccionado: [SHA o no revisado por mí]
Revisión formal/comentario de GitHub: [enlace o pendiente]
Revisión formal/comentario de GitLab: [enlace o pendiente]
Guía de reproducción: docs/PR-17-MR-6/CONFIRMACION_PRUEBAS.md
Evidencia del agente: docs/PR-17-MR-6/evidencias/INDICE.md
Evidencia propia de la réplica: [enlaces o adjuntos]

Criterios comprobados:
- [C0x]: [resultado observado personalmente]
Controles no aplicables o pendientes: [detalle]
Líneas efectivamente revisadas: [n]
Tiempo efectivo total: [n] minutos (sin duplicar la revisión entre plataformas).
Defectos: [ninguno tras revisar / IDs y estado]
Resultado individual: CONFORME en los controles indicados.

Estado de aceptación: [aprobación formal registrada / pendiente]
Alcance de la tarea: quedan criterios pendientes (P16 y ejecución en main).
Integración y cierre: pendientes de las condiciones del proyecto.
```
