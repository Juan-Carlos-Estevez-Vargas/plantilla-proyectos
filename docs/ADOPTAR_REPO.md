# Adoptar un repo existente

Pasos para llevar a la plantilla un proyecto que ya tiene código e historial.
El orden importa: primero se contiene lo que ya está expuesto y después se
mejora.

```mermaid
flowchart LR
  A["1. Contener<br/>secretos y datos"] --> B["2. Base<br/>de la plantilla"]
  B --> C["3. Diagnóstico<br/>por sección"]
  C --> D["4. Arreglar P0<br/>un PR por bloque"]
  D --> E["5. P1 y P2<br/>docs y release"]
```

## 1. Contener

- Busca secretos en los archivos y en todo el historial:
  `node scripts/check-secrets.mjs --history`.
- Cada clave encontrada se **rota o se borra en su servicio** el mismo día.
  Quitarla del código no basta: sigue en el historial y, si el repo es
  público, ya la pudo copiar cualquiera.
- Busca datos personales en dumps de base de datos, semillas y capturas.
  Reemplázalos por datos falsos.
- Si hay que limpiar el historial, usa
  [`git filter-repo`](https://github.com/newren/git-filter-repo). Reescribe
  la historia: avisa a quien tenga una copia y vuelve a clonar.

## 2. Base de la plantilla

En un PR propio, sin tocar la lógica de la app:

- `.gitignore`, `.gitattributes`, `.editorconfig`, `.env.example`.
- LICENSE, SECURITY.md, CONTRIBUTING.md, plantillas de PR e issues.
- `.github/` con CI, CodeQL (o Semgrep en PHP), Scorecard y Dependabot.
- Si el código no pasa el linter, **no lo desactives**: genera una base de
  errores conocidos (por ejemplo `phpstan --generate-baseline` o
  `eslint --suppress-all`) y achícala en cada PR.

## 3. Diagnóstico

Recorre cada sección del plan general y marca cada punto como ✅, 🟡, ❌ o ➖
con su evidencia (archivo y línea). Clasifica el proyecto en su nivel (A, B,
C o D) y guarda el resultado en
[SEGURIDAD_OWASP.md](SEGURIDAD_OWASP.md) y en un ADR.

## 4. Arreglar los P0

- Una rama y un PR por bloque: secretos, contraseñas, consultas, sesión,
  control de acceso, CSRF, escape de salida.
- Cada arreglo trae su prueba, para que el problema no vuelva.
- Si una reescritura es más barata que arreglar, mueve el código viejo a
  `legacy/` como referencia, deja ahí un README que diga qué reemplaza a
  cada archivo y bórralo cuando el reemplazo esté completo.
- Si el esquema de base de datos no coincide con el código, reconstrúyelo
  como migraciones versionadas antes de tocar la lógica.

## 5. P1, P2 y cierre

Docs, diagramas, despliegue con vuelta atrás, legal si hay datos personales,
y el primer release `v1.0.0`.
