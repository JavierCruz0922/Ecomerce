<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
# Instrucciones adicionales del proyecto Ecomerce

## Prioridad de las instrucciones

Las reglas de este proyecto, las de `docs/condiciones_y_reglas_del_proyecto.md`, `docs/PLAN_PRUEBAS.md` y la [instrucción permanente de pruebas](.github/skills/testing-best-practices/INSTRUCCIONES_AGENTE_PRUEBAS_APROBACION_PR_MR.md) tienen prioridad sobre las pautas generales de Laravel Boost del bloque anterior cuando entren en conflicto. En particular:

- La documentación técnica y las evidencias de pruebas exigidas por el proyecto (sección 4 y `docs/PR-<numero>-MR-<numero>/`) se crean aunque Boost indique crear documentación solo a petición.
- Para verificar el formato en una revisión o evidencia, usa `vendor/bin/pint --test`. Aplica `vendor/bin/pint --dirty --format agent` solo sobre archivos PHP que hayas modificado en tu tarea.
- Los cambios de dependencias, commits, push e integraciones siguen requiriendo autorización según las secciones 3 y 7.

Si Boost regenera este archivo, conserva esta sección y las instrucciones del proyecto a continuación del bloque `laravel-boost-guidelines`.


## 1. Documentación en Obsidian

La bóveda de Obsidian está ubicada en:

`docs/`

El documento principal de requisitos es:

`docs/condiciones_y_reglas_del_proyecto.md`

Antes de implementar funcionalidades, consultar este documento y respetar sus requisitos.

## 2. Arquitectura tecnológica

- Backend: Laravel y PHP.
- Frontend: Blade y Tailwind CSS.
- Base de datos final: PostgreSQL.
- Base de datos para pruebas iniciales: SQLite.
- Control de versiones: Git y GitHub.
- Documentación técnica: Obsidian y Markdown.

## 3. Reglas de desarrollo

1. Analizar los requisitos antes de modificar el código.
2. Respetar las convenciones de Laravel.
3. Implementar funcionalidades de manera modular.
4. Incorporar validaciones y controles de seguridad.
5. Crear o ampliar pruebas automatizadas para cada cambio funcional, incluidos los casos de regresión que correspondan. Documentar en cada PR y en su evidencia qué pruebas deben ejecutarse, sus comandos, los resultados esperados y los obtenidos. Para cambios exclusivamente documentales, registrar los controles aplicables y justificar por qué no se agregan pruebas automatizadas.
6. No modificar los requisitos sin autorización.
7. No ejecutar migraciones destructivas sin autorización.
8. No modificar credenciales ni archivos de configuración sensibles sin autorización.

### Navegación progresiva

Al terminar y probar un módulo visible, incorpora su ruta nombrada al componente Blade de navegación principal cuando corresponda. Verifica el acceso desde Inicio, el estado activo, el foco por teclado y la presentación móvil. Muestra las rutas privadas según sus permisos y la demo de Livewire solo en `local` y `testing`. Las funciones futuras se incorporan cuando sean operativas. Agrega las pruebas de navegación aplicables y registra el módulo, su ruta y los resultados en el PR y la evidencia TSP.

## 4. Documentación automática

Después de cada cambio relevante:

- Actualizar la documentación técnica correspondiente.
- Documentar las decisiones de arquitectura.
- Registrar los cambios realizados en la base de datos.
- Documentar los errores importantes y sus soluciones.
- Mantener los documentos Markdown compatibles con Obsidian.

## 5. Organización de documentación

- `docs/Ecomerce/01-Arquitectura/`
- `docs/Ecomerce/02-Base-de-Datos/`
- `docs/Ecomerce/03-Desarrollo/`
- `docs/Ecomerce/04-Decisiones/`
- `docs/Ecomerce/05-Pruebas/`
- `docs/Ecomerce/06-Errores/`

## 6. Funcionalidades obligatorias

El sistema debe implementar:

1. Registro e inicio de sesión.
2. Catálogo de productos.
3. Búsqueda básica y avanzada.
4. Visualización de productos con imágenes y disponibilidad.
5. Carrito de compras.
6. Validación estricta de inventario.
7. Panel de administración de productos.
8. Inicialización de la base de datos con al menos 20 productos.

## 7. Control de versiones

- Trabajar mediante ramas de desarrollo.
- Utilizar Pull Requests para integrar cambios.
- Realizar revisión cruzada antes de integrar a la rama principal.
- No realizar commits ni push sin autorización.
- No publicar archivos `.env`, credenciales o información sensible.

## 8. Metodología

Aplicar la metodología TSP definida en el documento principal de requisitos.

Respetar los roles del equipo, los entregables y el cronograma del proyecto.

## 9. Sincronización, inspección e integración

- GitLab es la fuente oficial de tareas, riesgos, defectos, tiempos e integración canónica.
- GitHub recibe `main` mediante Push Mirroring desde GitLab. No fusionar ni publicar `main` de forma independiente en ambas plataformas.
- No usar `git push --force`, `git push --mirror`, `git reset --hard` ni `git clean -fd`.
- Conservar el historial y todas las ramas históricas e independientes. No ejecutar conciliaciones repetidas una vez completado el MR inicial.
- Cada integrante usa una rama individual por tarea y plataforma:
  - GitHub: `github/usuario/issue-N-descripcion`
  - GitLab: `gitlab/usuario/issue-N-descripcion`
- Las ramas equivalentes deben apuntar al mismo commit de trabajo. No compartir una rama de desarrollo entre integrantes.
- Crear PR en GitHub y MR en GitLab únicamente con la plantilla correspondiente y con el mismo alcance revisable.
- Solicitar formalmente dos inspectores independientes. No atribuir aprobaciones retroactivas ni reemplazar inspecciones humanas.
- Registrar defectos, tiempos e inspecciones en GitLab y conservar los comentarios de línea en la plataforma correspondiente.
- Integrar en GitLab después de pruebas y aprobaciones. GitHub se actualiza por mirror y no se vuelve a fusionar `main` en GitHub.
- Mantener una tarea abierta mientras falten criterios, sincronización, inspecciones o aprobaciones.
- Usar `Related to #IID` para trabajo parcial o dependiente del mirror. Usar `Closes #IID` únicamente con IID real, evidencia completa y autorización.
- No inferir el IID de una tarea por el número de PR, el ID académico o el título. Verificar siempre la entidad real.

### Procedimiento permanente del agente de pruebas

Para ejecutar pruebas, preparar evidencias o tramitar inspecciones de PR/MR, sigue la [instrucción permanente de pruebas, reproducción y aprobación](.github/skills/testing-best-practices/INSTRUCCIONES_AGENTE_PRUEBAS_APROBACION_PR_MR.md) y el [plan de pruebas](docs/PLAN_PRUEBAS.md).

Versiona la guía de réplica, los resultados, los modelos de revisión y el índice en `docs/PR-<numero>-MR-<numero>/`. Registra la base, el SHA funcional probado, los SHA finales y el SHA que revisó cada inspector. Vincula una sola ejecución a ambas solicitudes y a la tarea GitLab. La evidencia del agente acredita la ejecución técnica. Cada inspector registra su reproducción y decisión sobre el SHA que revisó.

Aplica la validación humana histórica dispuesta por el responsable únicamente cuando se compruebe la fusión. Registra por separado las aprobaciones formales observadas. Para nuevos cambios, conserva las inspecciones humanas, la autorización de integración y el cierre según los criterios de la tarea.
