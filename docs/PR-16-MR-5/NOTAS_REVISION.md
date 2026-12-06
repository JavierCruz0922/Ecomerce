# Notas de revisión · T07/P11–P12 · PR #16 · MR !5

Modelos para copiar. Los datos técnicos ya están completos. Los campos entre corchetes los llena únicamente la persona que inspecciona, con lo que ella misma hizo y observó. Estos modelos no son aprobaciones.

Datos comunes:

- Tarea: T07 · Carrito y validación estricta de stock · <https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7>
- PR GitHub: <https://github.com/JavierCruz0922/Ecomerce/pull/16> · MR GitLab: <https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5>
- SHA funcional probado: `622c42f9dbf79410d328747a26ef47c525b602d9` · SHA final: ver la nota técnica del PR/MR
- Diff frente a la base `c979a8d`: 16 archivos de código, +1105 −5 líneas
- Guía: [CONFIRMACION_PRUEBAS.md](CONFIRMACION_PRUEBAS.md) · Resultados: [RESULTADOS_PRUEBAS.md](RESULTADOS_PRUEBAS.md) · Evidencias: [evidencias/INDICE.md](evidencias/INDICE.md)

## 1. Nota técnica del agente (registrada en la sección Inspector 2)

A solicitud del responsable, esta nota se registra en el espacio de **Inspector 2** como referencia técnica. Corresponde a la ejecución de Claude, no a una inspección humana: no marca casillas, no aprueba y no sustituye al segundo inspector independiente.

```text
### Evidencia técnica de pruebas — T07/P11–P12 — T07-claude-20261205-01
Registro en la sección Inspector 2 a solicitud del responsable. Ejecución del agente Claude; no es una aprobación humana.

Tarea GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7
PR GitHub: https://github.com/JavierCruz0922/Ecomerce/pull/16 | MR GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5
SHA de código probado: 622c42f9dbf79410d328747a26ef47c525b602d9 (GitHub y GitLab)
SHA final de la solicitud: [se publica tras el push]
Fecha/hora y entorno: 05/12/2026 19:07–19:21 Bogotá; Windows 11, PHP 8.5.12; SQLite en memoria; PostgreSQL kicf_development con esquema temporal eliminado al terminar
Alcance: R05, R06, R09; QA-01, QA-08 a QA-14, QA-18, QA-19; migración nueva

Guía de confirmación humana: docs/PR-16-MR-5/CONFIRMACION_PRUEBAS.md
Resultados y comandos: docs/PR-16-MR-5/RESULTADOS_PRUEBAS.md
Índice de evidencias: docs/PR-16-MR-5/evidencias/INDICE.md

Casos ejecutados y resultados:
- Regresión SQLite: 86 pruebas, 2124 aserciones, exit 0; sin advertencias en entorno limpio.
- Pint y build: aprobados.
- PostgreSQL dirigido: 25 pruebas, 682 aserciones, exit 0.
- Concurrencia PostgreSQL (dos procesos): última unidad 3/3 con un solo pedido y stock 0; misma confirmación simultánea 2/2 con un solo pedido.
- Migración checkout_token: reversión y reaplicación correctas en PostgreSQL.
- Flujo HTTP: validaciones, total $ 3.000 COP, acceso con sesión, pedido #1 con stock 50 → 48, reenvío idempotente, pedido ajeno 404.
Casos pendientes o no ejecutados: QA-20 (móvil, teclado, texto alternativo) para el inspector; estado del PR en GitHub no consultado por el agente; CI no aplica hasta integrar T14.
Defectos y riesgos: ninguno encontrado. Riesgo documentado: el bloqueo de sesión requiere caché con bloqueos atómicos.

La evidencia anterior corresponde a la ejecución técnica del agente.
La reproducción y la decisión humana se registrarán por separado en cada solicitud.
```

## 2. Nota humana favorable (Inspector 1 o Inspector 2)

Use este modelo solo si usted ejecutó los controles y está conforme. Además del comentario, apruebe en la interfaz.

```text
### Inspección humana conforme — T07/P11–P12

Tarea: T07 · Carrito y validación estricta de stock · https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7
Solicitud revisada: [PR #16 https://github.com/JavierCruz0922/Ecomerce/pull/16 | MR !5 https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5]
Solicitud equivalente: [la otra URL]
Inspector: @[usuario real] — Inspector [1/2]
Fecha: [AAAA-MM-DD, Bogotá]
SHA inspeccionado: [último SHA de la pestaña Commits]
Guía utilizada: docs/PR-16-MR-5/CONFIRMACION_PRUEBAS.md
Resultados técnicos consultados: docs/PR-16-MR-5/RESULTADOS_PRUEBAS.md

Confirmo que revisé los cambios y reproduje personalmente los controles
aplicables indicados a continuación:
- php artisan test: [resultado que observé]
- M01–M09: [acción y resultado que observé en cada caso]
- M10 (concurrencia): [leído en E06 / reproducido / no ejecutado]
Controles no aplicables: [motivo, si corresponde]
Evidencia propia: [capturas o adjuntos]

Líneas agregadas: 1105; eliminadas: 5; total efectivamente revisado: [n].
Tiempo efectivo de inspección: [n] min; interrupciones excluidas: [n o desconocido].
Defectos encontrados: [ninguno tras revisar, o IDs].
Resultado de mi inspección: CONFORME — APROBADO por este inspector.

Mi decisión se limita al alcance y SHA indicados. No estoy autorizando una
fusión independiente en GitHub ni certificando la revisión de otro inspector.
```

Si no aparece la opción de aprobar, cambie la última decisión por `CONFORME en la revisión manual; aprobación formal pendiente por [motivo]`.

## 3. Nota humana de devolución

```text
### Inspección humana — requiere corrección — T07/P11–P12

Tarea: https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7 | PR/MR: [URL] | Inspector: @[usuario]
SHA revisado: [SHA] | Fecha: [fecha] | Tiempo efectivo: [n] min
Caso o criterio incumplido: [M0x / QA-xx]
Defecto: [ID o enlace; archivo y línea o pantalla]
Pasos reproducidos: [pasos]
Resultado esperado: [criterio]
Resultado observado: [hecho]
Evidencia propia: [adjunto]
Corrección solicitada: [qué corregir]
Resultado: NO APROBADO. Pendiente de corrección y reinspección.
```

Si faltan entorno, permisos o datos, escriba `BLOQUEADO / NO REPRODUCIDO` y el motivo.

## 4. Bloque para la tarea GitLab T07

Publíquelo como comentario en la tarea, sin `Closes`.

```text
### TSPi — Registro de inspección y confirmación de pruebas T07/P11–P12

Fecha: [fecha, Bogotá UTC-05:00]
Tarea: T07 · Carrito y validación estricta de stock · https://gitlab.com/javiercruz0922/ecomerce/-/work_items/7
Inspector: @[usuario real] — fase: Inspección
PR GitHub: https://github.com/JavierCruz0922/Ecomerce/pull/16 — SHA inspeccionado: [SHA o no revisado por mí]
MR GitLab: https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/5 — SHA inspeccionado: [SHA o no revisado por mí]
Revisión formal/comentario de GitHub: [enlace o pendiente]
Revisión formal/comentario de GitLab: [enlace o pendiente]
Guía de reproducción: docs/PR-16-MR-5/CONFIRMACION_PRUEBAS.md
Evidencia del agente: docs/PR-16-MR-5/evidencias/INDICE.md
Evidencia propia de la réplica: [enlaces o adjuntos]

Criterios comprobados:
- [M0x]: [resultado observado personalmente]
Controles no aplicables o pendientes: [detalle]
Líneas efectivamente revisadas: [n y alcance]
Tiempo efectivo total: [n] minutos (sin duplicar la revisión entre plataformas).
Defectos: [ninguno tras revisar / IDs y estado]
Resultado individual: CONFORME en los controles indicados.

Estado de aceptación: [aprobación formal registrada / pendiente]
Alcance de la tarea: [completo según criterios verificados / quedan criterios pendientes]
Integración y cierre: pendientes de las condiciones del proyecto.
```
