"""Contenido del informe "Tendencias de marketing 2027" / "Marketing Trends 2027".

Reglas: cada cifra lleva su fuente (número entre corchetes que remite a SOURCES).
No inventar datos. Sin raya larga. Español neutro con tú.
Las fuentes marcadas con verify=True se tomaron de resúmenes y hay que confirmarlas en la página
antes de publicar.
"""

SOURCES = [
    # n, nombre, fecha, url, verify
    (1, "Dentsu, Global Ad Spend Forecasts", "Dec 2026", "https://s3.amazonaws.com/media.mediapost.com/uploads/Dentsu_Global_Ad_Spend_Forecasts_Dec_2026.pdf", False),
    (2, "WPP Media, This Year Next Year (via exchange4media)", "Dec 2026", "https://www.exchange4media.com/advertising-news/wpp-tyny-report-global-ad-revenue-to-grow-11-this-year-85-in-2027-161058.html", True),
    (3, "WFA / Ebiquity, Global Media Budgets Survey 2027 (via PPC Land)", "Dec 2026", "https://ppc.land/only-37-of-global-brands-plan-bigger-media-budgets-for-2027-wfa-finds/", True),
    (4, "Search Engine Journal, AI Overviews field study (Agarwal and Sen, SSRN)", "2026", "https://www.searchenginejournal.com/ai-overviews-cut-organic-clicks-38-field-study-finds/573145/", True),
    (5, "Ahrefs, AI Overviews and click-through rate", "Feb 2026", "https://ahrefs.com/blog/ai-overviews-reduce-clicks-update/", True),
    (6, "Search Engine Land, AI Overviews share in the US (Comscore)", "2026", "https://searchengineland.com/google-ai-overviews-share-us-comscore-490381", True),
    (7, "OpenAI, New ways to buy ChatGPT ads", "Aug 2026", "https://openai.com/index/new-ways-to-buy-chatgpt-ads", True),
    (8, "Google, Ads in AI Mode expand globally", "Oct 2026", "https://blog.google/products/ads-commerce/ads-in-ai-mode-global/", True),
    (9, "Walmart Q3 FY27 advertising results (via Relevant Audience)", "Nov 2026", "https://www.relevantaudience.com/ecommerce-marketing/walmart-q3-fy27-advertising-walmart-connect/", True),
    (10, "IAB, Digital Video Ad Spend & Strategy Report", "Jul 2026", "https://s3.amazonaws.com/media.mediapost.com/uploads/2026_IAB_Digital_Video_Ad_Spend_and_Strategy_Full_Report.pdf", False),
    (11, "Google, Update on plans for Privacy Sandbox technologies", "Oct 2025", "https://privacysandbox.google.com/blog/update-on-plans-for-privacy-sandbox-technologies", True),
    (12, "Meta for Developers, Ads Insights API metric availability updates", "Oct 2025", "https://developers.facebook.com/blog/post/2025/10/16/ads-insights-api-metric-availability-updates/", True),
    (13, "AFS Law, State privacy changes taking effect in 2027", "2026", "https://www.afslaw.com/perspectives/privacy-counsel/new-year-new-rules-state-privacy-changes-taking-effect-2027", True),
    (14, "Basis, AI and the Future of Marketing 2026", "Aug 2026", "https://s3.amazonaws.com/media.mediapost.com/uploads/Basis2026AIstudy.pdf", False),
    (15, "Gartner, 2026 CMO Spend Survey", "May 2026", "https://gartner.com/en/newsroom/press-releases/2026-05-11-gartner-2026-cmo-spend-survey-finds-cmos-allocate-15-point-3-percent-of-marketing-budgets-to-ai-but-only-30-percent-are-ready-to-scale-ai-capabilities", True),
    (16, "Hogan Lovells, EU agrees to delay high-risk AI rules", "May 2026", "https://www.hoganlovells.com/en/publications/eu-legislators-agree-to-delay-for-highrisk-ai-rules", True),
]

# Cada sección: id, título, intro, datos (lista de (cifra, texto)), y "qué haría".
CONTENT = {
    "es": {
        "title": "Tendencias de marketing 2027",
        "subtitle": "Presupuestos, búsqueda con IA, anuncios en asistentes, retail media, TV conectada y medición: lo que cambia y qué hacer.",
        "edition": "Edición diciembre 2026",
        "by": "Por Alejandro Lovera, FL Marketing Management",
        "toc": "Contenido",
        "doing": "Qué haría yo",
        "sources_title": "Fuentes",
        "sources_note": "Las cifras citan su fuente entre corchetes. Las fechas son de publicación.",
        "intro_title": "Por qué armamos este informe",
        "intro": [
            "Cada diciembre llegan decenas de pronósticos. La mayoría dice lo mismo con otras palabras y casi ninguno baja a qué hacer con el presupuesto el lunes siguiente.",
            "Aquí junté los datos que sí están respaldados por una fuente y, en cada tema, lo que yo haría en una cuenta de una marca mediana en EE. UU. o Latinoamérica. Sin cifras inventadas: si un número no tiene fuente, no está.",
        ],
        "keys_title": "Lo más importante en 7 puntos",
        "keys": [
            "La inversión publicitaria global crece 6,3% en 2027 y el digital pasa del 70% por primera vez [1].",
            "La búsqueda pagada sigue creciendo (9,9% global) aunque la IA cambie cómo se busca [1].",
            "Los resúmenes de IA de Google le quitan clics al orgánico: aparecer en la respuesta importa tanto como el ranking [4][5].",
            "Los anuncios dentro de asistentes de IA ya son un canal real: ChatGPT Ads y los anuncios en AI Mode llegan a más países [7][8].",
            "Retail media es la categoría digital que más crece en 2027: 12,9% global [1].",
            "La medición se complica: cambian las ventanas de atribución y entran en vigor nuevas leyes de privacidad en EE. UU. [12][13].",
            "Casi todos los equipos usan IA, pero pocos tienen los datos ordenados para sacarle provecho [14].",
        ],
        "sections": [
            {
                "id": "budgets",
                "title": "1. Presupuestos: crece la torta, pero no para todos",
                "intro": "El mercado crece, pero los anunciantes están más cautos. El dinero nuevo se va casi todo a digital.",
                "stats": [
                    ("6,3%", "crecimiento de la inversión publicitaria global en 2027, hasta US$ 1,16 billones [1]."),
                    ("71,4%", "del gasto global será digital en 2027 (US$ 828.000 millones). El digital explica el 96,3% del crecimiento [1]."),
                    ("US$ 448.400 M", "inversión publicitaria en EE. UU. en 2027 (+6,4%). Dentro del digital: retail media +16,7%, búsqueda pagada +12,3%, social +10,4% [1]."),
                    ("37%", "de los anunciantes multinacionales planea invertir más en medios en 2027, frente a 46% un año antes [3]."),
                ],
                "doing": [
                    "Planificar 2027 con dos escenarios de presupuesto, no uno. Si el mercado se enfría, saber de antemano qué se corta primero.",
                    "Mover presupuesto hacia los canales donde ya se mide venta, no solo clics: búsqueda, retail media y campañas con conversiones reales.",
                    "Para marcas en Latinoamérica: el único país de la región con pronóstico detallado es Brasil (+6,5%) [1]. En el resto, usar los datos propios de la cuenta como guía.",
                ],
            },
            {
                "id": "ai-search",
                "title": "2. Búsqueda con IA: menos clics, más respuestas",
                "intro": "Google sigue siendo el lugar donde se busca, pero cada vez más búsquedas terminan en un resumen de IA y no en un clic.",
                "stats": [
                    ("38%", "menos clics orgánicos en búsquedas con resumen de IA, según un experimento con 1.065 usuarios en EE. UU. [4]."),
                    ("58%", "menos CTR para el primer resultado cuando aparece un AI Overview (estudio correlacional) [5]."),
                    ("4 de 10", "búsquedas de escritorio en EE. UU. mostraron un AI Overview en junio de 2026 [6]."),
                    ("9,9%", "crecimiento de la búsqueda pagada global en 2027. La IA amplía dónde se busca, no reemplaza la búsqueda [1]."),
                ],
                "doing": [
                    "Medir la visibilidad en las respuestas de IA, no solo el ranking. Si no apareces en ChatGPT, Gemini o los AI Overviews, estás perdiendo demanda que no se ve en Analytics.",
                    "Escribir contenido que responda directo en las primeras líneas, con datos y fuentes, y con FAQ. Es lo que citan los modelos.",
                    "Revisar qué páginas perdieron clics pero no posiciones: ahí está el efecto de los resúmenes de IA.",
                ],
            },
            {
                "id": "ai-ads",
                "title": "3. Anuncios dentro de los asistentes de IA",
                "intro": "Pasó de prueba a canal. En 2027 va a ser parte del plan de medios de cualquier marca que ya invierte en búsqueda.",
                "stats": [
                    ("US$ 1.000 M", "ingresos anualizados de ChatGPT Ads, disponible en más de 40 países, con compra autoservicio en expansión [7]."),
                    ("AI Mode", "Google lleva sus anuncios en AI Mode a más países (Brasil y México previstos) y las campañas de Search, Shopping y Performance Max entran automáticamente [8]."),
                ],
                "doing": [
                    "Probar ChatGPT Ads con un presupuesto acotado y medirlo igual que búsqueda: costo por lead o por venta, no impresiones.",
                    "Revisar los términos de búsqueda y los activos de Performance Max: ahora también se muestran dentro de respuestas de IA, sin opción de excluirlas por separado [8].",
                    "Preparar anuncios y landings que respondan preguntas, no solo palabras clave.",
                ],
            },
            {
                "id": "retail",
                "title": "4. Retail media y comercio",
                "intro": "Es la categoría digital que más crece. Y la compra se acerca al anuncio.",
                "stats": [
                    ("12,9%", "crecimiento de retail media global en 2027, hasta unos US$ 251.600 millones [1]."),
                    ("16,7%", "crecimiento de retail media en EE. UU. en 2027, el más alto del digital [1]."),
                    ("36%", "creció Walmart Connect en EE. UU. en su tercer trimestre fiscal 2027 [9]."),
                ],
                "doing": [
                    "Si vendes en Amazon, Walmart o Mercado Libre, tratar el retail media como un canal de performance con su propio presupuesto y sus propias métricas.",
                    "Cuidar el feed de productos: precios, stock y fotos. Cada vez más anuncios llevan directo a la compra y un error en el feed llega al cliente.",
                    "Cruzar los datos de retail media con las ventas totales para ver si suma ventas nuevas o solo cambia de canal las que ya tenías.",
                ],
            },
            {
                "id": "ctv",
                "title": "5. TV conectada y video",
                "intro": "La TV tradicional se estanca y el streaming se queda con el crecimiento.",
                "stats": [
                    ("6,9%", "crecimiento de la TV conectada (CTV) global en 2027. La TV total crece solo 0,4% [1]."),
                    ("US$ 81.900 M", "inversión en video digital en EE. UU. en 2026 (+11%). El video en redes sociales ya superó a la CTV [10]."),
                ],
                "doing": [
                    "Probar CTV con objetivos claros de alcance y medir el efecto en búsquedas de marca y tráfico directo, no en clics.",
                    "Reusar el material de video de redes para pantalla grande, adaptado. No hace falta producir un spot de TV para empezar.",
                ],
            },
            {
                "id": "social",
                "title": "6. Redes sociales y creadores",
                "intro": "Social sigue creciendo de dos dígitos, empujado por video corto, creadores y compra dentro de la app.",
                "stats": [
                    ("US$ 241.500 M", "inversión global en social pagado en 2027 (+11%) [1]."),
                    ("10,4%", "crecimiento de social en EE. UU. en 2027 [1]."),
                ],
                "doing": [
                    "Probar creativos nuevos todas las semanas. En Meta y TikTok la segmentación es cada vez más automática y el creativo es la palanca principal.",
                    "Trabajar con creadores pequeños del nicho antes que con uno grande: más contenido, más pruebas, menos riesgo.",
                ],
            },
            {
                "id": "measurement",
                "title": "7. Medición y privacidad",
                "intro": "Medir bien se vuelve más difícil y más importante a la vez.",
                "stats": [
                    ("Cookies", "Google retiró las tecnologías de Privacy Sandbox y las cookies de terceros siguen activas en Chrome [11]."),
                    ("7 y 28 días", "Meta dejó de entregar en su API las ventanas de atribución de 7 y 28 días por vista desde enero de 2026 [12]."),
                    ("1 de enero de 2027", "entran en vigor las leyes de privacidad de Luisiana y Oklahoma, y California exige que los navegadores ofrezcan una señal de exclusión [13]."),
                    ("9,5%", "crecimiento de la compra programática global en 2027 [1]."),
                ],
                "doing": [
                    "Mandar las conversiones desde el servidor (Conversions API, conversiones mejoradas) y no depender solo del píxel.",
                    "Revisar el banner de cookies y el Consent Mode antes de enero, sobre todo si tienes clientes en estados con leyes nuevas.",
                    "Dejar de comparar plataformas con su propia atribución. Usar una sola fuente de verdad (CRM o tienda) y, si el presupuesto lo justifica, un modelo de mix de medios.",
                ],
            },
            {
                "id": "ai-teams",
                "title": "8. IA en los equipos de marketing",
                "intro": "Usar IA ya no es diferencial. Lo que separa a los equipos es tener datos y procesos listos para aprovecharla.",
                "stats": [
                    ("98,4%", "de los profesionales de marketing usa IA generativa o agentes en su trabajo, y 61,4% la usa todos los días [14]."),
                    ("13%", "describe sus datos propios como completos y bien estructurados [14]."),
                    ("15,3%", "del presupuesto de marketing se destina a IA, según CMOs encuestados por Gartner [15]."),
                ],
                "doing": [
                    "Antes de sumar herramientas, ordenar los datos: eventos de conversión bien definidos, CRM limpio y nombres de campañas consistentes.",
                    "Automatizar primero lo repetitivo y medible: reportes, alertas de presupuesto, respuestas a leads. Ahí el ahorro se ve rápido.",
                    "Dejar siempre una revisión humana en lo que sale publicado con tu marca.",
                ],
            },
        ],
        "calendar_title": "Fechas para anotar en 2027",
        "calendar": [
            ("1 de enero", "Entran en vigor las leyes de privacidad de Luisiana y Oklahoma; California exige señal de exclusión en navegadores [13]."),
            ("1 de mayo", "Entra en vigor la ley de privacidad de Alabama [13]."),
            ("2 de diciembre", "Comienzan en la UE las obligaciones de la Ley de IA para sistemas de alto riesgo independientes [16]."),
        ],
        "checklist_title": "Checklist para enero de 2027",
        "checklist": [
            "Presupuesto 2027 con dos escenarios y un orden claro de recortes.",
            "Conversiones enviadas desde el servidor en Google y Meta.",
            "Banner de cookies y Consent Mode revisados.",
            "Medición de visibilidad en ChatGPT, Gemini y AI Overviews.",
            "Páginas clave con respuestas directas, datos con fuente y FAQ.",
            "Prueba acotada de ChatGPT Ads o anuncios en AI Mode.",
            "Feed de productos revisado si vendes online.",
            "Plan de creativos semanal para Meta y TikTok.",
            "Una sola fuente de verdad para medir ventas.",
            "Procesos repetitivos identificados para automatizar.",
        ],
        "about_title": "Sobre FL Marketing Management",
        "about": "Somos una consultora de marketing con base en Florida. Trabajamos performance (Google, Meta, TikTok, LinkedIn, Amazon Ads y ChatGPT Ads), SEO y AEO, analítica y automatización con IA para marcas en EE. UU. y Latinoamérica.",
        "cta": "¿Quieres revisar cómo aplican estos cambios a tu cuenta? Escríbenos a hello@flmarketingmanagement.com o entra a flmarketingmanagement.com/es/contacto/.",
    },
    "en": {
        "title": "Marketing Trends 2027",
        "subtitle": "Budgets, AI search, ads inside AI assistants, retail media, connected TV and measurement: what changes and what to do.",
        "edition": "December 2026 edition",
        "by": "By Alejandro Lovera, FL Marketing Management",
        "toc": "Contents",
        "doing": "What I would do",
        "sources_title": "Sources",
        "sources_note": "Figures cite their source in brackets. Dates are publication dates.",
        "intro_title": "Why we put this report together",
        "intro": [
            "Every December brings dozens of forecasts. Most say the same thing in different words, and almost none get down to what to do with the budget the following Monday.",
            "Here I gathered the data that is backed by a source and, for each topic, what I would do in the account of a mid-size brand in the US or Latin America. No made-up numbers: if a figure has no source, it is not here.",
        ],
        "keys_title": "The 7 things that matter most",
        "keys": [
            "Global ad spend grows 6.3% in 2027 and digital passes 70% for the first time [1].",
            "Paid search keeps growing (9.9% globally) even as AI changes how people search [1].",
            "Google's AI summaries take clicks away from organic results: showing up in the answer matters as much as ranking [4][5].",
            "Ads inside AI assistants are now a real channel: ChatGPT Ads and ads in AI Mode reach more countries [7][8].",
            "Retail media is the fastest-growing digital category in 2027: 12.9% globally [1].",
            "Measurement gets harder: attribution windows change and new US privacy laws take effect [12][13].",
            "Almost every team uses AI, but few have their data in order to get value from it [14].",
        ],
        "sections": [
            {
                "id": "budgets",
                "title": "1. Budgets: the pie grows, but not for everyone",
                "intro": "The market grows, but advertisers are more cautious. Almost all new money goes to digital.",
                "stats": [
                    ("6.3%", "growth in global ad spend in 2027, to US$1.16 trillion [1]."),
                    ("71.4%", "of global spend will be digital in 2027 (US$828 billion). Digital accounts for 96.3% of the growth [1]."),
                    ("US$448.4B", "US ad spend in 2027 (+6.4%). Within digital: retail media +16.7%, paid search +12.3%, social +10.4% [1]."),
                    ("37%", "of multinational advertisers plan to spend more on media in 2027, down from 46% a year earlier [3]."),
                ],
                "doing": [
                    "Plan 2027 with two budget scenarios, not one. If the market cools, know in advance what gets cut first.",
                    "Shift budget toward channels where you already measure sales, not just clicks: search, retail media and campaigns with real conversions.",
                    "For brands in Latin America: the only country in the region with a detailed forecast is Brazil (+6.5%) [1]. Elsewhere, use your own account data as the guide.",
                ],
            },
            {
                "id": "ai-search",
                "title": "2. AI search: fewer clicks, more answers",
                "intro": "Google is still where people search, but more and more searches end in an AI summary instead of a click.",
                "stats": [
                    ("38%", "fewer organic clicks on searches with an AI summary, in an experiment with 1,065 US users [4]."),
                    ("58%", "lower CTR for the first result when an AI Overview appears (correlational study) [5]."),
                    ("4 in 10", "US desktop searches showed an AI Overview in June 2026 [6]."),
                    ("9.9%", "growth in global paid search in 2027. AI expands where people search, it does not replace search [1]."),
                ],
                "doing": [
                    "Measure visibility in AI answers, not just rankings. If you do not show up in ChatGPT, Gemini or AI Overviews, you are losing demand that never appears in Analytics.",
                    "Write content that answers directly in the first lines, with data, sources and FAQs. That is what the models cite.",
                    "Check which pages lost clicks but not positions: that is the AI summary effect.",
                ],
            },
            {
                "id": "ai-ads",
                "title": "3. Ads inside AI assistants",
                "intro": "It went from test to channel. In 2027 it will be part of the media plan for any brand that already invests in search.",
                "stats": [
                    ("US$1B", "annualized revenue for ChatGPT Ads, available in more than 40 countries, with self-serve buying expanding [7]."),
                    ("AI Mode", "Google is taking ads in AI Mode to more countries (Brazil and Mexico planned), and Search, Shopping and Performance Max campaigns are included automatically [8]."),
                ],
                "doing": [
                    "Test ChatGPT Ads with a capped budget and measure it like search: cost per lead or per sale, not impressions.",
                    "Review search terms and Performance Max assets: they now also show inside AI answers, with no separate opt-out [8].",
                    "Build ads and landing pages that answer questions, not just keywords.",
                ],
            },
            {
                "id": "retail",
                "title": "4. Retail media and commerce",
                "intro": "It is the fastest-growing digital category. And the purchase is moving closer to the ad.",
                "stats": [
                    ("12.9%", "growth in global retail media in 2027, to about US$251.6 billion [1]."),
                    ("16.7%", "growth in US retail media in 2027, the highest in digital [1]."),
                    ("36%", "growth for Walmart Connect in the US in its third fiscal quarter of 2027 [9]."),
                ],
                "doing": [
                    "If you sell on Amazon, Walmart or Mercado Libre, treat retail media as a performance channel with its own budget and metrics.",
                    "Take care of your product feed: prices, stock and photos. More and more ads lead straight to checkout, and a feed error reaches the customer.",
                    "Compare retail media data with total sales to see whether it adds new sales or just moves existing ones to another channel.",
                ],
            },
            {
                "id": "ctv",
                "title": "5. Connected TV and video",
                "intro": "Traditional TV stalls and streaming takes the growth.",
                "stats": [
                    ("6.9%", "growth in global connected TV (CTV) in 2027. Total TV grows only 0.4% [1]."),
                    ("US$81.9B", "US digital video ad spend in 2026 (+11%). Social video has already passed CTV [10]."),
                ],
                "doing": [
                    "Test CTV with clear reach goals and measure the effect on branded search and direct traffic, not clicks.",
                    "Reuse your social video for the big screen, adapted. You do not need a TV spot to get started.",
                ],
            },
            {
                "id": "social",
                "title": "6. Social media and creators",
                "intro": "Social keeps growing at double digits, driven by short video, creators and in-app shopping.",
                "stats": [
                    ("US$241.5B", "global paid social spend in 2027 (+11%) [1]."),
                    ("10.4%", "growth in US social in 2027 [1]."),
                ],
                "doing": [
                    "Test new creative every week. On Meta and TikTok targeting is increasingly automated, and creative is the main lever.",
                    "Work with small niche creators before one big one: more content, more tests, less risk.",
                ],
            },
            {
                "id": "measurement",
                "title": "7. Measurement and privacy",
                "intro": "Measuring well becomes harder and more important at the same time.",
                "stats": [
                    ("Cookies", "Google retired its Privacy Sandbox technologies, and third-party cookies remain enabled in Chrome [11]."),
                    ("7 and 28 days", "Meta stopped returning the 7-day and 28-day view attribution windows in its API from January 2026 [12]."),
                    ("January 1, 2027", "the Louisiana and Oklahoma privacy laws take effect, and California requires browsers to offer an opt-out signal [13]."),
                    ("9.5%", "growth in global programmatic buying in 2027 [1]."),
                ],
                "doing": [
                    "Send conversions from the server (Conversions API, enhanced conversions) and do not rely on the pixel alone.",
                    "Review your cookie banner and Consent Mode before January, especially if you have customers in states with new laws.",
                    "Stop comparing platforms by their own attribution. Use a single source of truth (CRM or store) and, if the budget justifies it, a media mix model.",
                ],
            },
            {
                "id": "ai-teams",
                "title": "8. AI in marketing teams",
                "intro": "Using AI is no longer an edge. What separates teams is having data and processes ready to get value from it.",
                "stats": [
                    ("98.4%", "of marketing professionals use generative AI or agents at work, and 61.4% use it every day [14]."),
                    ("13%", "describe their first-party data as extensive and well structured [14]."),
                    ("15.3%", "of marketing budgets goes to AI, according to CMOs surveyed by Gartner [15]."),
                ],
                "doing": [
                    "Before adding tools, get the data in order: well-defined conversion events, a clean CRM and consistent campaign names.",
                    "Automate the repetitive, measurable work first: reports, budget alerts, lead replies. That is where savings show up fast.",
                    "Always keep a human review on anything published under your brand.",
                ],
            },
        ],
        "calendar_title": "Dates to note in 2027",
        "calendar": [
            ("January 1", "Louisiana and Oklahoma privacy laws take effect; California requires an opt-out signal in browsers [13]."),
            ("May 1", "Alabama's privacy law takes effect [13]."),
            ("December 2", "EU AI Act obligations for stand-alone high-risk systems begin [16]."),
        ],
        "checklist_title": "Checklist for January 2027",
        "checklist": [
            "2027 budget with two scenarios and a clear cut order.",
            "Conversions sent from the server in Google and Meta.",
            "Cookie banner and Consent Mode reviewed.",
            "Visibility tracked in ChatGPT, Gemini and AI Overviews.",
            "Key pages with direct answers, sourced data and FAQs.",
            "A capped test of ChatGPT Ads or ads in AI Mode.",
            "Product feed reviewed if you sell online.",
            "A weekly creative plan for Meta and TikTok.",
            "A single source of truth to measure sales.",
            "Repetitive processes identified for automation.",
        ],
        "about_title": "About FL Marketing Management",
        "about": "We are a marketing consultancy based in Florida. We run performance (Google, Meta, TikTok, LinkedIn, Amazon Ads and ChatGPT Ads), SEO and AEO, analytics and AI automation for brands in the US and Latin America.",
        "cta": "Want to see how these changes apply to your account? Email hello@flmarketingmanagement.com or visit flmarketingmanagement.com/contact-us/.",
    },
}
