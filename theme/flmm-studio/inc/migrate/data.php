<?php
/**
 * Datos de la migración: slugs en español, SEO, textos de páginas de empresa,
 * imágenes, blog y redirecciones.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slugs en español de cada página (slug EN => slug ES).
 */
function flmm_mig_es_slugs() {
	return array(
		'home'                    => 'inicio',
		'blog'                    => 'articulos',
		'consulting'              => 'estrategia-de-marketing',
		'performance-marketing'   => 'marketing-de-performance',
		'seo-aeo'                 => 'posicionamiento-seo-aeo',
		'aeo-content'             => 'contenido-aeo',
		'ai-visibility'           => 'visibilidad-en-ia',
		'design-branding'         => 'contenido-creativo-multimedia',
		'website'                 => 'ecommerce-y-sitios-web',
		'growth-marketing'          => 'estrategias-growth-marketing',
		'analytics'               => 'analitica-de-marketing',
		'ai-assistants'           => 'asistentes-de-ia',
		'marketing-automation'    => 'automatizacion-de-marketing',
		'about'                   => 'sobre-nosotros',
		'digitales-sin-fronteras' => 'podcast-digitales-sin-fronteras',
		'podcast'                 => 'podcast-marketing-today',
		'privacy-policy'          => 'politica-de-privacidad',
		'contact-us'              => 'contacto',
		'marketing-trends-2027'   => 'tendencias-de-marketing-2027',
	) + ( function_exists( 'flmm_mig_local_slugs' ) ? flmm_mig_local_slugs() : array() );
}

/**
 * Páginas que cambiaron de slug: slug EN nuevo => slug EN anterior.
 * La migración renombra la página existente en vez de crear otra (conserva ID, traducción e historial).
 */
function flmm_mig_renamed_pages() {
	return array(
		'growth-marketing' => array( 'en' => 'growth-hacking', 'es' => 'estrategias-growth-hacking' ),
	);
}

/**
 * Títulos SEO que corrigen los de src/ que pasan de 60 caracteres.
 */
function flmm_mig_title_overrides() {
	return array(
		'growth-marketing'       => array(
			'en' => 'Growth Marketing: Acquisition & Retention | FL Marketing',
			'es' => 'Growth marketing: adquisición y retención | FL Marketing',
		),
		'marketing-automation' => array(
			'es' => 'Automatización de marketing y Martech | FL Marketing',
		),
	);
}

/**
 * Texto alternativo de las ilustraciones (EN y ES).
 */
function flmm_mig_media() {
	return array(
		'trends-2027-cover-v2'     => array( 'Cover of the Marketing Trends 2027 report by FL Marketing Management', 'Portada del informe Marketing Trends 2027 de FL Marketing Management' ),
		'tendencias-2027-cover-v2' => array( 'Cover of the Tendencias de marketing 2027 report by FL Marketing Management', 'Portada del informe Tendencias de marketing 2027 de FL Marketing Management' ),
		'author-daniel'         => array( 'Daniel Mansutti, SEO and GEO consultant at FL Marketing Management', 'Daniel Mansutti, consultor SEO y GEO en FL Marketing Management' ),
		'consulting'            => array( 'Digital marketing strategy: chess pieces and a pink growth path toward a clear goal', 'Estrategia de marketing digital: piezas de ajedrez y un camino rosa de crecimiento hacia un objetivo claro' ),
		'performance-marketing' => array( 'Performance marketing agency: scattered audiences focused into a single conversion', 'Agencia de performance marketing: audiencias dispersas que se enfocan en una sola conversión' ),
		'seo-aeo'               => array( 'AEO and SEO services: content connected to search engines and AI answers', 'Servicios de AEO y SEO: contenido conectado a buscadores y a respuestas de IA' ),
		'aeo-content'           => array( 'AEO content: an article feeding answers in ChatGPT, Claude, Google, Gemini and Perplexity', 'Contenido AEO: un artículo que alimenta respuestas en ChatGPT, Claude, Google, Gemini y Perplexity' ),
		'ai-visibility'         => array( 'AI visibility: AI answers, one of them citing your brand, connected to a share of voice chart', 'Visibilidad en IA: respuestas de IA, una de ellas cita tu marca, conectadas a un gráfico de share of voice' ),
		'design-branding'       => array( 'Graphic design and branding: typography, video and audio assets for creative content', 'Diseño gráfico y branding: tipografía, video y audio para contenido creativo' ),
		'website'               => array( 'E-commerce development: product page, mobile store, cart and checkout', 'Desarrollo de e-commerce: página de producto, tienda móvil, carrito y pago' ),
		'growth-marketing'        => array( 'Growth marketing: a rocket rising over growth metrics and experiments', 'Growth marketing: un cohete que sube sobre métricas de crecimiento y experimentos' ),
		'analytics'             => array( 'Marketing analytics: scattered data turned into a clear trend through a lens', 'Analítica de marketing: datos dispersos que una lupa convierte en una tendencia clara' ),
		'ai-assistants'         => array( 'Custom AI assistants: scattered messages processed into organized, actionable outputs', 'Asistentes de IA a medida: mensajes dispersos procesados en resultados ordenados y accionables' ),
		'marketing-automation'  => array( 'Marketing automation: tools like Google, Meta, Slack and Shopify connected through one hub', 'Automatización de marketing: herramientas como Google, Meta, Slack y Shopify conectadas en un solo centro' ),
		'privacy-policy'        => array( 'Privacy policy: a shield protecting personal data', 'Política de privacidad: un escudo que protege los datos personales' ),
		'about-team'            => array( 'FL Marketing Management team: people connected to ideas, content, growth and clients around the world', 'Equipo de FL Marketing Management: personas conectadas con ideas, contenido, crecimiento y clientes en todo el mundo' ),
		'home-share'            => array( 'FL Marketing Management: strategy, data, content and growth connected in one system', 'FL Marketing Management: estrategia, datos, contenido y crecimiento conectados en un solo sistema' ),
		'post-metrics'          => array( 'B2B performance marketing metrics: a count to start measuring what matters, beyond CPC', 'Métricas de performance marketing B2B: un conteo para empezar a medir lo que importa, más allá del CPC' ),
		'post-dictionary'       => array( 'AI marketing glossary: loose letters connected to organized terms and definitions', 'Glosario de marketing con IA: letras sueltas conectadas a términos y definiciones ordenadas' ),
		'post-entropy'          => array( 'Shannon entropy in marketing: many audience segments connected into one clear signal', 'Entropía de Shannon en marketing: muchos segmentos de audiencia conectados en una señal clara' ),
		'home-hero'             => array( 'Digital marketing agency: search, AI answers, data and global reach linked by one path', 'Agencia de marketing digital: búsqueda, respuestas de IA, datos y alcance global unidos por un mismo camino' ),
		'post-seo-aeo-geo'      => array( 'SEO vs AEO vs GEO: a search results page, an AI answer and a generative engine connected in sequence', 'SEO vs AEO vs GEO: una página de resultados, una respuesta de IA y un motor generativo conectados en secuencia' ),
		'post-aeo-services'     => array( 'AEO services: a question connected to a clear, structured answer', 'Servicios de AEO: una pregunta conectada a una respuesta clara y estructurada' ),
		'post-gemini-overviews' => array( 'Gemini and AI Overviews: an AI summary citing one web page as its source', 'Gemini y AI Overviews: un resumen de IA que cita una página web como fuente' ),
		'post-aeo-saas'         => array( 'AEO for SaaS: a software dashboard connected to an AI answer that compares products', 'AEO para SaaS: un panel de software conectado a una respuesta de IA que compara productos' ),
		'post-aeo-measure'      => array( 'How to measure AEO: AI answers, one of them cited, connected to a growing analytics chart', 'Cómo medir el AEO: respuestas de IA, una de ellas citada, conectadas a un gráfico de analítica en crecimiento' ),
		'post-lakeland-agency'  => array( 'Digital marketing in Lakeland: a local store, a phone and a checklist connected to a pin on a city map with a lake', 'Marketing digital en Lakeland: una tienda local, un celular y una lista conectados a un punto en el mapa de una ciudad con un lago' ),
		'post-aeo-checklist'    => array( 'AEO checklist: completed steps leading to an AI answer', 'Checklist de AEO: pasos completados que llevan a una respuesta de IA' ),
		'post-florida-agency'   => array( 'Choosing a marketing agency in Florida: the state map connected to three agency proposals', 'Cómo elegir una agencia de marketing en Florida: el mapa del estado conectado a tres propuestas de agencias' ),
		'post-aeo-schema'       => array( 'Schema for AEO: structured data under a web page connected to an AI answer', 'Schema para AEO: datos estructurados debajo de una página web conectados a una respuesta de IA' ),
		'post-aeo-marketing'    => array( 'AEO marketing: a question answered by an AI assistant that cites a brand page', 'Marketing AEO: una pregunta respondida por un asistente de IA que cita la página de una marca' ),
		'post-aeo-ecommerce'    => array( 'AEO for e-commerce: a product page with reviews connected to an AI answer that recommends products', 'AEO para e-commerce: una página de producto con reseñas conectada a una respuesta de IA que recomienda productos' ),
		'post-lakeland-local-seo' => array( 'Local SEO in Lakeland: a business profile with reviews connected to a pin on a city map with a lake', 'SEO local en Lakeland: un perfil de empresa con reseñas conectado a un punto en el mapa de una ciudad con un lago' ),
		'post-aeo-local-florida' => array( 'AEO for local businesses in Florida: an AI answer connected to a location on the Florida map', 'AEO para negocios locales en Florida: una respuesta de IA conectada a una ubicación en el mapa de Florida' ),
		'post-plan-2027'        => array( '2027 marketing plan: a yearly calendar connected to a budget split chart', 'Plan de marketing 2027: un calendario anual conectado a un gráfico de distribución del presupuesto' ),
	);
}

/**
 * SEO de páginas que no son servicios: slug EN => array( lang => array( title, description, keyword ) ).
 */
function flmm_mig_page_seo() {
	return array(
		'home'                    => array(
			'en' => array( 'Digital Marketing Agency: Performance & AI | FL Marketing', 'Digital marketing agency for brands in the US and Latin America: performance, SEO + AEO, e-commerce, analytics and AI automation with measurable results.', 'digital marketing agency' ),
			'es' => array( 'Agencia de marketing digital y performance | FL Marketing', 'Agencia de marketing digital para marcas en EE. UU. y Latinoamérica: performance, SEO + AEO, e-commerce, analítica y automatización con IA medibles.', 'agencia de marketing digital' ),
		),
		'blog'                    => array(
			'en' => array( 'Digital Marketing, SEO, AEO & AI Blog | FL Marketing', 'Articles on performance marketing, SEO, AEO and artificial intelligence for B2B and e-commerce brands, written by the FL Marketing Management team.', 'digital marketing blog' ),
			'es' => array( 'Blog de marketing digital, SEO, AEO e IA | FL Marketing', 'Artículos sobre performance marketing, SEO, AEO e inteligencia artificial para marcas B2B y e-commerce, escritos por el equipo de FL Marketing Management.', 'blog de marketing digital' ),
		),
		'marketing-agency-florida' => array(
			'en' => array( 'Performance Marketing Agency in Florida | FL Marketing', 'Performance marketing agency in Florida: Google, Meta, TikTok and LinkedIn Ads, SEO + AEO and analytics for Florida businesses, in English and Spanish.', 'performance marketing agency in Florida' ),
			'es' => array( 'Agencia de performance marketing en Florida | FL Marketing', 'Agencia de performance marketing en Florida: Google, Meta, TikTok y LinkedIn Ads, SEO + AEO y analítica para empresas de Florida, en inglés y español.', 'agencia de performance marketing en Florida' ),
		),
		'digital-marketing-lakeland' => array(
			'en' => array( 'SEO Services in Lakeland, FL and Digital Marketing', 'SEO services in Lakeland, FL and digital marketing for local businesses: local SEO, Google Business Profile, AEO, Google and Meta Ads, in English and Spanish.', 'SEO services in Lakeland' ),
			'es' => array( 'Servicios de SEO en Lakeland y marketing digital en Florida', 'Servicios de SEO en Lakeland, Florida, y marketing digital para negocios locales: SEO local, Perfil de Empresa de Google, AEO y Google y Meta Ads.', 'servicios de SEO en Lakeland' ),
		),
		'about'                   => array(
			'en' => array( 'About FL Marketing Management | Digital Marketing Agency', 'Meet FL Marketing Management, a Florida-based boutique consultancy for performance marketing, AI automation, analytics and SEO + AEO that builds growth systems.', 'FL Marketing Management' ),
			'es' => array( 'Sobre FL Marketing Management | Agencia de marketing', 'Conoce FL Marketing Management, consultora boutique con base en Florida en performance marketing, automatización con IA, analítica y SEO + AEO para crecer.', 'FL Marketing Management' ),
		),
		'digitales-sin-fronteras' => array(
			'en' => array( 'Digitales Sin Fronteras: Digital Marketing Podcast', 'Digitales Sin Fronteras is a podcast on digital marketing and growth, with interviews, case studies and trends, hosted by Alejandro Lovera and Felipe Ríos.', 'Digitales Sin Fronteras' ),
			'es' => array( 'Digitales Sin Fronteras: podcast de marketing digital', 'Digitales Sin Fronteras es un podcast sobre marketing digital y growth, con entrevistas, casos y tendencias, conducido por Alejandro Lovera y Felipe Ríos.', 'Digitales Sin Fronteras' ),
		),
		'podcast'                 => array(
			'en' => array( 'Marketing Today Podcast | FL Marketing Management', 'Marketing Today is a podcast on digital marketing trends and strategy, with expert interviews, campaign case studies and practical lessons for growing brands.', 'Marketing Today podcast' ),
			'es' => array( 'Podcast Marketing Today | FL Marketing Management', 'Marketing Today es un podcast sobre tendencias y estrategia de marketing digital, con entrevistas a expertos, casos de campañas y aprendizajes para marcas.', 'podcast Marketing Today' ),
		),
		'privacy-policy'          => array(
			'en' => array( 'Privacy Policy | FL Marketing Management', 'Read how FL Marketing Management LLC collects, uses and protects the personal data you share through our website, contact form and email, and your choices.', 'privacy policy' ),
			'es' => array( 'Política de privacidad | FL Marketing Management', 'Conoce cómo FL Marketing Management LLC recopila, usa y protege los datos personales que compartes en nuestro sitio, formulario y correo, y tus opciones.', 'política de privacidad' ),
		),
		'marketing-trends-2027'   => array(
			'en' => array( 'Marketing Trends 2027: Free Report | FL Marketing', 'Download Marketing Trends 2027, a free report on ad budgets, AI search, ChatGPT ads, retail media, CTV and measurement, with sources and next steps.', 'marketing trends 2027' ),
			'es' => array( 'Tendencias de marketing 2027: informe gratis | FLMM', 'Descarga Tendencias de marketing 2027, un informe gratis sobre presupuestos, búsqueda con IA, anuncios en ChatGPT, retail media, TV conectada y medición.', 'tendencias de marketing 2027' ),
		),
		'contact-us'              => array(
			'en' => array( 'Contact FL Marketing Management | Let’s Talk', 'Contact FL Marketing Management to discuss your project, growth goals or marketing challenges. Use the short form, write to us by email or reach us on Telegram.', 'contact FL Marketing Management' ),
			'es' => array( 'Contacto | FL Marketing Management', 'Contacta a FL Marketing Management para conversar sobre tu proyecto, tus metas de crecimiento o tus desafíos de marketing: usa el formulario, correo o Telegram.', 'contacto FL Marketing Management' ),
		),
	);
}

/**
 * Entrada del hero del home (primer párrafo de 40 a 60 palabras que responde qué es).
 */
function flmm_mig_home_lead() {
	return array(
		'en' => 'FL Marketing Management is a boutique digital marketing agency for brands in the US and Latin America. One senior team covers strategy, performance marketing, SEO and AEO, content, e-commerce, analytics and AI automation, and measures every action against revenue instead of vanity metrics.',
		'es' => 'FL Marketing Management es una agencia de marketing digital boutique para marcas en EE. UU. y Latinoamérica. Un solo equipo senior cubre estrategia, performance marketing, SEO y AEO, contenido, e-commerce, analítica y automatización con IA, y mide cada acción contra los ingresos y no contra métricas de vanidad.',
	);
}

/**
 * Blog: pares EN/ES, categoría y SEO.
 */
function flmm_mig_posts() {
	return array(
		array(
			'cat'   => 'performance',
			'image' => 'post-metrics',
			'en'  => array( 'id' => 1591, 'slug' => 'performance-marketing-metrics', 'seo' => array( 'B2B Performance Marketing Metrics Beyond CPC (2026)', 'Which B2B performance marketing metrics drive growth in 2026 beyond CPC and CTR: a three-layer hierarchy that connects ad spend with pipeline and revenue.', 'B2B performance marketing' ) ),
			'es'  => array( 'id' => 1844, 'slug' => 'metricas-de-performance-marketing-b2b-mas-alla-del-cpc', 'seo' => array( 'Métricas de performance marketing B2B más allá del CPC', 'El CPC y el CTR ya no explican el performance marketing B2B. Conoce la jerarquía de métricas que conecta la inversión con los ingresos y alimenta a la IA.', 'performance marketing B2B' ) ),
		),
		array(
			'cat'   => 'aeo',
			'image' => 'post-dictionary',
			'en'  => array( 'id' => 1597, 'slug' => 'marketing-dictionary-ai-aeo-llm', 'seo' => array( 'AI Marketing Terms 2026: AEO, LLM & SEO Glossary', 'A practical 2026 glossary of AI marketing terms for B2B leaders: AEO, LLM share of voice, marketing entropy, signal-based marketing and AI attribution.', 'AI marketing terms' ) ),
			'es'  => array( 'id' => 1835, 'slug' => 'terminos-marketing-ia-2026', 'seo' => array( 'Términos de marketing con IA 2026: AEO, LLM y SEO', 'Los términos de marketing con IA que todo líder B2B necesita en 2026: AEO, LLM Share of Voice, entropía y atribución con IA. Definiciones claras y directas.', 'términos de marketing con IA' ) ),
		),
		array(
			'cat'   => 'ai',
			'image' => 'post-entropy',
			'en'  => array( 'id' => 1568, 'slug' => 'ai-shannon-entropy', 'seo' => array( 'AI & Shannon Entropy in B2B Performance Marketing', 'How AI and Shannon entropy reduce noise in B2B performance marketing, so teams and algorithms decide with cleaner signals, faster learning and higher ROI.', 'Shannon entropy' ) ),
			'es'  => array( 'id' => 1838, 'slug' => 'ia-y-entropia-de-shannon-en-performance-marketing-b2b', 'seo' => array( 'IA y entropía de Shannon en performance marketing B2B', 'La entropía de Shannon explica por qué más datos dañan el marketing B2B. Descubre cómo la IA reduce el ruido, afina las señales y mejora el ROI.', 'entropía de Shannon' ) ),
		),
	);
}

/**
 * Categorías nuevas del blog: clave => array( EN => array( nombre, slug ), ES => array( nombre, slug ) ).
 */
function flmm_mig_categories() {
	return array(
		'performance' => array( 'en' => array( 'Performance', 'performance' ), 'es' => array( 'Performance', 'performance-es' ) ),
		'aeo'         => array( 'en' => array( 'AEO', 'aeo' ), 'es' => array( 'AEO', 'aeo-es' ) ),
		'ai'          => array( 'en' => array( 'AI', 'ai' ), 'es' => array( 'IA', 'ia' ) ),
		'local'       => array( 'en' => array( 'Local marketing', 'local-marketing' ), 'es' => array( 'Marketing local', 'marketing-local' ) ),
	);
}

/**
 * Título SEO de cada categoría (Rank Math): clave => EN, ES. Máximo 60 caracteres.
 */
function flmm_mig_category_titles() {
	return array(
		'performance' => array(
			'en' => 'Performance Marketing Articles: Paid Media | FL Marketing',
			'es' => 'Artículos de performance marketing y medios | FL Marketing',
		),
		'aeo'         => array(
			'en' => 'AEO Articles: Get Cited by AI Search | FL Marketing',
			'es' => 'Artículos de AEO: cómo lograr que la IA te cite',
		),
		'ai'          => array(
			'en' => 'AI in Marketing: Articles and Guides | FL Marketing',
			'es' => 'IA en marketing: artículos y guías | FL Marketing',
		),
		'local'       => array(
			'en' => 'Local Marketing in Florida: Articles | FL Marketing',
			'es' => 'Marketing local en Florida: artículos | FL Marketing',
		),
	);
}

/**
 * SEO de la política de cookies: idioma => título, descripción, keyword.
 */
function flmm_mig_cookie_seo() {
	return array(
		'en' => array( 'Cookie Policy | FL Marketing Management', 'Read the FL Marketing Management cookie policy: which cookies and similar tools we use, why we use them, how long they last and how to change your consent.', 'cookie policy' ),
		'es' => array( 'Política de cookies | FL Marketing Management', 'Lee la política de cookies de FL Marketing Management: qué cookies y tecnologías usamos, para qué, cuánto duran y cómo cambiar tu consentimiento.', 'política de cookies' ),
	);
}

/**
 * Descripción de cada categoría (se muestra en el archivo y es la meta description): clave => EN, ES.
 */
function flmm_mig_category_descriptions() {
	return array(
		'performance' => array(
			'en' => 'Articles on B2B and B2C performance marketing: paid media, metrics beyond CPC, attribution and how AI changes campaign optimization and budget decisions.',
			'es' => 'Artículos sobre performance marketing B2B y B2C: medios pagados, métricas más allá del CPC, atribución y cómo la IA cambia la optimización de campañas.',
		),
		'aeo'         => array(
			'en' => 'Articles on AEO (answer engine optimization): how to get your brand cited by ChatGPT, Gemini and Perplexity, and how it works together with classic SEO.',
			'es' => 'Artículos sobre AEO (optimización para motores de respuesta): cómo lograr que ChatGPT, Gemini y Perplexity citen tu marca y cómo se combina con el SEO.',
		),
		'ai'          => array(
			'en' => 'Articles on artificial intelligence in marketing: key terms, LLMs, automation and practical ways to use AI in strategy, content and paid media campaigns.',
			'es' => 'Artículos sobre inteligencia artificial en marketing: términos clave, LLM, automatización y formas prácticas de usar la IA en estrategia, contenido y medios.',
		),
		'local'       => array(
			'en' => 'Articles on local marketing in Florida and Lakeland: local SEO, Google Business Profile, AEO for local businesses and how to choose the right marketing agency.',
			'es' => 'Artículos sobre marketing local en Florida y Lakeland: SEO local, Perfil de Empresa de Google, AEO para negocios locales y cómo elegir una agencia de marketing.',
		),
	);
}

/**
 * Autor: datos del perfil.
 */
function flmm_mig_author() {
	return array(
		'id'             => 242854117,
		'description'    => 'Advertising professional with master’s degrees in Big Data & Business Intelligence and Business AI, AMA PCM® and Effie Award winner. He leads FL Marketing Management and manages marketing for brands in the US and Latin America.',
		'description_es' => 'Publicista con másteres en Big Data & Business Intelligence e IA Empresarial, AMA PCM® y ganador de un Effie. Dirige FL Marketing Management y gestiona marketing para marcas en EE. UU. y Latinoamérica.',
		'flmm_role'      => 'Founder · Strategy & performance',
		'flmm_role_es'   => 'Fundador · Estrategia y performance',
		'flmm_linkedin'  => 'https://www.linkedin.com/in/alejandro-lovera/',
	);
}

/**
 * Autor de los artículos de SEO y AEO (categoría "aeo"): Daniel Mansutti, del equipo.
 * No tiene cuenta de WordPress.com: la migración le crea un usuario local sin rol, solo para firmar.
 */
function flmm_mig_seo_author() {
	return array(
		'slug'           => 'daniel-mansutti',
		'first_name'     => 'Daniel',
		'last_name'      => 'Mansutti',
		'display_name'   => 'Daniel Mansutti',
		'description'    => 'Systems engineer and SEO & GEO consultant at FL Marketing Management. He works on technical SEO and AEO so brands show up on Google and in AI answers.',
		'description_es' => 'Ingeniero de sistemas y consultor SEO y GEO en FL Marketing Management. Trabaja el SEO técnico y el AEO para que las marcas aparezcan en Google y en las respuestas de la IA.',
		'flmm_role'      => 'SEO & GEO consultant',
		'flmm_role_es'   => 'Consultor SEO y GEO',
		'flmm_linkedin'  => 'https://www.linkedin.com/in/daniel-mansutti/',
	);
}

/**
 * Redirecciones 301 aprobadas en la fase 0: origen (sin barra inicial) => destino (ruta o URL).
 */
function flmm_mig_redirects() {
	return array(
		'about-us'                   => '/about/',
		'contact'                    => '/contact-us/',
		'digital-marketing-services' => '/',
		'performance-marketing-strategies-for-2026-using-ai-to-maximize-b2b-roi' => '/blog/ai-shannon-entropy/',
		'ecommerce'                  => '/website/',
		'website-monetization'       => '/website/',
		'performance'                => '/performance-marketing/',
		'search-engine-optimization' => '/seo-aeo/',
		'blog/metricas-performance-marketing-b2b' => '/es/blog/metricas-de-performance-marketing-b2b-mas-alla-del-cpc/',
		'blog/ia-entropia-shannon-marketing'      => '/es/blog/ia-y-entropia-de-shannon-en-performance-marketing-b2b/',
		'blog/metricas-de-performance-marketing-b2b-mas-alla-del-cpc' => '/es/blog/metricas-de-performance-marketing-b2b-mas-alla-del-cpc/',
		'blog/ia-y-entropia-de-shannon-en-performance-marketing-b2b'  => '/es/blog/ia-y-entropia-de-shannon-en-performance-marketing-b2b/',
		'blog/terminos-marketing-ia-2026'                             => '/es/blog/terminos-marketing-ia-2026/',
		'blog/category/ai-performance-marketing'                      => '/blog/category/performance/',
		'blog/category/marketing-strategy-ai'                         => '/blog/category/aeo/',
		// Growth hacking pasó a llamarse Growth Marketing (diciembre 2026).
		'growth-hacking'                                              => '/growth-marketing/',
		'es/estrategias-growth-hacking'                               => '/es/estrategias-growth-marketing/',
	);
}

/**
 * Páginas antiguas que pasan a borrador después de crear su redirección.
 */
function flmm_mig_retired_pages() {
	return array( 'digital-marketing-services', 'performance-marketing-strategies-for-2026-using-ai-to-maximize-b2b-roi', 'ecommerce', 'website-monetization' );
}

/* -------------------------------------------------------------------------
 * Páginas de empresa (contenido actual corregido, en EN y ES)
 * ---------------------------------------------------------------------- */

/**
 * Lista con viñetas.
 *
 * @param array $items Elementos (HTML).
 * @return string
 */
function flmm_mig_list( $items ) {
	$html = '';
	foreach ( $items as $item ) {
		$html .= flmm_bo( 'list-item' ) . '<li>' . $item . '</li><!-- /wp:list-item -->';
	}
	return flmm_bo( 'list' ) . '<ul class="wp-block-list">' . $html . '</ul><!-- /wp:list -->';
}

/**
 * Video de YouTube incrustado.
 *
 * @param string $url URL del video.
 * @return string
 */
function flmm_mig_youtube( $url ) {
	return flmm_bo( 'embed', array( 'url' => $url, 'type' => 'video', 'providerNameSlug' => 'youtube', 'responsive' => true, 'className' => 'wp-embed-aspect-16-9 wp-has-aspect-ratio' ) )
		. '<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">' . "\n" . esc_url( $url ) . "\n" . '</div></figure><!-- /wp:embed -->';
}

/**
 * Contenido de las páginas de empresa.
 *
 * @param string $slug Slug EN.
 * @param string $lang Idioma.
 * @return array( 'title' => , 'content' => )
 */
function flmm_mig_company_page( $slug, $lang ) {
	$es    = 'es' === $lang;
	$email = flmm_option( 'email' );
	if ( function_exists( 'flmm_mig_local_slugs' ) && isset( flmm_mig_local_slugs()[ $slug ] ) ) {
		return flmm_mig_local_page( $slug, $lang );
	}
	switch ( $slug ) {
		case 'about':
			return array(
				'title'    => $es ? 'Sobre FL Marketing Management' : 'About FL Marketing Management',
				'content'  => flmm_mig_about_page( $lang ),
				'template' => 'page-landing',
			);

		case 'digitales-sin-fronteras':
			$links = flmm_buttons(
				array(
					array( 'Spotify', 'https://open.spotify.com/show/4r10YDa5qSMSGOZUbO2wFj', 'ghost', true ),
					array( 'YouTube', 'https://www.youtube.com/@DigitalesSinFronteras', 'ghost', true ),
					array( 'Instagram', 'https://instagram.com/digitalessinfronteras', 'ghost', true ),
					array( 'TikTok', 'https://www.tiktok.com/@digitalessinfronteras', 'ghost', true ),
				)
			);
			$video = flmm_mig_youtube( 'https://www.youtube.com/watch?v=QcqCwNv-b8k' );
			if ( $es ) {
				return array(
					'title'   => 'Digitales Sin Fronteras: podcast de marketing digital',
					'content' => flmm_p( '<strong>Digitales Sin Fronteras</strong> es un podcast sobre las tendencias y estrategias actuales del marketing digital y su impacto en la industria. Lo conducen Alejandro Lovera y Felipe Ríos Barraza, dos profesionales latinos que trabajan desde EE. UU. y España, y hace públicas las conversaciones que normalmente ocurren en privado entre colegas.' )
						. $video . $links
						. flmm_p( 'Entrevistamos a expertos en marketing, emprendedores, creadores de contenido y otros referentes de la industria para profundizar en las últimas tendencias del sector.' )
						. flmm_p( 'También mostramos casos de campañas exitosas y cómo se desarrollaron, y comentamos noticias relevantes del marketing y las redes sociales, junto con las nuevas tendencias en tecnología y publicidad digital.' )
						. flmm_p( 'El tono es profesional y educativo, pero cercano y fácil de seguir para cualquier persona interesada en aprender marketing. A través de conversaciones entretenidas y directas, exploramos el lado humano del marketing digital y del growth, con experiencias personales, desafíos y aprendizajes de profesionales que están en terreno todos los días.' )
						. flmm_p( 'Digitales Sin Fronteras busca entregar ideas valiosas sobre cómo las empresas y las marcas pueden aprovechar estas tendencias para crecer.' )
						. flmm_p( '<strong>Síguenos en @digitalessinfronteras</strong>' ),
				);
			}
			return array(
				'title'   => 'Digitales Sin Fronteras: Digital Marketing Podcast',
				'content' => flmm_p( '<strong>Digitales Sin Fronteras</strong> (Digitals Without Borders) is a podcast on current trends and strategies in digital marketing and how they shape the industry. It is hosted by Alejandro Lovera and Felipe Ríos Barraza, two Latino professionals working from the US and Spain, and it makes public the conversations that usually happen privately between colleagues.' )
					. $video . $links
					. flmm_p( 'We interview marketing experts, successful entrepreneurs, creators and other industry leaders to dig into the latest trends in the sector.' )
					. flmm_p( 'We also showcase case studies of successful marketing campaigns and how they were built, and cover relevant news in marketing and social media, as well as emerging trends in technology and digital advertising.' )
					. flmm_p( 'The tone is professional and educational, yet engaging and accessible to anyone interested in learning about marketing. Through entertaining and straightforward conversations, we explore the human side of digital marketing and growth, sharing personal experiences, challenges and lessons from professionals who are in the field every day.' )
					. flmm_p( 'Digitales Sin Fronteras aims to provide valuable insights on how businesses and brands can leverage these trends for growth and success.' )
					. flmm_p( '<strong>Follow us at @digitalessinfronteras</strong>' ),
			);

		case 'podcast':
			$links  = flmm_buttons(
				array(
					array( 'Spotify', 'https://open.spotify.com/show/1CDdfGMtj3ybNcO6psDRtH', 'ghost', true ),
					array( 'YouTube', 'https://www.youtube.com/@Marketing.Today.Podcast', 'ghost', true ),
					array( 'Instagram', 'https://www.instagram.com/marketing.today.podcast/', 'ghost', true ),
					array( 'TikTok', 'https://www.tiktok.com/@marketing.today.podcast', 'ghost', true ),
				)
			);
			$video  = flmm_mig_youtube( 'https://youtu.be/HBmBbz4hcUY' );
			$review = static function ( $stars, $text, $name, $label ) {
				return flmm_bo( 'quote', array( 'className' => 'flmm-review' ) ) . '<blockquote class="wp-block-quote flmm-review">'
					. flmm_p( '<span aria-hidden="true">' . str_repeat( '★', $stars ) . '</span><span class="screen-reader-text">' . esc_html( $label ) . '</span>', 'flmm-review__stars' )
					. flmm_p( $text ) . '<cite>' . esc_html( $name ) . '</cite></blockquote><!-- /wp:quote -->';
			};
			if ( $es ) {
				return array(
					'title'   => 'Podcast Marketing Today',
					'content' => flmm_p( '<strong>Marketing Today</strong> es un podcast sobre las tendencias y estrategias actuales del marketing digital y cómo impactan en la industria. Conversamos con expertos, emprendedores y referentes del sector, revisamos casos de campañas exitosas y compartimos aprendizajes prácticos para que las marcas crezcan.' )
						. $video . $links
						. flmm_p( 'Incluye entrevistas con expertos en marketing, emprendedores exitosos, creadores de contenido y otros líderes de la industria, además de casos de campañas y cómo se desarrollaron.' )
						. flmm_p( 'El podcast también aborda noticias relevantes del marketing y las redes sociales, y las tendencias emergentes en tecnología y publicidad digital.' )
						. flmm_p( 'El tono es profesional y educativo, pero cercano y accesible para cualquier persona interesada en aprender marketing. El objetivo es entregar ideas útiles sobre cómo las empresas y las marcas pueden aprovecharlas para crecer.' )
						. flmm_h( 2, 'Lo que dicen nuestros oyentes' )
						. $review( 4, 'Es uno de mis podcasts de marketing favoritos: explica y aterriza las ideas sin tanto tecnicismo. Me gustaría que fuera más frecuente y con más invitados emprendedores.', 'Daniel Goncalves', '4 de 5 estrellas' )
						. $review( 5, 'Me ha servido mucho para aprender marketing digital. Tengo una empresa pequeña y, con todo lo que hay que aprender al emprender, no consideraba el marketing una prioridad. También tuve el gusto de participar en un episodio para contar mi punto de vista y mis comienzos en el marketing digital como emprendedor.', 'Pablo Pozarski', '5 de 5 estrellas' )
						. flmm_h( 2, 'Preguntas frecuentes sobre el podcast Marketing Today' )
						. flmm_h( 3, '¿De qué trata el podcast Marketing Today?' ) . flmm_p( 'Marketing Today es un podcast sobre las tendencias y estrategias actuales del marketing digital. Los episodios incluyen entrevistas con expertos, casos de campañas, noticias de marketing y redes sociales y nuevas tendencias en tecnología y publicidad digital, siempre con aprendizajes prácticos que las empresas y marcas pueden aplicar para crecer.' )
						. flmm_h( 3, '¿Dónde puedo escuchar Marketing Today?' ) . flmm_p( 'Puedes escuchar Marketing Today en Spotify y ver los episodios en YouTube. También compartimos clips y momentos destacados en Instagram y TikTok como @marketing.today.podcast, así puedes seguir el programa en la plataforma que ya usas y no perderte cada episodio nuevo cuando sale.' )
						. flmm_h( 3, '¿Para quién es el podcast Marketing Today?' ) . flmm_p( 'Es para dueños de negocios, emprendedores y equipos de marketing que quieren entender el marketing digital sin tanto tecnicismo. Las conversaciones son profesionales y educativas pero fáciles de seguir, así que sirven tanto para quienes recién empiezan como para quienes ya gestionan campañas todos los días.' ),
				);
			}
			return array(
				'title'   => 'Marketing Today Podcast',
				'content' => flmm_p( '<strong>Marketing Today</strong> is a podcast about current trends and strategies in digital marketing and how they impact the industry. We talk with experts, entrepreneurs and industry leaders, review successful campaign case studies and share practical lessons that help brands grow.' )
					. $video . $links
					. flmm_p( 'It features interviews with marketing experts, successful entrepreneurs, creators and other industry leaders, plus case studies of successful campaigns and how they were developed.' )
					. flmm_p( 'The podcast also covers relevant news in marketing and social media, as well as emerging trends in technology and digital advertising.' )
					. flmm_p( 'The tone is professional and educational, yet engaging and accessible to anyone interested in learning about marketing. The goal is to share useful insights on how businesses and brands can leverage these trends for growth.' )
					. flmm_h( 2, 'What our listeners say' )
					. $review( 4, 'It is one of my favorite marketing podcasts: it explains ideas and makes them concrete without too much jargon. I would like it to be more frequent and with more entrepreneurs as guests.', 'Daniel Goncalves', '4 out of 5 stars' )
					. $review( 5, 'It has helped me a lot to learn about digital marketing. I run a small company and, with everything there is to learn as an entrepreneur, I did not consider marketing a priority. I also had the pleasure of joining one of the episodes to share my point of view and my beginnings in digital marketing as an entrepreneur.', 'Pablo Pozarski', '5 out of 5 stars' )
					. flmm_h( 2, 'Frequently asked questions about the Marketing Today podcast' )
					. flmm_h( 3, 'What is the Marketing Today podcast about?' ) . flmm_p( 'Marketing Today is a podcast about current trends and strategies in digital marketing. Episodes include expert interviews, campaign case studies, marketing and social media news, and new trends in technology and digital advertising, always with practical lessons that businesses and brands can apply to grow.' )
					. flmm_h( 3, 'Where can I listen to Marketing Today?' ) . flmm_p( 'You can listen to Marketing Today on Spotify and watch the episodes on YouTube. We also share short clips and highlights on Instagram and TikTok as @marketing.today.podcast, so you can follow the show on the platform you already use and catch each new episode when it comes out.' )
					. flmm_h( 3, 'Who is the Marketing Today podcast for?' ) . flmm_p( 'It is for business owners, entrepreneurs and marketing teams who want to understand digital marketing without too much jargon. The conversations are professional and educational but easy to follow, so they work for people who are just starting out and for those who already run campaigns every day.' ),
			);

		case 'privacy-policy':
			$mail    = '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			$cpages  = function_exists( 'flmm_mig_state' ) ? (array) flmm_mig_state( 'cookies' ) : array();
			$cpage   = ! empty( $cpages[ $lang ] ) ? get_permalink( $cpages[ $lang ] ) : home_url( $es ? '/es/politica-de-cookies/' : '/cookie-policy/' );
			$cookies = '<a href="' . esc_url( $cpage ) . '">' . ( $es ? 'política de cookies' : 'cookie policy' ) . '</a>';
			if ( $es ) {
				return array(
					'title'   => 'Política de privacidad',
					'content' => flmm_p( 'Esta política de privacidad explica qué información puede recopilar <strong>FL Marketing Management LLC</strong> («nosotros») cuando visitas flmarketingmanagement.com, cómo la usamos y protegemos, con quién la compartimos y qué derechos tienes. Se aplica al sitio web, al formulario de contacto, a los formularios para descargar informes, al chat del sitio y a los mensajes que nos envías por correo.' )
						. flmm_p( 'Fecha de vigencia: diciembre de 2026.', 'flmm-updated' )
						. flmm_h( 2, 'Información que recopilamos' )
						. flmm_mig_list( array( '<strong>Datos que nos entregas:</strong> cuando nos escribes por el formulario, por correo (' . $mail . ') o por el chat, recopilamos tu nombre, tu correo electrónico, los servicios que te interesan y el contenido de tu mensaje.', '<strong>Descargas:</strong> para descargar un informe te pedimos tu correo de trabajo, nombre, apellido, empresa, tamaño de la empresa, cargo y país, y si aceptas recibir novedades.', '<strong>Datos de uso:</strong> si lo aceptas en el banner de cookies, recopilamos información sobre cómo usas el sitio, como las páginas que visitas, el tipo de navegador y dispositivo, y una dirección IP abreviada o aproximada.', '<strong>Contacto y activación de funciones:</strong> al contactarnos por el formulario, el correo o el teléfono, aceptas la activación de la función o el servicio que solicitas. Esto incluye, entre otras, consultas sobre nuestros productos, servicios o funciones adicionales. Usamos esa información solo para los fines descritos en esta política.' ) )
						. flmm_h( 2, 'Cómo usamos tu información y con qué base' )
						. flmm_mig_list( array( 'Para responder tus consultas y preparar una propuesta, porque nos lo pides (medidas previas a un contrato).', 'Para enviarte el informe que descargas y, con tu consentimiento, novedades ocasionales por correo. Puedes darte de baja cuando quieras.', 'Para medir el uso del sitio y mejorarlo, solo si aceptas las cookies de estadísticas.', 'Para medir el resultado de nuestras campañas publicitarias, solo si aceptas las cookies de marketing.', 'Para proteger el sitio y cumplir obligaciones legales, por nuestro interés legítimo o por obligación legal.' ) )
						. flmm_h( 2, 'Cookies, analítica y publicidad' )
						. flmm_p( 'Al entrar al sitio verás un banner donde puedes aceptar, rechazar o elegir por categoría las cookies que no son necesarias. Usamos Google Tag Manager para cargar Google Analytics 4 (estadísticas) y los píxeles de Meta y de OpenAI (marketing), y las estadísticas de WordPress.com (Jetpack Stats). Estas herramientas solo se activan si das tu consentimiento, y puedes cambiarlo cuando quieras desde el enlace «Gestionar consentimiento». Si rechazas las cookies, Google puede recibir señales sin cookies (por ejemplo, que ocurrió una visita) para estimar resultados agregados; esas señales no guardan ni leen cookies en tu dispositivo. El detalle de cada cookie está en nuestra ' . $cookies . '.' )
						. flmm_h( 2, 'Con quién compartimos tu información' )
						. flmm_p( 'No vendemos ni alquilamos tus datos personales. Los compartimos solo con proveedores que nos ayudan a operar el sitio y que los tratan por cuenta nuestra:' )
						. flmm_mig_list( array( '<strong>WordPress.com (Automattic):</strong> alojamiento del sitio, formulario de contacto y estadísticas del sitio (Jetpack), estas últimas solo si aceptas las cookies de estadísticas.', '<strong>Google:</strong> Google Tag Manager y Google Analytics, si aceptas las cookies de estadísticas.', '<strong>Meta y OpenAI:</strong> medición de campañas publicitarias, si aceptas las cookies de marketing.', '<strong>n8n y Supabase:</strong> n8n procesa los formularios de informes y descargas y los mensajes del chat; Supabase guarda los datos de esos formularios. Google (Gmail) envía el correo con el informe.', '<strong>Chat del sitio:</strong> n8n procesa los mensajes que escribes en el chat para que nuestro asistente pueda responderte. El chat es un asistente automatizado, no una persona; por favor, no compartas información sensible en él.', '<strong>Telegram:</strong> si decides hablar con Marky Digital, nuestro agente, en Telegram, se aplican también las condiciones y la política de privacidad de Telegram.' ) )
						. flmm_p( 'Algunos de estos proveedores pueden tratar datos fuera de tu país, incluido Estados Unidos. En esos casos, se usan los mecanismos que exige la ley aplicable para proteger esos datos.' )
						. flmm_h( 2, 'Cuánto tiempo guardamos tus datos' )
						. flmm_p( 'Guardamos los datos de contacto el tiempo necesario para responder tu consulta y, si trabajamos juntos, durante la relación comercial y el plazo que exija la ley. Los datos de analítica se guardan según la configuración de conservación de cada herramienta.' )
						. flmm_h( 2, 'Tus derechos' )
						. flmm_p( 'Puedes pedirnos acceder a tus datos, corregirlos, eliminarlos, oponerte a su uso, limitarlo o recibirlos en un formato portable, y retirar tu consentimiento en cualquier momento, sin que eso afecte lo que ya se hizo con él. Para ejercer estos derechos, escríbenos a ' . $mail . '. Si vives en la Unión Europea, también puedes presentar un reclamo ante la autoridad de protección de datos de tu país.' )
						. flmm_h( 2, 'Seguridad' )
						. flmm_p( 'Tomamos medidas razonables para proteger la información recopilada contra el acceso o la divulgación no autorizados. Sin embargo, ningún método de transmisión por internet ni de almacenamiento electrónico es completamente seguro.' )
						. flmm_h( 2, 'Menores de edad' )
						. flmm_p( 'Este sitio está dirigido a empresas y profesionales. No recopilamos a sabiendas datos de menores de 16 años.' )
						. flmm_h( 2, 'Contacto' )
						. flmm_p( 'Si tienes preguntas o inquietudes sobre esta política, escríbenos a ' . $mail . '.' )
						. flmm_h( 2, 'Cambios a esta política' )
						. flmm_p( 'Podemos actualizar esta política de privacidad. Publicaremos cualquier cambio en esta página con una nueva fecha de vigencia.' ),
				);
			}
			return array(
				'title'   => 'Privacy Policy',
				'content' => flmm_p( 'This privacy policy explains what information <strong>FL Marketing Management LLC</strong> ("we", "us" or "our") may collect when you visit flmarketingmanagement.com, how we use and protect it, who we share it with and the rights you have. It applies to the website, the contact form, the forms to download reports, the website chat and the messages you send us by email.' )
					. flmm_p( 'Effective date: December 2026.', 'flmm-updated' )
					. flmm_h( 2, 'Information we collect' )
					. flmm_mig_list( array( '<strong>Information you give us:</strong> when you contact us through the form, by email (' . $mail . ') or through the chat, we collect your name, email address, the services you are interested in and the content of your message.', '<strong>Downloads:</strong> to download a report we ask for your work email, first and last name, company, company size, job title and country, and whether you agree to receive updates.', '<strong>Usage data:</strong> if you accept it in the cookie banner, we collect information about how you use the website, such as the pages you visit, your browser and device type, and a shortened or approximate IP address.', '<strong>Contact and activation of features:</strong> by contacting us through our web form, email or phone, you agree to the activation of the feature or service you request. This includes, but is not limited to, inquiries about our products, services or any additional functionality. We use the information provided solely for the purposes described in this policy.' ) )
					. flmm_h( 2, 'How we use your information and why' )
					. flmm_mig_list( array( 'To answer your inquiries and prepare a proposal, because you ask us to (steps prior to a contract).', 'To send you the report you download and, with your consent, occasional updates by email. You can unsubscribe at any time.', 'To measure how the website is used and improve it, only if you accept statistics cookies.', 'To measure the results of our advertising campaigns, only if you accept marketing cookies.', 'To protect the website and meet legal obligations, based on our legitimate interest or a legal obligation.' ) )
					. flmm_h( 2, 'Cookies, analytics and advertising' )
					. flmm_p( 'When you visit the website you will see a banner where you can accept, deny or choose by category the cookies that are not strictly necessary. We use Google Tag Manager to load Google Analytics 4 (statistics) and the Meta and OpenAI pixels (marketing), plus WordPress.com site statistics (Jetpack Stats). These tools only run if you give your consent, and you can change it at any time with the "Manage consent" link. If you deny cookies, Google may receive cookieless signals (for example, that a visit happened) to estimate aggregate results; these signals do not store or read cookies on your device. Details about each cookie are in our ' . $cookies . '.' )
					. flmm_h( 2, 'Who we share your information with' )
					. flmm_p( 'We do not sell or rent your personal information. We share it only with providers that help us run the website and process it on our behalf:' )
					. flmm_mig_list( array( '<strong>WordPress.com (Automattic):</strong> website hosting, contact form and site statistics (Jetpack), the latter only if you accept statistics cookies.', '<strong>Google:</strong> Google Tag Manager and Google Analytics, if you accept statistics cookies.', '<strong>Meta and OpenAI:</strong> measurement of advertising campaigns, if you accept marketing cookies.', '<strong>n8n and Supabase:</strong> n8n processes the report and download forms and the chat messages; Supabase stores the data from those forms. Google (Gmail) sends the email with the report.', '<strong>Website chat:</strong> n8n processes the messages you write in the chat so our assistant can reply. The chat is an automated assistant, not a person; please do not share sensitive information in it.', '<strong>Telegram:</strong> if you choose to talk to Marky Digital, our agent, on Telegram, Telegram’s own terms and privacy policy also apply.' ) )
					. flmm_p( 'Some of these providers may process data outside your country, including in the United States. In those cases, the safeguards required by applicable law are used to protect that data.' )
					. flmm_h( 2, 'How long we keep your information' )
					. flmm_p( 'We keep contact information for as long as needed to answer your inquiry and, if we work together, for the duration of the business relationship and any period required by law. Analytics data is kept according to the retention settings of each tool.' )
					. flmm_h( 2, 'Your rights' )
					. flmm_p( 'You can ask us to access, correct or delete your information, object to or restrict its use, or receive it in a portable format, and you can withdraw your consent at any time without affecting what was done before. To exercise these rights, email us at ' . $mail . '. If you live in the European Union, you can also file a complaint with your local data protection authority.' )
					. flmm_h( 2, 'Security' )
					. flmm_p( 'We take reasonable measures to protect the information collected from unauthorized access or disclosure. However, no method of transmission over the internet or electronic storage is completely secure.' )
					. flmm_h( 2, 'Children' )
					. flmm_p( 'This website is intended for businesses and professionals. We do not knowingly collect information from children under 16.' )
					. flmm_h( 2, 'Contact us' )
					. flmm_p( 'If you have any questions or concerns about this privacy policy, please contact us at ' . $mail . '.' )
					. flmm_h( 2, 'Changes to this policy' )
					. flmm_p( 'We may update this privacy policy from time to time. Any changes will be posted on this page with an updated effective date.' ),
			);

		case 'contact-us':
			$buttons = flmm_buttons(
				array(
					array( ( $es ? 'Envíame un mail' : 'Send me an email' ) . ' <span class="flmm-arr">→</span>', 'mailto:' . $email ),
					array( 'Telegram', flmm_option( 'telegram' ), 'ghost', true ),
				)
			);
			if ( $es ) {
				return array(
					'title'   => 'Contacto',
					'content' => flmm_p( 'Contacta a <strong>FL Marketing Management</strong> para conversar sobre tu proyecto, tus metas de crecimiento o cómo nuestros servicios de performance, SEO y AEO pueden ayudar a tu negocio a ganar visibilidad y autoridad. Usa el formulario de abajo, escríbenos por correo o háblanos por Telegram.' )
						. flmm_p( 'Sé lo más específico posible para que podamos darte una respuesta clara y precisa. Si eres freelancer o partner, menciónalo en tu mensaje.' )
						. $buttons,
				);
			}
			return array(
				'title'   => 'Contact',
				'content' => flmm_p( 'Contact <strong>FL Marketing Management</strong> to discuss your project, your growth goals or how our performance, SEO and AEO services can help your business gain visibility and authority. Use the form below, send us an email or reach us on Telegram.' )
					. flmm_p( 'Be as specific as possible so we can give you a clear and accurate response. If you are a freelancer or partner, please mention it in your message.' )
					. $buttons,
			);
	}
	return array( 'title' => '', 'content' => '' );
}

/**
 * Página About con las secciones del diseño (hero, tarjetas, lista, equipo y trayectoria).
 *
 * @param string $lang Idioma.
 * @return string
 */
function flmm_mig_about_page( $lang ) {
	$es   = 'es' === $lang;
	$t    = static function ( $en, $es_text ) use ( $es ) {
		return $es ? $es_text : $en;
	};
	$home = flmm_pattern_data( 'home' );
	$card = static function ( $i, $title, $text ) {
		return flmm_group(
			flmm_p( sprintf( '%02d', $i ), 'flmm-n' ) . flmm_h( 3, $title ) . flmm_p( $text ),
			array( 'className' => 'flmm-inc__item flmm-rv', 'layout' => array( 'type' => 'default' ) )
		);
	};
	$cards = static function ( $items ) use ( $card ) {
		$html = '';
		foreach ( $items as $i => $item ) {
			$html .= $card( $i + 1, $item[0], $item[1] );
		}
		return flmm_group( $html, array( 'className' => 'flmm-inc', 'layout' => array( 'type' => 'default' ) ) );
	};

	// Hero.
	$hero = flmm_bo( 'flmm/breadcrumbs', array(), true )
		. flmm_group(
			flmm_p( $t( 'About us', 'Sobre nosotros' ), 'is-style-label' )
			. flmm_h( 1, $t( 'About FL Marketing Management', 'Sobre FL Marketing Management' ), 'flmm-sv-hero__title flmm-rv' )
			. flmm_p(
				$t(
					'<strong>FL Marketing Management</strong> is a Florida-based boutique digital consultancy that helps businesses grow through performance marketing, AI automation and data-driven strategy. We build scalable digital systems that improve efficiency, reduce costs and drive measurable growth, with clear execution instead of buzzwords or generic tactics.',
					'<strong>FL Marketing Management</strong> es una consultora digital boutique con base en Florida que ayuda a las empresas a crecer con performance marketing, automatización con IA y estrategia basada en datos. Construimos sistemas digitales escalables que mejoran la eficiencia, reducen costos e impulsan un crecimiento medible, con ejecución clara y sin tácticas genéricas.'
				),
				'flmm-sv-hero__lead flmm-rv'
			)
			. flmm_buttons(
				array(
					array( $t( 'Get in touch', 'Escríbenos' ) . ' <span class="flmm-arr">→</span>', '#contact' ),
					array( $t( 'See services', 'Ver servicios' ), home_url( $es ? '/es/#services' : '/#services' ), 'ghost' ),
				),
				'flmm-ctas flmm-rv'
			),
			array( 'className' => 'flmm-sv-hero', 'layout' => array( 'type' => 'default' ) )
		);
	$image = function_exists( 'flmm_mig_image' ) ? flmm_mig_image( 'about-team', $lang ) : false;
	if ( $image ) {
		$hero .= flmm_bo( 'image', array( 'id' => (int) $image['id'], 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => 'flmm-sv-img flmm-rv' ) )
			. '<figure class="wp-block-image size-full flmm-sv-img flmm-rv"><img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( $image['alt'] ) . '" class="wp-image-' . (int) $image['id'] . '"/></figure><!-- /wp:image -->';
	}
	$html = flmm_group( $hero, array( 'align' => 'full', 'className' => 'flmm-sv-top flmm-about-top', 'layout' => array( 'type' => 'constrained' ) ) );

	// Qué hacemos.
	$html .= flmm_section(
		flmm_sec_head( $t( 'What we do', 'Qué hacemos' ), $t( 'Marketing as a predictable growth engine.', 'El marketing como un motor de crecimiento predecible.' ), $t( 'We partner with companies that want to modernize their digital operations. Every solution is built for efficiency, scalability and real business impact.', 'Trabajamos con empresas que quieren modernizar su operación digital. Cada solución se diseña para la eficiencia, la escalabilidad y el impacto real en el negocio.' ) )
		. $cards(
			array(
				array( $t( 'Performance marketing', 'Performance marketing' ), $t( 'Google, Meta, Amazon Ads, Reddit, TikTok and LinkedIn.', 'Google, Meta, Amazon Ads, Reddit, TikTok y LinkedIn.' ) ),
				array( $t( 'AI assistants and automation', 'Asistentes de IA y automatización' ), $t( 'Workflows with n8n, APIs and LLMs.', 'Flujos con n8n, APIs y LLMs.' ) ),
				array( $t( 'Analytics and tracking', 'Analítica y medición' ), $t( 'GA4, BigQuery and dashboards.', 'GA4, BigQuery y dashboards.' ) ),
				array( $t( 'AI SEO and AEO', 'SEO con IA y AEO' ), $t( 'Visibility in Google and AI search engines.', 'Visibilidad en Google y en buscadores con IA.' ) ),
				array( $t( 'Websites and funnels', 'Sitios web y embudos' ), $t( 'Built for conversion from the first visit.', 'Pensados para convertir desde la primera visita.' ) ),
			)
		),
		'',
		'what-we-do'
	);

	// Cómo trabajamos.
	$html .= flmm_section(
		flmm_sec_head( $t( 'How we work', 'Cómo trabajamos' ), $t( 'A senior extension of your team.', 'Una extensión senior de tu equipo.' ), $t( 'We design and implement solutions that reduce operational friction, improve decision-making and let teams scale without increasing headcount.', 'Diseñamos e implementamos soluciones que reducen la fricción operativa, mejoran la toma de decisiones y permiten escalar sin sumar personas al equipo.' ) )
		. $cards(
			array(
				array( $t( 'Strategy first', 'Primero la estrategia' ), $t( 'Execution comes second, with clear goals.', 'La ejecución viene después, con metas claras.' ) ),
				array( $t( 'Data over assumptions', 'Datos antes que suposiciones' ), $t( 'Decisions backed by reliable measurement.', 'Decisiones respaldadas por una medición confiable.' ) ),
				array( $t( 'Automation over manual work', 'Automatización antes que trabajo manual' ), $t( 'Less repetitive work, more time for what matters.', 'Menos trabajo repetitivo y más tiempo para lo importante.' ) ),
				array( $t( 'Long-term systems', 'Sistemas de largo plazo' ), $t( 'Not short-term hacks.', 'No atajos de corto plazo.' ) ),
			)
		),
		'is-surface'
	);

	// Con quién trabajamos.
	$who = '';
	foreach ( array(
		array( 'Better performance from paid media', 'Mejor rendimiento de sus medios pagados' ),
		array( 'Clear and reliable analytics', 'Analítica clara y confiable' ),
		array( 'Smarter use of AI and automation', 'Un uso más inteligente de la IA y la automatización' ),
		array( 'Stronger digital foundations for growth', 'Bases digitales más sólidas para crecer' ),
	) as $item ) {
		$who .= flmm_bo( 'list-item' ) . '<li>' . $t( $item[0], $item[1] ) . '</li><!-- /wp:list-item -->';
	}
	$html .= flmm_section(
		flmm_sec_head( $t( 'Who we work with', 'Con quién trabajamos' ), $t( 'Startups, SMBs and growing companies.', 'Startups, pymes y empresas en crecimiento.' ), $t( 'Across the US and international markets, for teams that need:', 'En EE. UU. y otros mercados, para equipos que necesitan:' ) )
		. flmm_bo( 'list', array( 'className' => 'is-style-dots flmm-who' ) ) . '<ul class="wp-block-list is-style-dots flmm-who">' . $who . '</ul><!-- /wp:list -->'
	);

	// Forma de pensar.
	$html .= flmm_section(
		flmm_sec_head( $t( 'Our mindset', 'Nuestra forma de pensar' ), $t( 'Efficiency, clarity and leverage.', 'Eficiencia, claridad y apalancamiento.' ), $t( 'Marketing is not just about visibility. Our goal is to help companies build digital systems that compound over time.', 'El marketing no se trata solo de visibilidad. Nuestro objetivo es ayudar a las empresas a construir sistemas digitales que rinden más con el tiempo.' ) )
		. $cards(
			array(
				array( $t( 'Spend smarter', 'Invertir mejor' ), $t( 'Budget where it moves revenue.', 'Presupuesto donde mueve los ingresos.' ) ),
				array( $t( 'Move faster', 'Avanzar más rápido' ), $t( 'Short cycles of testing and learning.', 'Ciclos cortos de prueba y aprendizaje.' ) ),
				array( $t( 'Decide better', 'Decidir mejor' ), $t( 'Fewer, cleaner signals.', 'Menos señales y más limpias.' ) ),
				array( $t( 'Compound over time', 'Rendir con el tiempo' ), $t( 'Systems that keep improving.', 'Sistemas que siguen mejorando.' ) ),
			)
		),
		'is-surface'
	);

	// Equipo y trayectoria (mismos datos del home).
	$html .= flmm_pattern_team( $lang, $home['team'] );
	$results         = $home['results'];
	$results['text'] = array(
		'en' => flmm_tx( $results['text'], 'en' ) . ' Based in Florida, USA, working remotely with teams worldwide.',
		'es' => flmm_tx( $results['text'], 'es' ) . ' Con base en Florida, EE. UU., y trabajo remoto con equipos de todo el mundo.',
	);
	$html .= flmm_pattern_results( $lang, $results );
	return $html;
}
