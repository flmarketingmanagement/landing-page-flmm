# Contexto para Claude Code

## Marca
- Colores: carbón `#303030`, rosa `#ff78a8` (solo acentos), fondo hueso `#F4F2EE`.
- Tipografía: Geist (texto y títulos), Geist Mono (etiquetas y datos).
- Logo: firma manuscrita (versión 2027). Originales en `assets/brand/logo-2027-{charcoal,pink,white}.svg`; en el theme la máscara es `assets/brand/firma-2027.svg` (se colorea con CSS y va dentro de un círculo). Favicon y logo de Rank Math: `inc/migrate/media/flmm-site-icon-2027.png` (paso 3b de la migración).
- Estilo: sobrio y neutro. Sin gradientes llamativos ni cursivas de colores.

## Reglas de contenido
- Idiomas: EN por defecto, ES alternativo. Todo texto visible debe existir en ambos.
- Español neutro (no rioplatense). Nunca usar raya larga (—).
- No inventar datos: años de experiencia, certificaciones o métricas solo si están confirmados.
- Años de experiencia del equipo: se muestran a todos o a ninguno (hoy: a ninguno).

## SEO / AEO
- Cada página: un H1 con la palabra clave, primer párrafo de 40 a 60 palabras que responde "qué es".
- FAQ con respuestas de 40 a 60 palabras, títulos H2 con la palabra clave.
- Datos estructurados JSON-LD: Organization, Service, BreadcrumbList, FAQPage, BlogPosting según el tipo.
- Title de hasta 60 caracteres, meta description de 140 a 160.

## Decisiones tomadas
- Hero: "Marketing changed. So did we." / "El marketing cambió. Nosotros también."
- Contacto: formulario corto + "Envíame un mail" + Marky Digital (agente, t.me/marky_digital_bot?start=web). Telegram personal (t.me/aleloveeee) queda en el footer. Email: hello@flmarketingmanagement.com.
- El chat de n8n que se inyecta en el sitio lo agregó el dueño: se mantiene.
- Equipo en carrusel. Felipe Ríos Barraza figura como advisor.
- Autores del blog: SEO y AEO (categoría `aeo`) a nombre de Daniel Mansutti; el resto, Alejandro Lovera. Lo aplica la migración (`flmm_mig_author_for()`) y el endpoint del bot de noticias. Daniel es un usuario local sin rol (no tiene cuenta de WordPress.com). Su foto: subir `author-daniel` a `inc/migrate/media`.
- Las URLs de servicios existentes se mantienen para no perder posicionamiento.
- Descargables (lead magnets): se definen en `inc/lead-magnet.php` (`flmm_lead_magnets()`); la tarjeta de descarga se activa por post en `flmm_lead_magnet_posts()` (slug del post => clave). El informe Tendencias 2027 se escribe en `src/reports/trends_2027_content.py` y se genera con `python3 src/reports/build_trends_2027.py && node src/reports/build_trends_2027.js` (PDF a `inc/migrate/media`). Si cambia el PDF, usar un nombre de archivo nuevo. Leads: n8n "FLMM · Leads descargables" → Supabase `flmm_descargas`.

## Sitio y entornos
- Producción: flmarketingmanagement.com (blog ID 226031076). Staging: staging-a94a-flmarketingmanagement.wpcomstaging.com (blog ID 257600917).
- Trabajar siempre en staging; producción solo con aprobación explícita.
- Plugins relevantes: Rank Math (SEO), GTM4WP (carga GTM-N3SW2MJ4), Jetpack (formularios), WPCode (fragmento 1656 "Telegram").
- Informes: docs/fase-0-auditoria.md, docs/fases-3-7.md, docs/fase-8-lanzamiento.md. Pendientes: docs/pendientes.md.
- Ramas: `staging` despliega solo al sitio de staging; `main` despliega solo a producción al fusionar un PR. Trabajar en ramas y abrir PR a `main`.
- Migración automática: cada versión nueva del theme (subir `Version` en style.css y `FLMM_VERSION`) ejecuta todos los pasos por WP-Cron al desplegar. El contenido de las páginas que crea la migración se reescribe desde el código: editarlo en el repo, no en WordPress. Se desactiva con el filtro `flmm_auto_migrate`.
- Artículos nuevos del blog: se escriben en `src/blog_posts.py` (valida largos y raya larga) y se exportan a `inc/migrate/blog-posts.json`. La migración los crea en EN y ES y los programa según `publish_gmt`; los ya publicados conservan estado y fecha.
- SEO de servicios (palabra clave de Rank Math, título, descripción, entrada, H2, guía y referencia): `src/services_seo_*.py`, validar con `python3 src/check_services_seo.py` y exportar con `python3 src/export_content.py` (copiar `src/content.json` a `inc/migrate/content.json`).
- Imágenes de la migración: si se reemplaza una, usar un nombre de archivo nuevo (la migración no vuelve a subir un archivo con el mismo nombre).

## Privacidad
- Auditorías de privacidad y cookies: usar la skill `.claude/skills/privacy-compliance` (escáner `scripts/scan_consent.js`). Última auditoría: `docs/auditoria-privacidad-2026-09.md`.
- La política de privacidad se genera desde `inc/migrate/data.php` (`privacy-policy`); la de cookies la genera Complianz (se ajusta en su asistente).

## Theme flmm-studio
- Textos visibles del theme: usar `flmm__( 'Texto en inglés' )` y agregar la traducción en `inc/i18n.php`.
- Secciones nuevas: agregar un constructor en `inc/patterns.php` (recibe idioma y datos) y registrarlo en `flmm_pattern_list()`.
- Al subir imágenes, usar nombres que no coincidan con slugs de páginas (por ejemplo `consulting-illustration.webp`): un adjunto con el slug `consulting` le quita la URL a la página.
- URLs en español: slugs propios (Polylang gratis no comparte slugs). Mapa en `inc/migrate/data.php` (`flmm_mig_es_slugs()`).
- Polylang 3.7+ guarda sus opciones al final de la petición: cambiarlas con `PLL()->options->set()`, no con `update_option()`.
- El theme no declara `title-tag`: el título lo pone la plantilla de bloques con el filtro de Rank Math (si no, sale duplicado).
- Schema: Rank Math emite Organization, WebSite, WebPage, BreadcrumbList, BlogPosting y Person; el theme solo Service y FAQPage.
