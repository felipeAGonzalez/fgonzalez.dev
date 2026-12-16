# Imágenes de proyectos

Los recursos de este directorio se procesan mediante Vite y se sirven con nombre versionado en
producción.

## Especificaciones

- Formato de presentación: WebP.
- Dimensiones: 960 × 600 px (relación 16:10).
- Los logos se mantienen centrados y sin deformación sobre una superficie del sistema visual.
- Las cards usan carga diferida y dimensiones explícitas para evitar saltos de layout.

## Fuentes

- cmg.webp: derivado optimizado de public/logos/CMG.png del repositorio público
  felipeAGonzalez/cmg.
- pamedic.webp: derivado optimizado de public/logos/pamedic.png del repositorio público
  felipeAGonzalez/pamedic.

SIAN/Pretyre y Proyectos personales conservan un placeholder hasta contar con recursos visuales
oficiales.

## Capturas de pantalla

Cada proyecto puede declarar sus capturas en `config/portfolio.php` mediante el arreglo
`screenshots`. Una captura admite `image`, `alt`, `title`, `description`, `width` y `height`; la
galería no se renderiza mientras el arreglo esté vacío.

Estructura prevista, sin nombres de archivo definidos todavía:

- Pamedic: 2 capturas.
- CMG Hospitalización: 3 o 4 capturas.
- CMG Almacén Clínico: 3 o 4 capturas.

Las capturas deben utilizar datos de prueba o estar anonimizadas antes de incorporarse. La Home
mantiene una sola imagen representativa por proyecto; las capturas adicionales se muestran
únicamente en la página detallada.
