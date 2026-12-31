=== FLMM Studio ===
Contributors: flmarketingmanagement
Requires at least: 6.6
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.4.14
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme de FL Marketing Management.

== Description ==

Theme sobrio y bilingüe (EN por defecto, ES con Polylang) para flmarketingmanagement.com.
Incluye plantillas de servicio, blog con índice lateral, patrones editables en EN y ES,
bloques dinámicos para header, footer y contacto, GTM configurable y datos estructurados
que no se duplican con el plugin SEO.

Es un theme privado: no se publica en WordPress.org. Por eso registra bloques propios
(register_block_type), algo que el directorio de themes reserva a los plugins.

== Copyright ==

FLMM Studio, Copyright 2026 FL Marketing Management, LLC.
FLMM Studio is distributed under the terms of the GNU GPL v2 or later.

Geist y Geist Mono, Copyright 2024 Vercel, en colaboración con basement.studio.
Licencia SIL Open Font License 1.1 (assets/fonts/OFL.txt).

Logo, sello AMA e ilustraciones: propiedad de FL Marketing Management, LLC y de sus titulares.
No se incluyen bajo la GPL.

== Changelog ==

= 1.4.14 =
* Informe Tendencias 2027 con el logo nuevo: PDF EN y ES y portadas con nombres nuevos (-v2), que la migración sube y enlaza en la landing y el formulario.

= 1.4.13 =
* Logo nuevo (firma 2027, sin círculo de fondo): máscara SVG del encabezado, pie y contacto, logo del schema Organization, ícono del sitio (favicon) y logo de la organización en Rank Math (paso de migración 3b).

= 1.4.12 =
* Landing de Tendencias 2027: carga el título, la descripción y la palabra clave de Rank Math (el paso de SEO no incluía las landings de descargables).

= 1.4.11 =
* Descargables con formulario: informe Tendencias de marketing 2027 (PDF EN y ES), landing /marketing-trends-2027/ y /es/tendencias-de-marketing-2027/, bloque flmm/lead-magnet, endpoint flmm/v1/lead-magnet (n8n: guarda en Supabase, manda el link por email y avisa por Telegram) y tarjeta de descarga en los posts de flmm_lead_magnet_posts(). Política de privacidad actualizada.

= 1.4.10 =
* Daniel Mansutti: foto de autor (author-daniel) y LinkedIn en su biografía y en el schema Person.

= 1.4.9 =
* Autores del blog: los artículos de SEO y AEO (categoría "aeo") van a nombre de Daniel Mansutti y el resto de Alejandro Lovera. La migración crea a Daniel como usuario local sin rol, con cargo y biografía EN y ES; aplica a los artículos existentes, a los nuevos y a los del bot de noticias.

= 1.4.8 =
* Blog: botón de aplausos antes de la biografía del autor. Hasta 10 por sesión y artículo; el total se guarda en el post (flmm_claps) y se lee por REST (flmm/v1/claps). Evento blog_clap en el dataLayer.

= 1.4.7 =
* Amazon Ads: sección en Marketing de Performance (socios, Sponsored Ads, Amazon DSP y CTV con Paramount), Amazon Ads en "Sobre nosotros" y en la FAQ de plataformas, y el perfil del directorio en sameAs de la organización.

= 1.4.6 =
* Blog: el validador rechaza posts con frases típicas de IA (ES y EN) y pide reescribirlas con la voz de Alejandro.

= 1.4.5 =
* Autor: la cuenta "FLMM" se busca por ID (y por slug), no por login; con el login no se encontraba y seguía el logo.

= 1.4.4 =
* Autor: Alejandro Lovera usa el Gravatar de la cuenta "FLMM" (su foto); el de su cuenta de autor es el logo.

= 1.4.3 =
* Autor: si no tiene foto cargada en su perfil del theme, se usa su Gravatar (la foto de la cuenta de WordPress.com). Sin Gravatar, siguen las iniciales.

= 1.4.2 =
* Blog: todos los artículos a nombre de Alejandro Lovera. Los que creaba el bot de noticias salían con el usuario "FLMM" de la contraseña de aplicación; la migración los reasigna sin cambiar su fecha de modificación y el endpoint del bot ya crea los nuevos a su nombre. Soporte para foto de autor desde inc/migrate/media (author-alejandro).

= 1.4.1 =
* Formulario de visibilidad en IA: "Categoría o rubro" pasa a lista desplegable con rubros frecuentes y la opción "Otro", que muestra un campo para escribir. A n8n le llega igual el campo rubro (texto).

= 1.4.0 =
* Nueva página de servicio Visibilidad en IA (/ai-visibility/ y /es/visibilidad-en-ia/) con el formulario "Descubre cómo te ve ChatGPT" (endpoint flmm/v1/ai-report: POST JSON al webhook de n8n flmm-visibilidad-ia-lead, éxito solo con 200, aviso por email y campo antispam), llamado final a agendar la auditoría y bloque en la home.
* Performance marketing: ChatGPT Ads. Analítica: medición server-side. SEO + AEO y Contenido AEO enlazan a Visibilidad en IA.
* Growth hacking pasa a Growth Marketing (/growth-marketing/ y /es/estrategias-growth-marketing/, con 301 desde los slugs anteriores).
* Ajustes: webhook del reporte de IA y link de agenda.

= 1.3.6 =
* Blog desde noticias: el validador compara el slug con la keyword sin tildes (antes fallaba con keywords en español como "actualización").

= 1.3.5 =
* SEO según Search Console: Lakeland (title con marketing digital, sección de zonas del condado de Polk y FAQ de costos), /seo-aeo/ enfocado en "SEO and AEO services" y enlaces de los posts con ese texto, podcast Marketing Today con FAQ y schema PodcastSeries, y nuevo artículo pilar "What is AEO marketing" (30-nov).

= 1.3.4 =
* La categoría principal de Rank Math solo se usa si la entrada la tiene; la migración la actualiza. Quita los enlaces a categorías antiguas en las migas de pan y la etiqueta de los posts viejos.

= 1.3.3 =
* SEO: títulos propios de las categorías (EN y ES), título y descripción de la política de cookies, enlaces antiguos de los posts que redirigían, sitemap de Rank Math se regenera al publicar, sin sitemaps de Jetpack duplicados y sin el botón "Me gusta" de Jetpack.

= 1.3.2 =
* Blog desde noticias: endpoints REST (flmm/v1/news) para que n8n cree el par EN/ES en borrador, valide las reglas SEO, asigne la imagen destacada y programe o rechace el artículo.

= 1.3.1 =
* Política de privacidad actualizada (EN y ES): banner de cookies, GA4, píxeles de Meta y OpenAI, n8n, Jetpack y Telegram, bases, conservación, derechos y menores.
* Banner de cookies: 2 textos que en inglés salían en español.
* Aviso de privacidad junto al formulario de contacto (EN y ES).
* Privacidad: Jetpack Stats, pings sin cookies de Google (Consent Mode avanzado) y aviso de que el chat es automatizado.
* Artículos de métricas B2B: la cifra de G2 (2026) ahora dice lo que dice el informe.

= 1.3.0 =
* SEO on-page (Rank Math): palabra clave real por servicio, home, Florida y Lakeland; títulos, descripciones, H1, entrada y H2 con la palabra clave.
* Servicios: sección nueva de guía (unas 300 palabras) y enlace a fuente oficial en todos.
* Florida y Lakeland: sección de guía, imagen de mapa propia y texto alternativo con la palabra clave.
* Blog: palabra clave exacta en entrada, H2 y FAQ, densidad natural y referencia externa en cada artículo; artículos a las 9:00 hora de Florida todo el año.
* El texto alternativo de las imágenes se actualiza desde el código aunque el archivo ya exista.

= 1.2.9 =
* Blog: 9 artículos nuevos en EN y ES, programados cada martes del 27-oct al 22-dic de 2026 (AEO, Florida, Lakeland y plan 2027).
* Categoría nueva "Marketing local" / "Local marketing".
* Contacto: tarjeta oscura con bordes redondeados, separada del footer.

= 1.2.8 =
* Home: ilustración en el hero, en dos columnas (texto a la izquierda, imagen a la derecha; en móvil va debajo).
* Blog: imagen propia para cada uno de los 4 artículos de AEO.

= 1.2.7 =
* Blog: 4 artículos nuevos de AEO en EN y ES, programados cada martes (29-sep, 6-oct, 13-oct y 20-oct de 2026). Los enlaces entre ellos se activan al publicarse cada uno.

= 1.2.6 =
* Tabla comparativa con tercera columna opcional; SEO + AEO ahora compara SEO, AEO y GEO.

= 1.2.5 =
* SEO + AEO: GEO en conceptos clave y pregunta "¿Qué es el GEO y en qué se diferencia del AEO?" en EN y ES.

= 1.2.4 =
* Consent Mode v2: listeners de Complianz para la plantilla de GTM cuando GTM lo carga GTM4WP (el consentimiento se actualiza al aceptar o rechazar).

= 1.2.3 =
* Banner de cookies (Complianz): textos EN/ES cargados en Polylang, política de cookies en español y enlace en el footer.

= 1.2.2 =
* Imagen para compartir en redes (Open Graph) en la home y el blog, y como imagen por defecto de Rank Math.

= 1.2.1 =
* Migración automática: al desplegar una versión nueva, WP-Cron ejecuta todos los pasos. Estado y registro en Herramientas > Migración FLMM.

= 1.2.0 =
* Páginas locales en EN y ES: agencia de performance marketing en Florida y SEO y marketing digital en Lakeland (schema Service con areaServed, FAQ y enlaces en el footer).
* SEO + AEO: enfoque en "AEO and SEO services" (title, H1, entrada, descripción y 3 preguntas nuevas).
* Home: title con "Marketing Agency".
* llms.txt: sección Locations.

= 1.1.2 =
* About: ilustración actualizada (about-team-illustration.webp).

= 1.1.1 =
* Migración: ilustración de About en EN y ES (hero, imagen destacada e imagen OG).

= 1.1.0 =
* Página 404 con ilustración propia en EN y ES.
* Migración: imagen destacada de los 3 artículos del blog en EN y ES (pasos 3 y 7).

= 1.0.9 =
* Migración: vuelve a limpiar la caché de idiomas de Polylang en la petición siguiente (portada en español en /es/).

= 1.0.8 =
* Migración: se detiene con un aviso si Polylang no está activo, en lugar de un error crítico.

= 1.0.7 =
* Migración: descripción de las categorías del blog en EN y ES (archivo y meta description).

= 1.0.6 =
* Contacto: Marky Digital reemplaza a Telegram junto al formulario, con una línea sobre el agente.

= 1.0.5 =
* Hero: título y entrada alineados a la izquierda.

= 1.0.4 =
* Enlace de Marky Digital (Agent) por defecto.

= 1.0.3 =
* Equipo en orden aleatorio por sesión, 17+ países, servicios en el formulario (selección múltiple) y enlace a Marky Digital (Agent).

= 1.0.2 =
* About rediseñado, botón y confirmación del formulario, logo del footer en línea, tags de Performance Marketing.

= 1.0.1 =
* Migración bilingüe, formulario de Jetpack, SEO y correcciones de QA.

= 1.0.0 =
* Primera versión.
