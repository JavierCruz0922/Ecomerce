# Resultados de T14/H-04

**Ejecución T14-H04-20261206 · Codex.** Base `9eb018501855eb35ac9bba5ebb27784c3e2ce039`. SHA funcional `00a6d218993c3eb6538c8dd720705a4e80e4fd03`. Laravel Vite Plugin 3.2.1 y Vite 8.3.6.

El plugin intentaba generar fallbacks ajustados métricamente con `fontaine`. El build ya usaba los fallbacks normales porque esa dependencia opcional no estaba instalada. El cambio establece `optimizedFallbacks: false` en Instrument Sans y conserva los archivos de fuente, sus pesos y la variable CSS. [Documentación de Laravel](https://laravel.com/docs/13.x/vite#font-options).

| Control | Esperado | Observado |
| --- | --- | --- |
| `npm.cmd run build` | Salida 0 y ausencia del aviso de `fontaine` | Salida 0 y aviso ausente. |
| Manifiesto y archivos de fuentes | Instrument Sans con pesos 400, 500 y 600 y archivos generados | Igualdad de la familia y las variantes frente al manifiesto anterior. Se emitieron los seis archivos WOFF/WOFF2 esperados. |
| `git diff --check` | Diff sin errores de espacios | Salida 0. |

La comprobación del build cubre la configuración cambiada. Los manifiestos y activos generados se verificaron localmente. [E01](evidencias/E01-build-vite.txt). La reinspección corresponde al Inspector 2.
