# Cambios

Historial de la plantilla. Sigue [SemVer](https://semver.org/lang/es/) y
[Conventional Commits](https://www.conventionalcommits.org/es/); las notas
completas de cada versión están en los
[releases](https://github.com/Juan-Carlos-Estevez-Vargas/plantilla-proyectos/releases).

Al crear un proyecto, `scripts/iniciar-proyecto.mjs` reemplaza este archivo
por uno vacío.

## [Sin publicar]

### Novedades

- `docs/RENDIMIENTO.md`: diseño adaptable desde 320 px, PWA y velocidad, con
  cómo revisarlo con Playwright.
- `extras/php/`: `php.ini` con OPcache, Apache con compresión y caché,
  `entrypoint.sh`, middleware de cabeceras, límites de peticiones y URL de
  archivos con versión para Laravel.
- Seguridad: cómo cumplir rate limiting, Argon2id, cifrado en la base, rotación
  de llaves y cookie `__Host-`.
- `dependabot-auto-merge.yml`: fusiona con squash los PR de Dependabot cuando
  el flujo `CI` de ese PR pasa. Comprueba autor y SHA probado, solo fusiona lo
  que Dependabot marca como menor o de parche (las imágenes de Docker no traen
  ese dato y se revisan a mano) y no ejecuta código del PR.
- CI para Java: versión fijada con `setup-java` (21, caché de Maven o
  Gradle) y `./mvnw verify` cuando el proyecto trae el Maven Wrapper.
- CodeQL con `build-mode: none`, para analizar Java sin compilar.
- `extras/java/`: fragmentos de `pom.xml` (Spotless, `-Werror`, JaCoCo con
  mínimo de 70 %, Flyway), `application.yml` seguro y una configuración de
  Spring Security 7 con CSRF, CSP, HSTS y HTTPS en producción.
- `docs/SEGURIDAD_OWASP.md`: puntos nuevos de autorización por dueño (IDOR),
  inyección en CSV exportado y redirecciones solo internas.

- CI para PHP: versión fijada con `setup-php`, `composer validate`, formato
  (Pint o PHP-CS-Fixer), PHPStan y Pest con cobertura mínima de 70 %.
- Semgrep en CI para proyectos PHP, porque CodeQL no analiza PHP.
- `extras/php/`: PHPStan, Pint, PHPUnit, scripts de Composer y lo mínimo de
  seguridad en PHP.
- `docs/ADOPTAR_REPO.md`: pasos para llevar a la plantilla un repo que ya
  tiene código, empezando por contener secretos y datos personales.
- `docs/SEGURIDAD_OWASP.md`: puntos nuevos de CSRF, control de acceso por
  ruta, recuperación de cuenta, errores sin detalles internos, cabeceras y
  auditoría.
- `.gitignore` con las cachés de PHP; Dependabot con la línea de Docker.
- Dependabot con `cooldown` de 7 días y `.npmrc` con `min-release-age=7`:
  no se instalan versiones recién publicadas (Semgrep lo exige).

## [1.1.0] - 2026-11-05

### Novedades

- `scripts/iniciar-proyecto.mjs`: deja listo un repo nuevo en un solo comando
  (nombre en todos los archivos, README del proyecto, CHANGELOG limpio).
- `scripts/check-links.mjs` en CI: falla si un enlace o ancla interna de la
  documentación está rota.
- Pruebas de los scripts con `node --test`, también en CI.
- Release automático al subir un tag `vX.Y.Z`, con notas agrupadas
  (`.github/release.yml`).
- README propio de la plantilla; el del proyecto pasa a `.plantilla/README.md`.
- Código de conducta, CODEOWNERS, `.gitattributes`, extensiones recomendadas
  de VS Code y carpeta de decisiones (`docs/adr/`).
- Diagramas nuevos: uso de la plantilla y versiones; el de CI se actualiza.

## [1.0.0] - 2026-11-04

### Novedades

- Base de proyectos: README, LICENSE, SECURITY, CONTRIBUTING, plantillas de
  PR e issues, Dependabot, `.editorconfig` y `.env.example`.
- CI que detecta el stack, buscador de secretos sobre archivos e historial,
  CodeQL y OpenSSF Scorecard (se saltan en repos privados).
- Guía de idiomas y base de i18n para React + TypeScript.
- Ko-fi y botón Sponsor (`FUNDING.yml`).

[1.1.0]: https://github.com/Juan-Carlos-Estevez-Vargas/plantilla-proyectos/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/Juan-Carlos-Estevez-Vargas/plantilla-proyectos/releases/tag/v1.0.0
