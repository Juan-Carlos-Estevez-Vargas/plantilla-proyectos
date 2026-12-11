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
| [`php.ini`](php.ini) | Producción: sin versión expuesta, sesión segura y OPcache |
| [`apache-security.conf`](apache-security.conf) | Apache: sin versión, sin archivos ocultos, compresión y caché de un año para archivos con versión |
| [`entrypoint.sh`](entrypoint.sh) | Docker con Laravel: `php artisan optimize` al arrancar en producción |
| [`laravel/SecurityHeaders.php`](laravel/SecurityHeaders.php) | Middleware de cabeceras: CSP sin código en línea, COOP, CORP, `no-store` con sesión, HSTS |
| [`laravel/rate-limits.php`](laravel/rate-limits.php) y [`laravel/limits.php`](laravel/limits.php) | Límites de peticiones: acceso, toda la app, escrituras y descargas |
| [`laravel/Asset.php`](laravel/Asset.php) | URL de CSS y JS con `?v=fecha` para guardarlos un año en caché |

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
| Contraseñas | Argon2id: `password_hash($p, PASSWORD_ARGON2ID)` o `HASH_DRIVER=argon2id` en Laravel; `password_verify()` y `password_needs_rehash()` para subir el costo al entrar |
| Sesión | `session.cookie_httponly=1`, `session.cookie_secure=1`, `session.cookie_samesite=Lax`, `session.use_strict_mode=1`; `session_regenerate_id(true)` al iniciar sesión |
| Control de acceso | Un front controller o middleware que revisa sesión y rol antes de cada ruta |
| Secretos | Variables de entorno (`.env` fuera de git, `.env.example` documentado) |
| Errores | `display_errors=0` en producción; mensajes claros a la persona y la traza al log |
| Cabeceras | CSP, HSTS, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy` |
| Archivos | Validar tipo real y tamaño, nombre generado por el servidor, guardar fuera de la carpeta pública |
| Límites de peticiones | Por cuenta e IP en el acceso; por persona en toda la app; más estricto en escrituras y descargas; respuesta 429 con `Retry-After` |
| Cifrado en la base | Lo que no se busca (teléfono, dirección, observaciones) con el cast `encrypted` de Laravel o `sodium_crypto_secretbox`; la IP solo con HMAC |
| Rotación de llaves | `APP_PREVIOUS_KEYS` en Laravel para leer lo viejo, un comando que vuelve a guardar lo cifrado y luego quitar la llave vieja |
| Páginas con datos personales | `Cache-Control: no-store` cuando hay sesión (equipos compartidos, botón Atrás) |
| Cookie de sesión | Prefijo `__Host-` en producción: solo HTTPS, ruta `/` y sin dominio |

## Velocidad en PHP

| Punto | Cómo |
| --- | --- |
| OPcache | Activo y sin `validate_timestamps` en contenedores que se reconstruyen en cada versión ([`php.ini`](php.ini)) |
| Cachés del framework | `php artisan optimize` al arrancar ([`entrypoint.sh`](entrypoint.sh)) |
| Consultas N+1 | `Model::preventLazyLoading(! app()->isProduction())` para que las pruebas fallen con una N+1 |
| Archivos estáticos | URL con versión y caché de un año; compresión en el servidor web ([`apache-security.conf`](apache-security.conf)) |
| Datos repetidos | Leer una vez por petición lo que se consulta muchas veces (roles, configuración) |

## Revisar la imagen en CI

Además de construirla, arráncala y revisa que responda, que traiga las
cabeceras y que no sirva archivos ocultos:

```yaml
- name: La imagen arranca con cabeceras seguras
  run: |
    docker run -d --name app -p 8080:80 -e APP_ENV=production -e APP_KEY="base64:$(openssl rand -base64 32)" mi-app:ci
    for i in $(seq 1 30); do curl -fsS http://localhost:8080/up >/dev/null && break || sleep 1; done
    curl -sSI http://localhost:8080/ | grep -qi '^content-security-policy:'
    test "$(curl -s -o /dev/null -w '%{http_code}' http://localhost:8080/.env)" != "200"
```
