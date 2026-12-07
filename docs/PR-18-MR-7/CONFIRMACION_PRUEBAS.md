# Confirmación de T14/H-04

[PR #18](https://github.com/JavierCruz0922/Ecomerce/pull/18) · [MR !7](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/7) · [T14](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14).

Comprueba en **Commits** que el SHA final coincide con el de la descripción de la solicitud. Usa una copia limpia o el enlace **Descargar ZIP del SHA final** de la descripción. En la raíz, donde están `package.json` y `vite.config.js`, ejecuta en Node 24 con npm:

```powershell
npm.cmd ci --no-audit
npm.cmd run build
```

Espera salida 0 en ambos comandos. El build genera `public/build/manifest.json` y `public/build/fonts-manifest.json`. Confirma que el log ya no contiene el aviso de `fontaine` y que el manifiesto de fuentes contiene `instrument-sans` con las variantes `400:normal`, `500:normal` y `600:normal`. Guarda la salida observada y el SHA. [Modelo de revisión](NOTAS_REVISION.md).
