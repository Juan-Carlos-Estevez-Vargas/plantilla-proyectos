# Dispositivos y velocidad

Toda app debe funcionar desde un celular de 320 px hasta un escritorio, y cargar
rápido en una conexión móvil. Llena esta tabla con lo que hace tu proyecto.

## Todos los dispositivos

| Punto | P | Cómo | Estado |
| --- | --- | --- | --- |
| `<meta name="viewport" content="width=device-width, initial-scale=1">` | P0 | En el layout | ❌ |
| Nada se sale del ancho a 320 px | P0 | Tablas dentro de un recuadro con `overflow-x: auto` y `tabindex="0"`; `min-width: 0` en hijos de grid y en `fieldset`; `max-width: 100%` en imágenes y campos | ❌ |
| Menú en celular | P1 | Botón con `aria-expanded` que despliega el menú; sin JavaScript el menú se ve completo | ❌ |
| Objetivos táctiles de 44 px | P1 | `@media (pointer: coarse)` con `min-height: 2.75rem` en botones y campos | ❌ |
| Formularios en una columna en celular | P1 | Grid que pasa a `1fr` bajo 48 rem | ❌ |
| Modo oscuro | P2 | `prefers-color-scheme` | ❌ |
| Instalable (PWA) | P2 | `manifest.webmanifest` con íconos de 192 y 512 px y `theme-color` | ❌ |
| Movimiento reducido | P1 | `prefers-reduced-motion` | ❌ |

### Cómo revisarlo

Con Playwright, abre cada pantalla a 320, 375, 768 y 1280 px y falla si
`document.documentElement.scrollWidth > innerWidth`. Repite en los perfiles
`iPhone SE`, `Pixel 7` e `iPad Mini` de `playwright.devices`.

## Velocidad

| Punto | P | Cómo | Estado |
| --- | --- | --- | --- |
| Lighthouse móvil | P1 | Rendimiento ≥ 90, accesibilidad ≥ 95 | ❌ |
| Archivos con huella y caché larga | P1 | `app.css?v=<fecha>` o nombre con hash, `Cache-Control: public, max-age=31536000, immutable`; HTML sin caché | ❌ |
| Compresión | P1 | gzip o brotli en el servidor | ❌ |
| Poco JavaScript | P1 | Sin frameworks si no hacen falta; `defer` en los scripts | ❌ |
| Imágenes | P1 | WebP o AVIF, `width` y `height`, `loading="lazy"` fuera de la primera pantalla | ❌ |
| Consultas | P1 | Sin N+1 (que las pruebas lo detecten), índices en las búsquedas frecuentes, listas paginadas | ❌ |
| Caché del lenguaje | P1 | OPcache en PHP, build de producción en JS, JIT donde aplique | ❌ |

En PHP, los archivos listos están en [`extras/php/`](../extras/php/README.md).
