# Seguridad

Estado de cada punto del plan general. Leyenda: ✅ cumplido · 🟡 parcial · ❌ pendiente · ➖ no aplica.

| Punto | Estado | Cómo se cumple | Prueba |
| --- | --- | --- | --- |
| Ocultar API keys | ❌ | | |
| Eliminar secretos de git | 🟡 | `scripts/check-secrets.mjs --history` en CI | CI |
| Row level security / autorización por fila | ❌ | | |
| Encriptar datos sensibles | ❌ | | |
| Bloquear manipulación de campos | ❌ | | |
| Proteger sesión y cookies | ❌ | | |
| Hashear contraseñas | ❌ | | |
| Rate limiting | ❌ | | |
| Protección contra bots | ❌ | | |
| Parametrizar queries | ❌ | | |
| Tokens CSRF en formularios | ❌ | | |
| Control de acceso en cada ruta | ❌ | | |
| Recuperación de cuenta segura | ❌ | | |
| Errores sin detalles internos | ❌ | | |
| Validar inputs | ❌ | | |
| Sanitizar contenido | ❌ | | |
| Restringir archivos | ❌ | | |
| Forzar HTTPS | ❌ | | |
| Cabeceras de seguridad | ❌ | | |
| Auditoría de acciones de administración | ❌ | | |
| Escanear dependencias | 🟡 | Dependabot + auditoría en CI | CI |
| Análisis de código | ✅ | CodeQL en cada PR y cada semana; en PHP, Semgrep en CI (CodeQL no lo soporta) | `codeql.yml`, `ci.yml` |
| Puntaje de prácticas del repo | ✅ | OpenSSF Scorecard | `scorecard.yml` |
| Mínimo privilegio en CI | ✅ | `permissions: contents: read` por defecto; escritura solo en el job que la necesita | `.github/workflows/` |
| Acciones fijadas por SHA | ✅ | `uses: accion@<sha> # vX`, al día con Dependabot | `.github/workflows/` |
| Revisión obligatoria | 🟡 | CODEOWNERS pide revisión; falta la regla de rama protegida | `.github/CODEOWNERS` |

## Lo que se activa a mano

- GitHub → Settings → Code security: Secret scanning, Push protection, Dependabot alerts, Private vulnerability reporting.
- GitHub → Settings → Rules: rama principal protegida (PR obligatorio, CI en verde, sin force push).
- 2FA en GitHub y en cada proveedor.

## Cómo cumplir los puntos más pedidos

- **Rate limiting:** por cuenta e IP en el acceso; por persona (o IP) en toda la
  app; más estricto en escrituras y descargas; respuesta 429 con `Retry-After`.
- **Hashear contraseñas:** Argon2id (64 MB, 4 pasadas) y volver a cifrar al
  entrar si cambia el costo.
- **Encriptar datos sensibles:** cifrar en la base lo que no se busca
  (teléfono, dirección, observaciones), HMAC para IP, TLS hacia la base, copias
  cifradas y una forma documentada de rotar la llave.
- **Proteger sesión:** cookie `__Host-` en producción y `Cache-Control: no-store`
  en páginas con sesión.
- **Cabeceras:** además de CSP y HSTS, `Cross-Origin-Opener-Policy`,
  `Cross-Origin-Resource-Policy` y `X-Permitted-Cross-Domain-Policies`.

En PHP hay archivos listos en [`extras/php/`](../extras/php/README.md).

## Qué significa cada punto nuevo

- **Tokens CSRF**: todo formulario que cambia datos lleva un token de la sesión y el servidor lo revisa. Borrar o editar nunca va por GET.
- **Control de acceso en cada ruta**: un middleware revisa sesión y rol antes de cada página o endpoint; abrir una URL directa no salta el login.
- **Recuperación de cuenta segura**: enlace por correo con token aleatorio, de un solo uso y con expiración. Nada de preguntas de seguridad.
- **Errores sin detalles internos**: la persona ve un mensaje claro; la traza va al log. Nunca `die($e->getMessage())` ni modo debug en producción.
