# Base de calidad y seguridad para PHP

Archivos para copiar en la raíz de un proyecto PHP (con o sin Laravel). Con
ellos el CI de la plantilla corre formato, PHPStan, pruebas con cobertura
mínima y Semgrep sin más cambios.

| Archivo | Para qué |
| --- | --- |
| [`composer.scripts.json`](composer.scripts.json) | Dependencias de desarrollo y scripts para pegar en `composer.json` |
| [`phpstan.neon.dist`](phpstan.neon.dist) | Análisis estático en nivel 8 |
| [`pint.json`](pint.json) | Formato PSR-12 con Laravel Pint |
| [`phpunit.xml.dist`](phpunit.xml.dist) | Pruebas y cobertura de `src/` o `app/` |

## Pasos

1. Fija la versión de PHP en `composer.json` (`"require": {"php": "^8.4"}`)
   y usa la misma en `.github/workflows/ci.yml` (`php-version`).
2. Copia los archivos de esta carpeta a la raíz y mezcla
   `composer.scripts.json` con tu `composer.json`.
3. Activa Composer en `.github/dependabot.yml`.
4. Corre `composer check` antes de cada PR: formato, tipos y pruebas.

En un proyecto Laravel cambia `src` por `app` en `phpstan.neon.dist` y
`phpunit.xml.dist`, y agrega `larastan/larastan` para que PHPStan entienda
el framework.

## Lo mínimo de seguridad en PHP

| Riesgo | Cómo |
| --- | --- |
| Inyección SQL | PDO con `prepare()` y parámetros, o el ORM. Nunca variables dentro del texto SQL |
| XSS | Escapar toda salida con `htmlspecialchars($v, ENT_QUOTES, 'UTF-8')` o plantillas que escapan solas (Blade, Twig) |
| CSRF | Token en cada formulario que cambia datos; borrar y editar solo por POST |
| Contraseñas | `password_hash()` con `PASSWORD_ARGON2ID` o `PASSWORD_DEFAULT`, `password_verify()` y `password_needs_rehash()` |
| Sesión | `session.cookie_httponly=1`, `session.cookie_secure=1`, `session.cookie_samesite=Lax`, `session.use_strict_mode=1`; `session_regenerate_id(true)` al iniciar sesión |
| Control de acceso | Un front controller o middleware que revisa sesión y rol antes de cada ruta |
| Secretos | Variables de entorno (`.env` fuera de git, `.env.example` documentado) |
| Errores | `display_errors=0` en producción; mensajes claros a la persona y la traza al log |
| Cabeceras | CSP, HSTS, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy` |
| Archivos | Validar tipo real y tamaño, nombre generado por el servidor, guardar fuera de la carpeta pública |
