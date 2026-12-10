# Base de calidad y seguridad para Java / Spring Boot

Archivos para copiar en un proyecto Spring Boot 4 con Java 21 (Maven). Con
ellos el CI de la plantilla corre formato, compilación estricta, pruebas con
cobertura mínima y CodeQL sin más cambios. La referencia completa ya aplicada
es [Agenda-Virtual-Contactos-Spring-Boot](https://github.com/Juan-Carlos-Estevez-Vargas/Agenda-Virtual-Contactos-Spring-Boot).

| Archivo | Para qué |
| --- | --- |
| [`pom-fragmentos.xml`](pom-fragmentos.xml) | Spotless, `-Werror`, JaCoCo con mínimo de 70 %, Flyway y starters de prueba |
| [`application.yml`](application.yml) | Cookies, sesión, errores sin trazas, actuator mínimo y perfiles `dev` / `prod` |
| [`SeguridadConfig.java`](SeguridadConfig.java) | Spring Security 7: rutas públicas, CSRF, CSP, HSTS, cabeceras y HTTPS en producción |

## Pasos

1. Fija Java en `pom.xml` (`<java.version>21</java.version>`) y usa la misma
   versión en `.github/workflows/ci.yml` (`java-version`).
2. Usa el Maven Wrapper (`mvn wrapper:wrapper`): el CI corre `./mvnw` si existe.
3. Pega los fragmentos de `pom-fragmentos.xml`, copia `application.yml` a
   `src/main/resources` y `SeguridadConfig.java` a tu paquete de seguridad.
4. Activa Maven en `.github/dependabot.yml` y pon `java-kotlin` en
   `.github/workflows/codeql.yml` (con `build-mode: none` no hace falta compilar).
5. Corre `./mvnw spotless:apply verify` antes de cada PR.

## Lo mínimo de seguridad en Spring

| Riesgo | Cómo |
| --- | --- |
| Datos de otra persona (IDOR) | Ninguna consulta por id solo: `findByIdAndUsuarioId(id, idDeLaSesion)`. Lo ajeno responde 404. Una prueba por ruta que la intenta con otra cuenta |
| Manipulación de campos | Formularios con DTO propios; nunca enlazar una entidad. Dueño, rol y fechas los pone el servidor |
| Inyección SQL | Spring Data JPA o `@Query` con parámetros; en `LIKE`, escapar `%` y `_` con un carácter que no sea `\` (MySQL lo interpreta) |
| XSS | Thymeleaf con `th:text`; nunca `th:utext` con texto del usuario |
| CSRF | Activo (es el valor por defecto); borrar, editar y salir solo por `POST` |
| Contraseñas | `PasswordEncoderFactories.createDelegatingPasswordEncoder()` (bcrypt), mínimo 8 caracteres; no imprimir el hash en ninguna vista |
| Sesión | Cookie `HttpOnly`, `SameSite=Lax`, `Secure` en producción; nuevo id al iniciar sesión |
| Fuerza bruta | Bloqueo temporal por usuario e IP tras varios fallos (`AbstractAuthenticationFailureEvent`) |
| Cabeceras | CSP solo `'self'` (sin CDN ni scripts en línea), HSTS, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy` |
| Errores | `server.error.include-stacktrace: never`; página `error.html` propia |
| Esquema | Flyway con migraciones versionadas; `ddl-auto: none` (y `validate` en pruebas) |
| Exportar CSV | Anteponer `'` a celdas que empiezan con `= + - @` para evitar inyección de fórmulas |
| Redirecciones | Solo a rutas internas (`/...`, nunca `//...` ni URLs completas) |
