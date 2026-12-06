# Entrega de desarrollo · T14/P04

**Desarrollo finalizado — pendiente de validación independiente por Claude.**

Incremento de [T14/P04–P16](https://gitlab.com/javiercruz0922/ecomerce/-/work_items/14). Agrega CI reproducible en GitLab y GitHub para detectar fallos en Laravel y el build de Vite, y conservar los reportes de PHPUnit vinculados a la ejecución.

- [PR #17](https://github.com/JavierCruz0922/Ecomerce/pull/17) · `github/javiercruz0922/issue-14-preparacion-ci`
- [MR !6](https://gitlab.com/javiercruz0922/ecomerce/-/merge_requests/6) · `gitlab/javiercruz0922/issue-14-preparacion-ci`
- SHA funcional común `ff8452c3049ae65fd3095c27bbf449923c406da9`. Base `c979a8d03df68dfc66f9b47f69dfb153e63fe9da`.

## Implementación y archivos

- `.gitlab-ci.yml` y `.github/workflows/ci.yml` ejecutan PHP 8.5 con SQLite en memoria, validación de Composer, instalación desde `composer.lock`, comprobación de plataforma, Pint y PHPUnit. Cada ejecución publica `phpunit-results.xml` durante siete días. GitLab lo integra como reporte JUnit y GitHub lo ofrece como artefacto descargable.
- El trabajo de frontend usa Node 24, `npm ci --no-audit` desde el lock y `npm run build`. Los trabajos se ejecutan al abrir o actualizar solicitudes dirigidas a la rama principal, y en actualizaciones de la rama principal.
- GitHub fija cada acción por SHA, otorga solo lectura a `contents` y desactiva la persistencia de la credencial de checkout. Los trabajos usan los datos sintéticos del repositorio y no requieren variables secretas ni una base externa.

## Dependencias y criterios de aceptación

T01 y la comprobación de GitLab y del espejo están acreditadas. Los remotos coincidían al comienzo de esta sesión. T09 y el cierre académico de P16 siguen pendientes.

1. Comprobar que el PR y el MR tienen el mismo SHA funcional y que se ejecutaron ambos trabajos en cada plataforma.
2. En cada ejecución, revisar instalación desde ambos locks y versión de PHP y Node. Confirmar el uso de SQLite en memoria, Pint satisfactorio y compilación Vite sin errores.
3. Verificar que está disponible el JUnit, que corresponde a la ejecución y que los trabajos no imprimieron credenciales ni usaron datos de producción.
4. Confirmar que la actualización futura de `main` se ejecuta después de la integración autorizada, una vez completadas las dependencias. T14 sigue abierta.

## Comandos y datos para Claude

Usa una copia limpia con PHP 8.5, PDO SQLite, Composer 2 y Node 24. No requiere cuentas o datos productivos. PHPUnit configura la clave sintética y la base efímera del plan.

```powershell
git rev-parse HEAD
composer validate --no-check-publish
composer install --no-interaction --prefer-dist --no-progress
composer check-platform-reqs
php vendor/bin/pint --test
php artisan test --compact --log-junit phpunit-results.xml
npm ci --no-audit
npm run build
```

## Comprobaciones de desarrollo y pendientes

CI Lint de GitLab aceptó los dos trabajos en la simulación de `main`; también se revisó la sintaxis YAML y el Pint local. Ambos servicios registraron una ejecución exitosa del SHA funcional en runners remotos. [Pipeline GitLab 3158946438](https://gitlab.com/javiercruz0922/ecomerce/-/pipelines/3158946438) · [GitHub Actions 47585200828](https://github.com/JavierCruz0922/Ecomerce/actions/runs/47585200828).

La revisión independiente de los reportes y del entorno corresponde a Claude. CI usa SQLite. Las pruebas de PostgreSQL real y concurrencia siguen su plan separado. Los runners necesitan acceso a los registros de dependencias y a los recursos de compilación; la disponibilidad remota forma parte del control. Se mantienen pendientes la inspección humana, QA de T09, las auditorías externas que requieran autorización y la verificación del flujo tras una integración.
