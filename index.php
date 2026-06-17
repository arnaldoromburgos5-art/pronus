<?php
/**
 * Página Principal (Inicio)
 * Proyecto Integrador - 3° BTI CRECE
 */

$pageTitle = "Inicio";
require_once __DIR__ . '/includes/header.php';
?>

<!-- SVG Filter para efecto Gooey (oculto) -->
<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
    <defs>
        <filter id="threshold">
            <feColorMatrix in="SourceGraphic" type="matrix"
                values="1 0 0 0 0
                        0 1 0 0 0
                        0 0 1 0 0
                        0 0 0 255 -140"
                result="thresholded"/>
            <feComposite in="SourceGraphic" in2="thresholded" operator="atop"/>
        </filter>
    </defs>
</svg>

<!-- Sección Hero (Estilo Aranduka Inmersivo) -->
<section class="hero-immersive" id="hero">
    <div class="hero-container">

        <!-- Gooey Badge Text Morphing -->
        <div class="gooey-text-container" id="gooey-hero-badge" aria-label="CRECE · 3° BTI · INFORMÁTICA" role="heading" aria-level="2">
            <div class="gooey-text-wrapper" id="gooey-wrapper">
                <span class="gooey-span" id="gooey-text1">CRECE</span>
                <span class="gooey-span" id="gooey-text2">3° BTI</span>
            </div>
        </div>

        <h1 class="hero-title" id="hero-title-main">Proyecto Integrador de Desarrollo Web</h1>
        <p class="hero-lead" id="hero-lead-text">
            Explora las iniciativas de software, planificaciones académicas y evidencias de aprendizaje desarrolladas por los estudiantes del 3° Bachillerato Tecnológico en Informática del Centro Regional de Educación de Ciudad del Este.
        </p>
        <div class="hero-actions" id="hero-cta-buttons">
            <a href="proyectos.php" class="btn btn-primary" id="hero-btn-projects">
                Ver Proyectos
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
            <a href="historia.php" class="btn btn-secondary" id="hero-btn-info">
                Conocer la Historia
            </a>
        </div>
    </div>
    
    <!-- Créditos de desarrollo en la esquina inferior derecha -->
    <div style="position: absolute; bottom: 1.5rem; right: 2rem; text-align: right; color: rgba(255, 255, 255, 0.75); font-size: 0.75rem; line-height: 1.4; z-index: 10; font-family: var(--font-sans); pointer-events: none;">
        <span style="display: block; opacity: 0.5; font-size: 0.62rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px;">Desarrollado por:</span>
        <span style="display: block; font-weight: 600;">Joseph Fretez</span>
        <span style="display: block; font-weight: 600;">Arnaldo Romero</span>
        <span style="display: block; font-weight: 600;">Mathias Galeano</span>
    </div>
</section>

<!-- Contenido Principal -->
<main class="main-content">
    
    <!-- Sección de Módulos Destacados -->
    <div class="section-header">
        <h2 class="section-title" id="section-modules-title">Estructura del Proyecto Integrador</h2>
        <p class="section-description">Módulos diseñados para centralizar las actividades académicas del Bachillerato.</p>
    </div>

    <div class="cards-grid" style="margin-bottom: 4rem;">
        
        <!-- Tarjeta 1: Galería -->
        <article class="project-card" style="padding: 2rem;">
            <div style="color: var(--color-primary); margin-bottom: 1rem;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
            </div>
            <h3 class="card-title">Galería de Evidencias</h3>
            <p class="card-description">
                Un registro visual dinámico de las exposiciones, ferias de ciencias y defensas de proyectos finales de los alumnos del CRECE.
            </p>
            <div style="margin-top: auto;">
                <a href="galeria.php" class="btn btn-secondary" id="module-gallery-btn">Explorar Galería</a>
            </div>
        </article>

        <!-- Tarjeta 2: Proyectos -->
        <article class="project-card" style="padding: 2rem;">
            <div style="color: var(--color-primary); margin-bottom: 1rem;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                </svg>
            </div>
            <h3 class="card-title">Repositorio de Proyectos</h3>
            <p class="card-description">
                Listado interactivo de los proyectos integradores de desarrollo web creados por los alumnos, con filtros por grado y visualización de PDFs.
            </p>
            <div style="margin-top: auto;">
                <a href="proyectos.php" class="btn btn-secondary" id="module-projects-btn">Ver Repositorio</a>
            </div>
        </article>

        <!-- Tarjeta 3: Planificaciones -->
        <article class="project-card" style="padding: 2rem;">
            <div style="color: var(--color-primary); margin-bottom: 1rem;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
            <h3 class="card-title">Planificaciones Curriculares</h3>
            <p class="card-description">
                Documentos pedagógicos y planificaciones semestrales que rigen las asignaturas técnicas del Bachillerato Tecnológico en Informática.
            </p>
            <div style="margin-top: auto;">
                <a href="planificaciones.php" class="btn btn-secondary" id="module-plans-btn">Ver Planificaciones</a>
            </div>
        </article>

    </div>

    <!-- Sección Institucional Breve -->
    <div class="institutional-block" id="institutional-section">
        <div class="institutional-text">
            <h3 style="color: var(--color-primary); font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;">Sobre el 3° BTI - CRECE</h3>
            <p style="color: var(--color-secondary); margin-bottom: 1.25rem; font-size: 0.95rem;">
                El Bachillerato Tecnológico en Informática forma profesionales técnicos capaces de planificar, diseñar y programar soluciones tecnológicas reales. 
            </p>
            <p style="color: var(--color-secondary); font-size: 0.95rem;">
                El "Proyecto Integrador" representa la culminación del año lectivo, donde se aplican conceptos avanzados de bases de datos, ingeniería de software y programación del lado del servidor.
            </p>
        </div>
        <div class="institutional-quote">
            <div style="border-left: 3px solid var(--color-primary); padding-left: 1.5rem;">
                <blockquote style="font-style: italic; color: var(--color-text); font-weight: 500; font-size: 1.1rem; margin-bottom: 0.5rem;">
                    "La tecnología es mejor cuando junta a las personas."
                </blockquote>
                <cite style="font-size: 0.85rem; color: var(--color-secondary); font-weight: 600; text-transform: uppercase;">— Centro Regional de Educación C.D.E.</cite>
            </div>
        </div>
    </div>

</main>

<!-- ============================================================
     GOOEY TEXT MORPHING ENGINE — Pura onda coseno, flujo continuo
     CRECE ↔ 3° BTI, alternando sin pausa ni retraso.
     Período total = PERIOD segundos (cada texto ~PERIOD/2 visible).
     ============================================================ -->
<script>
(function () {
    /* ── Textos a alternar ───────────────────────────────────── */
    const T1 = 'CRECE';
    const T2 = '3° BTI';

    /* ── Duración total de un ciclo completo (CRECE→BTI→CRECE) ─
       Cada texto queda visible el ~44 % del período (≈2.5 s con 9 s).
       La transición ocupa el ~12 % (≈0.55 s).                  */
    const PERIOD = 9;          // segundos
    const BLUR   = 9;          // px de blur máximo durante la transición
    const POWER  = 0.45;       // curva de opacidad (< 0.5 = más tiempo limpio)

    const el1 = document.getElementById('gooey-text1');
    const el2 = document.getElementById('gooey-text2');
    if (!el1 || !el2) return;

    el1.textContent = T1;
    el2.textContent = T2;

    /* ── Motor ──────────────────────────────────────────────── */
    let raf;
    let pausedAt  = null;   // timestamp cuando se ocultó la pestaña
    let offset    = 0;      // acumula el tiempo pausado

    function tick(now) {
        /* tiempo efectivo, descontando pausas */
        const t = (now - offset) / 1000;

        /* fracción 0→1→0→1… con coseno suave (nunca para) */
        const raw      = (1 - Math.cos(2 * Math.PI * t / PERIOD)) / 2;

        /* ── Elevar al cuadrado estira el tiempo en los extremos
           (más tiempo "limpio") y comprime la zona de blur        */
        const fraction = raw < 0.5
            ? 2 * raw * raw
            : 1 - 2 * (1 - raw) * (1 - raw);

        /* ── Aplicar blur / opacidad ─────────────────────────── */
        const f = fraction;

        if (f <= 0.005) {
            /* el1 totalmente visible */
            el1.style.filter = ''; el1.style.opacity = '1';
            el2.style.filter = `blur(${BLUR}px)`; el2.style.opacity = '0';
        } else if (f >= 0.995) {
            /* el2 totalmente visible */
            el2.style.filter = ''; el2.style.opacity = '1';
            el1.style.filter = `blur(${BLUR}px)`; el1.style.opacity = '0';
        } else {
            /* zona de transición: ambos parcialmente visibles */
            const v1 = 1 - f;
            const v2 = f;

            el1.style.filter  = `blur(${Math.min(BLUR / v1 - BLUR, 100).toFixed(2)}px)`;
            el1.style.opacity = Math.pow(v1, POWER).toFixed(3);

            el2.style.filter  = `blur(${Math.min(BLUR / v2 - BLUR, 100).toFixed(2)}px)`;
            el2.style.opacity = Math.pow(v2, POWER).toFixed(3);
        }

        raf = requestAnimationFrame(tick);
    }

    raf = requestAnimationFrame(tick);

    /* Pausa limpia cuando la pestaña queda en segundo plano */
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(raf);
            pausedAt = performance.now();
        } else {
            if (pausedAt !== null) {
                offset  += performance.now() - pausedAt;
                pausedAt = null;
            }
            raf = requestAnimationFrame(tick);
        }
    });
})();
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
