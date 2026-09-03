<?php
/**
 * T2 Network & Studios — Frontend
 * -------------------------------
 * Página única (landing) construida con HTML5 semántico + PHP de plantillado.
 * No hay backend real: los arrays de abajo solo evitan repetir marcado y
 * facilitan mantener el contenido en un único lugar.
 */

$year = date('Y');

/** Logo / marca — no existe un archivo de logo en el proyecto, así que se
 *  construye una marca tipográfica en SVG inline (hereda los colores de
 *  marca vía variables CSS, así que cambiar la paleta actualiza el logo). */
function t2_logo_mark(int $size = 44): string
{
    return '<svg class="logo-mark" width="' . $size . '" height="' . $size . '" viewBox="0 0 64 64" role="img" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="logoGradient" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" style="stop-color:var(--brand-teal)" />
                <stop offset="1" style="stop-color:var(--brand-indigo)" />
            </linearGradient>
        </defs>
        <rect x="1.5" y="1.5" width="61" height="61" rx="16" fill="url(#logoGradient)" />
        <rect x="1.5" y="1.5" width="61" height="61" rx="16" fill="none" style="stroke:rgba(255,255,255,.28)" stroke-width="1" />
        <text x="32" y="43" text-anchor="middle" font-family="\'Space Grotesk\', sans-serif" font-weight="700" font-size="26" fill="#04070a">T2</text>
        <rect x="45" y="9" width="8" height="8" rx="2" style="fill:var(--brand-gold)" />
    </svg>';
}

/** Cubo isométrico decorativo (motivo "voxel" sutil para el fondo del hero). */
function t2_deco_cube(string $extraClass = ''): string
{
    return '<svg class="deco-cube ' . $extraClass . '" viewBox="0 0 100 116" aria-hidden="true" focusable="false">
        <polygon points="50,2 97,26 50,50 3,26" />
        <polygon points="3,26 50,50 50,113 3,89" />
        <polygon points="97,26 50,50 50,113 97,89" />
    </svg>';
}

/** Íconos de trazo (24x24) reutilizados en tarjetas y bloques. */
function t2_icon(string $name): string
{
    $paths = [
        'server'   => '<rect x="3" y="4" width="18" height="6.5" rx="1.6"/><rect x="3" y="13.5" width="18" height="6.5" rx="1.6"/><circle cx="7" cy="7.25" r="0.9" fill="currentColor" stroke="none"/><circle cx="7" cy="16.75" r="0.9" fill="currentColor" stroke="none"/>',
        'code'     => '<polyline points="9 8 4 12 9 16"/><polyline points="15 8 20 12 15 16"/><line x1="13.5" y1="5.5" x2="10.5" y2="18.5"/>',
        'network'  => '<circle cx="6" cy="6" r="2.6"/><circle cx="18" cy="6" r="2.6"/><circle cx="12" cy="18" r="2.6"/><path d="M8.2 7.6 10.6 15.6M15.8 7.6 13.4 15.6M8.6 6H15.4"/>',
        'gauge'    => '<path d="M4 15a8 8 0 1 1 16 0"/><path d="M12 15 16 9"/><circle cx="12" cy="15" r="1" fill="currentColor" stroke="none"/>',
        'layers'   => '<polygon points="12 3 21 8 12 13 3 8"/><polyline points="3 13 12 18 21 13"/><polyline points="3 17.5 12 22 21 17.5"/>',
        'grid'     => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.4"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.4"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.4"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.4"/>',
        'gem'      => '<path d="M4 9 8 3h8l4 6-9.5 12z"/><path d="M4 9h16M9.2 3 8 9l4 12 4-12-1.2-6M8 9h8"/>',
        'sliders'  => '<line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="9" cy="6" r="2" fill="var(--card-bg,#0e1420)"/><circle cx="16" cy="12" r="2" fill="var(--card-bg,#0e1420)"/><circle cx="7" cy="18" r="2" fill="var(--card-bg,#0e1420)"/>',
        'bolt'     => '<polygon points="13 2 4 14 11 14 10 22 20 9 13 9"/>',
        'trending' => '<polyline points="3 17 10 10 14 14 21 6"/><polyline points="15 6 21 6 21 12"/>',
        'badge'    => '<circle cx="12" cy="9" r="5.5"/><path d="M8.5 13.5 7 21l5-2.6L17 21l-1.5-7.5"/>',
        'compass'  => '<circle cx="12" cy="12" r="9"/><polygon points="14.8 9.2 13.2 14.8 9.2 14.8 10.8 9.2"/>',
        'clipboard'=> '<rect x="5" y="4" width="14" height="17" rx="2"/><rect x="8.5" y="2.4" width="7" height="3.4" rx="1"/><line x1="8" y1="11" x2="16" y2="11"/><line x1="8" y1="15" x2="16" y2="15"/>',
        'hammer'   => '<path d="M14.5 5.5 18.5 9.5 16 12 12 8z"/><path d="M13 9 4 18l2 2 9-9"/>',
        'check'    => '<circle cx="12" cy="12" r="9"/><polyline points="8 12.5 11 15.5 16 9"/>',
        'rocket'   => '<path d="M12 2c3 1.5 5 5 5 9.5-1 1-2.3 2-3.5 2.5H10.5C9.3 13.5 8 12.5 7 11.5 7 7 9 3.5 12 2z"/><circle cx="12" cy="9.5" r="1.6"/><path d="M9 15.5 6.5 21l3.2-1.6M15 15.5l2.5 5.5-3.2-1.6"/>',
        'menu'     => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/>',
        'close'    => '<line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/>',
        'arrow'    => '<line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/>',
        'chevron'  => '<polyline points="6 15 12 9 18 15"/>',
        'target'   => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="0.8" fill="currentColor" stroke="none"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
}

$navLinks = [
    ['href' => '#inicio',    'label' => 'Inicio'],
    ['href' => '#servicios', 'label' => 'Servicios'],
    ['href' => '#nosotros',  'label' => 'Nosotros'],
    ['href' => '#filosofia', 'label' => 'Filosofía'],
    ['href' => '#proceso',   'label' => 'Proceso'],
    ['href' => '#contacto',  'label' => 'Contacto'],
];

$indicadores = [
    ['icon' => 'code',    'title' => 'Desarrollo especializado',   'text' => 'Plugins y sistemas construidos a medida.'],
    ['icon' => 'server',  'title' => 'Configuración profesional',  'text' => 'Puesta en marcha cuidada de cada servidor.'],
    ['icon' => 'gauge',   'title' => 'Optimización',                'text' => 'Rendimiento y estabilidad como prioridad.'],
    ['icon' => 'layers',  'title' => 'Sistemas personalizados',     'text' => 'Rangos, economía, tiendas, quests y más.'],
];

$servicios = [
    ['icon' => 'server',  'title' => 'Creación de servidores',    'text' => 'Configuración y puesta en marcha de servidores Minecraft Java y Bedrock.'],
    ['icon' => 'code',    'title' => 'Desarrollo personalizado',  'text' => 'Plugins, sistemas y funcionalidades diseñadas específicamente para cada proyecto.'],
    ['icon' => 'network', 'title' => 'Redes de servidores',       'text' => 'Configuración de Velocity, BungeeCord y Waterfall.'],
    ['icon' => 'gauge',   'title' => 'Optimización',              'text' => 'Mejora del rendimiento, la estabilidad y la eficiencia del servidor.'],
    ['icon' => 'layers',  'title' => 'Sistemas personalizados',   'text' => 'Rangos, economía, tiendas, quests, jobs, crates, NPCs, GUIs, scoreboards y mucho más.'],
    ['icon' => 'grid',    'title' => 'Modalidades',               'text' => 'Configuración y desarrollo para diferentes modalidades de Minecraft.'],
];

$modalidades = [
    'Survival', 'Survival RPG', 'SkyBlock', 'OneBlock', 'BoxPvP', 'Practice',
    'Lifesteal', 'Prison', 'Factions', 'KitPvP', 'BedWars', 'SkyWars', 'UHC',
    'Pixelmon', 'Cobblemon', 'Earth SMP', 'Towny', 'Creative', 'Anarchy',
];

$porQue = [
    ['icon' => 'gem',      'title' => 'Calidad',           'text' => 'Cada proyecto recibe atención al detalle.'],
    ['icon' => 'sliders',  'title' => 'Personalización',   'text' => 'Adaptamos las soluciones a las necesidades reales del proyecto.'],
    ['icon' => 'bolt',     'title' => 'Rendimiento',       'text' => 'Priorizamos la estabilidad y la optimización.'],
    ['icon' => 'trending', 'title' => 'Escalabilidad',     'text' => 'Construimos pensando en el crecimiento futuro.'],
    ['icon' => 'badge',    'title' => 'Profesionalismo',   'text' => 'Trabajamos con organización, comunicación y compromiso.'],
];

$proceso = [
    ['n' => '01', 'icon' => 'compass',   'title' => 'Analizamos',    'text' => 'Comprendemos la idea y las necesidades del proyecto.'],
    ['n' => '02', 'icon' => 'clipboard', 'title' => 'Planificamos',  'text' => 'Definimos las funcionalidades y la arquitectura necesarias.'],
    ['n' => '03', 'icon' => 'hammer',    'title' => 'Desarrollamos', 'text' => 'Construimos y configuramos las soluciones.'],
    ['n' => '04', 'icon' => 'check',     'title' => 'Probamos',      'text' => 'Comprobamos estabilidad, rendimiento y funcionamiento.'],
    ['n' => '05', 'icon' => 'rocket',    'title' => 'Entregamos',    'text' => 'El proyecto queda preparado para crecer.'],
];

$faviconSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2dd8c6"/><stop offset="1" stop-color="#5b6ee8"/></linearGradient></defs><rect width="64" height="64" rx="14" fill="url(#g)"/><text x="32" y="43" font-family="Arial, sans-serif" font-weight="700" font-size="27" fill="#05070c" text-anchor="middle">T2</text></svg>';
$favicon = 'data:image/svg+xml,' . rawurlencode($faviconSvg);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>T2 Network & Studios — Servidores y experiencias Minecraft profesionales</title>
<meta name="description" content="T2 Network & Studios transforma ideas en servidores y experiencias de Minecraft profesionales, estables, personalizadas y preparadas para crecer.">
<meta name="theme-color" content="#05070c">
<meta property="og:title" content="T2 Network & Studios">
<meta property="og:description" content="Creación, configuración, desarrollo y optimización profesional de servidores y redes de Minecraft.">
<meta property="og:type" content="website">
<link rel="icon" href="<?php echo $favicon; ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="#inicio" class="brand" aria-label="T2 Network & Studios — inicio">
            <?php echo t2_logo_mark(42); ?>
            <span class="brand-text">
                <span class="brand-name">T2</span>
                <span class="brand-sub">Network &amp; Studios</span>
            </span>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Navegación principal">
            <ul>
                <?php foreach ($navLinks as $link): ?>
                <li><a href="<?php echo $link['href']; ?>"><?php echo $link['label']; ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="#contacto" class="btn btn-primary btn-sm">Solicitar servicio</a>
            <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav">
                <?php echo t2_icon('menu'); ?>
            </button>
        </div>
    </div>
</header>

<main id="contenido">

    <!-- ============ HERO ============ -->
    <section class="hero" id="inicio">
        <div class="hero-bg" aria-hidden="true">
            <div class="hero-grid"></div>
            <div class="hero-glow hero-glow-a"></div>
            <div class="hero-glow hero-glow-b"></div>
            <?php echo t2_deco_cube('cube-1'); ?>
            <?php echo t2_deco_cube('cube-2'); ?>
            <?php echo t2_deco_cube('cube-3'); ?>
        </div>

        <div class="container hero-inner">
            <div class="hero-logo reveal" data-reveal>
                <span class="hero-logo-ring"><?php echo t2_logo_mark(84); ?></span>
            </div>

            <h1 class="hero-title reveal" data-reveal data-reveal-delay="1">
                Construimos experiencias.<br>
                <span class="text-gradient">Desarrollamos posibilidades.</span>
            </h1>

            <p class="hero-text reveal" data-reveal data-reveal-delay="2">
                T2 Network &amp; Studios transforma ideas en servidores y experiencias de Minecraft
                profesionales, estables, personalizadas y preparadas para crecer.
            </p>

            <div class="hero-actions reveal" data-reveal data-reveal-delay="3">
                <a href="#servicios" class="btn btn-primary">Explorar servicios</a>
                <a href="#contacto" class="btn btn-ghost">Trabajar con T2</a>
            </div>
        </div>

        <a href="#presentacion" class="scroll-cue" aria-label="Desplázate hacia abajo">
            <?php echo t2_icon('chevron'); ?>
        </a>
    </section>

    <!-- ============ PRESENTACIÓN ============ -->
    <section class="section presentation" id="presentacion">
        <div class="container">
            <div class="section-head reveal" data-reveal>
                <span class="eyebrow">T2 Network &amp; Studios</span>
                <h2>Más que un servidor. Construimos proyectos.</h2>
                <p class="section-lead">
                    T2 Network &amp; Studios ofrece soluciones profesionales para comunidades y proyectos
                    de Minecraft, combinando desarrollo, configuración, optimización y creatividad para
                    convertir una idea en una experiencia completa.
                </p>
            </div>

            <div class="indicator-grid">
                <?php foreach ($indicadores as $i => $item): ?>
                <div class="indicator-card reveal" data-reveal data-reveal-delay="<?php echo $i % 4; ?>">
                    <span class="indicator-icon"><?php echo t2_icon($item['icon']); ?></span>
                    <h3><?php echo $item['title']; ?></h3>
                    <p><?php echo $item['text']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ SERVICIOS ============ -->
    <section class="section services" id="servicios">
        <div class="container">
            <div class="section-head reveal" data-reveal>
                <span class="eyebrow">Lo que hacemos</span>
                <h2>Nuestros servicios</h2>
                <p class="section-lead">Un catálogo de soluciones pensado para cubrir todo el ciclo de vida de un proyecto de Minecraft.</p>
            </div>

            <div class="services-grid">
                <?php foreach ($servicios as $i => $s): ?>
                <article class="service-card reveal" data-reveal data-reveal-delay="<?php echo $i % 3; ?>">
                    <span class="service-icon"><?php echo t2_icon($s['icon']); ?></span>
                    <h3><?php echo $s['title']; ?></h3>
                    <p><?php echo $s['text']; ?></p>
                    <span class="service-card-glow" aria-hidden="true"></span>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ MODALIDADES ============ -->
    <section class="section modes" id="modalidades">
        <div class="container">
            <div class="section-head reveal" data-reveal>
                <span class="eyebrow">Versatilidad</span>
                <h2>Modalidades con las que trabajamos</h2>
                <p class="section-lead">Nos adaptamos al formato de tu proyecto, sin importar el estilo de juego que necesite.</p>
            </div>

            <ul class="modes-grid reveal" data-reveal aria-label="Modalidades de Minecraft">
                <?php foreach ($modalidades as $i => $m): ?>
                <li class="mode-pill" style="--d: <?php echo $i; ?>"><?php echo $m; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ============ POR QUÉ T2 ============ -->
    <section class="section why">
        <div class="container">
            <div class="section-head reveal" data-reveal>
                <span class="eyebrow">Nuestro compromiso</span>
                <h2>¿Por qué trabajar con T2?</h2>
            </div>

            <div class="why-grid">
                <?php foreach ($porQue as $i => $w): ?>
                <div class="why-card reveal" data-reveal data-reveal-delay="<?php echo $i % 3; ?>">
                    <span class="why-icon"><?php echo t2_icon($w['icon']); ?></span>
                    <h3><?php echo $w['title']; ?></h3>
                    <p><?php echo $w['text']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ NOSOTROS ============ -->
    <section class="section about" id="nosotros">
        <div class="container about-grid">
            <div class="about-copy reveal" data-reveal>
                <span class="eyebrow">Nosotros</span>
                <h2>Quiénes somos</h2>
                <p class="section-lead">
                    T2 Network &amp; Studios es una organización dedicada al desarrollo y gestión de
                    experiencias dentro del ecosistema de Minecraft. Combinamos tecnología, creatividad
                    y conocimiento técnico para ayudar a comunidades y proyectos a construir servidores
                    profesionales y experiencias únicas.
                </p>
            </div>

            <div class="about-cards">
                <div class="about-card reveal" data-reveal data-reveal-delay="1">
                    <span class="about-card-tag">Misión</span>
                    <p>
                        Brindar servicios profesionales especializados en el desarrollo, configuración,
                        optimización y gestión de servidores y redes de Minecraft, transformando las ideas
                        de nuestros clientes en proyectos funcionales, estables y de alta calidad.
                    </p>
                </div>
                <div class="about-card reveal" data-reveal data-reveal-delay="2">
                    <span class="about-card-tag">Visión</span>
                    <p>
                        Convertirnos en una organización de referencia dentro del ecosistema de Minecraft,
                        reconocida por la calidad de nuestros servicios, la innovación de nuestras
                        soluciones y la profesionalidad de nuestro equipo.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FILOSOFÍA ============ -->
    <section class="section philosophy" id="filosofia">
        <div class="container philosophy-inner reveal" data-reveal>
            <span class="eyebrow">Filosofía</span>
            <p class="philosophy-quote">
                Nuestra filosofía se basa en calidad, innovación, compromiso y profesionalismo.
                Creemos que cada proyecto merece atención, planificación y soluciones bien desarrolladas.
            </p>
        </div>
    </section>

    <!-- ============ PROCESO ============ -->
    <section class="section process" id="proceso">
        <div class="container">
            <div class="section-head reveal" data-reveal>
                <span class="eyebrow">Cómo trabajamos</span>
                <h2>Nuestro proceso</h2>
            </div>

            <ol class="process-list">
                <?php foreach ($proceso as $i => $p): ?>
                <li class="process-step reveal" data-reveal data-reveal-delay="<?php echo $i % 3; ?>">
                    <span class="process-number"><?php echo $p['n']; ?></span>
                    <span class="process-icon"><?php echo t2_icon($p['icon']); ?></span>
                    <h3><?php echo $p['title']; ?></h3>
                    <p><?php echo $p['text']; ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- ============ CTA / CONTACTO ============ -->
    <section class="section cta" id="contacto">
        <div class="container cta-inner reveal" data-reveal>
            <?php echo t2_deco_cube('cube-cta'); ?>
            <h2>¿Tienes una idea? Hagámosla realidad.</h2>
            <p>Cuéntanos qué quieres construir y encontremos la mejor manera de llevarlo a Minecraft.</p>
            <!-- TODO(propietario): reemplazar por el correo/Discord oficial de contacto -->
            <a href="mailto:contacto@t2networkstudios.com" class="btn btn-primary btn-lg">Comenzar un proyecto</a>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <a href="#inicio" class="brand" aria-label="T2 Network & Studios — inicio">
                <?php echo t2_logo_mark(38); ?>
                <span class="brand-text">
                    <span class="brand-name">T2</span>
                    <span class="brand-sub">Network &amp; Studios</span>
                </span>
            </a>
            <p>Servicios profesionales de creación, configuración, desarrollo y optimización para servidores y redes de Minecraft.</p>
        </div>

        <nav class="footer-nav" aria-label="Enlaces del pie de página">
            <a href="#inicio">Inicio</a>
            <a href="#servicios">Servicios</a>
            <a href="#nosotros">Nosotros</a>
            <a href="#contacto">Contacto</a>
            <a href="#">Privacidad</a>
            <a href="#">Términos</a>
        </nav>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?php echo $year; ?> T2 Network &amp; Studios. Todos los derechos reservados.</p>
    </div>
</footer>

<button class="back-to-top" id="back-to-top" aria-label="Volver arriba" type="button">
    <?php echo t2_icon('chevron'); ?>
</button>

<script src="scripts.js"></script>
</body>
</html>
