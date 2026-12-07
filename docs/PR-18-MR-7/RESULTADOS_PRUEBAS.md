# Resultados de T14/H-04

**Ejecución T14-H04-20261206 · Codex.** Base `9eb018501855eb35ac9bba5ebb27784c3e2ce039`. SHA funcional `00a6d218993c3eb6538c8dd720705a4e80e4fd03`. Laravel Vite Plugin 3.2.1 y Vite 8.3.6.

El plugin intentaba generar fallbacks ajustados métricamente con `fontaine`. El build ya usaba los fallbacks normales porque esa dependencia opcional no estaba instalada. El cambio establece `optimizedFallbacks: false` en Instrument Sans y conserva los archivos de fuente, sus pesos y la variable CSS. [Documentación de Laravel](https://laravel.com/docs/13.x/vite#font-options).

| Control | Esperado | Observado |
| --- | --- | --- |
| `npm.cmd run build` | Salida 0 y ausencia del aviso de `fontaine` | Salida 0 y aviso ausente. |
| Manifiesto y archivos de fuentes | Instrument Sans con pesos 400, 500 y 600 y archivos generados | Igualdad de la familia y las variantes frente al manifiesto anterior. Se emitieron los seis archivos WOFF/WOFF2 esperados. |
| `git diff --check` | Diff sin errores de espacios | Salida 0. |

La comprobación del build cubre la configuración cambiada. Los manifiestos y activos generados se verificaron localmente. [E01](evidencias/E01-build-vite.txt). La reinspección corresponde al Inspector 2.

## Inspección técnica de Claude (Inspector 2)

**Ejecución T14-H04-CLAUDE-20261206 · 06/12/2026.** Claude, agente de validación técnica (IA), verificó `a832bd2d213e7ac6169062ca7796189be63370cd`, el mismo commit en GitHub y en GitLab, contra la base `9eb0185`. Las dos copias se compilaron en limpio con las mismas dependencias.

| Control | Observado | Evidencia |
| --- | --- | --- |
| Alcance y `git diff --check` | Único cambio ejecutable: `vite.config.js`, +1 línea. No hay dependencias nuevas. Salida 0 | [E02](evidencias/E02-claude-build-comparado-20261206.txt) |
| Build en la base y en el PR | Salida 0 en ambos. El aviso de `fontaine` aparece en la base y desaparece en el PR | E02 |
| Salida generada | `manifest.json`, `fonts-manifest.json` y los 9 activos son idénticos byte a byte. Se conservan Instrument Sans 400, 500 y 600 | E02 |
| CI con Node 24 | GitHub Actions y pipeline 3161821280 de GitLab, ambos correctos | E02 |

Se revisaron las 52 líneas agregadas y la línea eliminada. No se encontraron defectos. Las secciones «Qué cambia», «Dependencias y límites» y la fila «Git y diff» de las descripciones están vacías. No bloquean la entrega, porque la guía y este informe contienen esa información. Resultado técnico: **aprobado (IA)**.
