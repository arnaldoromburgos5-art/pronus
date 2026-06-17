<?php
/**
 * Página: Experiencias de los Alumnos
 * Proyecto Integrador - 3° BTI CRECE
 */

$pageTitle = "Experiencias BTI";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hojas de estilos de FontAwesome para Iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Estilos para el layout de Experiencias */
    .experiencias-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 3rem;
        align-items: start;
        margin-top: 2rem;
        margin-bottom: 4rem;
    }

    @media (max-width: 992px) {
        .experiencias-grid {
            grid-template-columns: 1fr;
            gap: 2.5rem;
        }
    }

    /* Estilo de la cabecera de sección secundaria */
    .section-header-custom {
        margin-bottom: 2rem;
        border-left: 4px solid var(--color-primary);
        padding-left: 1rem;
    }

    .section-header-custom h2 {
        font-size: 1.75rem;
        color: var(--color-primary);
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .section-header-custom p {
        color: var(--color-secondary);
        font-size: 0.95rem;
    }

    /* Tarjetas de Experiencia de Alumnos */
    .experience-card {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px var(--color-shadow);
        transition: var(--transition-smooth);
        position: relative;
    }

    .experience-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        border-color: rgba(115, 0, 20, 0.15);
    }

    .experience-author {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .experience-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: var(--color-primary-light);
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        box-shadow: 0 2px 8px rgba(115, 0, 20, 0.1);
    }

    .experience-meta {
        display: flex;
        flex-direction: column;
    }

    .experience-name {
        font-weight: 700;
        color: var(--color-primary);
        font-size: 1.05rem;
    }

    .experience-role {
        font-size: 0.85rem;
        color: var(--color-secondary);
        font-weight: 500;
    }

    .experience-quote {
        font-style: italic;
        color: var(--color-text);
        font-size: 1rem;
        line-height: 1.65;
        margin-bottom: 1.25rem;
        position: relative;
    }

    /* Estructura de Aprendizajes y Dificultades */
    .learning-box {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 2.5rem 2rem;
        box-shadow: 0 4px 20px var(--color-shadow);
    }

    .learning-box h3 {
        font-size: 1.35rem;
        color: var(--color-primary);
        margin-bottom: 1.5rem;
        font-weight: 700;
        border-bottom: 1px solid var(--color-border);
        padding-bottom: 0.75rem;
    }

    .learning-list {
        display: flex;
        flex-direction: column;
        gap: 1.75rem;
    }

    .learning-item {
        display: flex;
        gap: 1.25rem;
        align-items: flex-start;
    }

    .learning-icon {
        width: 44px;
        height: 44px;
        background-color: var(--color-primary-light);
        color: var(--color-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: var(--transition-fast);
        box-shadow: 0 2px 6px rgba(115, 0, 20, 0.05);
    }

    .learning-item:hover .learning-icon {
        background-color: var(--color-primary);
        color: #ffffff;
        transform: scale(1.05);
    }

    .learning-icon.difficulty {
        background-color: #fff0f0;
        color: var(--color-accent-red);
    }

    .learning-item:hover .learning-icon.difficulty {
        background-color: var(--color-accent-red);
        color: #ffffff;
    }

    .learning-info h4 {
        font-size: 1.05rem;
        color: var(--color-text);
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .learning-info p {
        font-size: 0.92rem;
        color: var(--color-secondary);
        line-height: 1.55;
    }
</style>

<!-- Sección Hero Inmersiva -->
<section class="hero-immersive" id="hero">
    <div class="hero-container">
        <span class="hero-badge">3° BTI - CRECE</span>
        <h1 class="hero-title">Experiencias y Aprendizajes</h1>
        <p class="hero-lead">
            Reflexiones, desafíos superados y el crecimiento de los estudiantes del 3° Bachillerato Tecnológico en Informática.
        </p>
    </div>
</section>

<!-- Contenido Principal -->
<main class="main-content">
    <div class="experiencias-grid">
        
        <!-- COLUMNA IZQUIERDA: Testimonios -->
        <div>
            <div class="section-header-custom">
                <h2>Testimonios y Reflexiones</h2>
                <p>Nuestra vivencia personal al capacitar a niños de la institución</p>
            </div>

            <!-- Testimonio 1: Arnaldo Romero -->
            <div class="experience-card">
                <div class="experience-author">
                    <div class="experience-avatar">AR</div>
                    <div class="experience-meta">
                        <span class="experience-name">Arnaldo Romero</span>
                        <span class="experience-role">Alumno del 3° BTI</span>
                    </div>
                </div>
                <p class="experience-quote">
                    "Enseñar programación con Scratch a los alumnos del 5° y 6° grado fue una experiencia única que impulsó nuestro crecimiento académico y personal. Al principio era un reto mantener su atención, pero ver cómo aprendían jugando nos ayudó a desarrollar una gran paciencia y confianza."
                </p>
                <p style="font-size: 0.85rem; color: var(--color-secondary); font-weight: 500;">
                    <i class="fa-solid fa-quote-left" style="color: var(--color-primary); margin-right: 4px;"></i> Reflexión sobre el desarrollo de habilidades blandas
                </p>
            </div>

            <!-- Testimonio 2: Mathias Galeano -->
            <div class="experience-card">
                <div class="experience-author">
                    <div class="experience-avatar">MG</div>
                    <div class="experience-meta">
                        <span class="experience-name">Mathias Galeano</span>
                        <span class="experience-role">Alumno del 3° BTI</span>
                    </div>
                </div>
                <p class="experience-quote">
                    "Esta iniciativa nos exigió asumir una gran responsabilidad. Tuvimos que coordinar la preparación de los materiales de clase y guiar de forma colaborativa a los chicos en la lógica de creación de sus propios videojuegos, lo que reforzó nuestros propios conocimientos."
                </p>
                <p style="font-size: 0.85rem; color: var(--color-secondary); font-weight: 500;">
                    <i class="fa-solid fa-quote-left" style="color: var(--color-primary); margin-right: 4px;"></i> Reflexión sobre la responsabilidad y docencia
                </p>
            </div>

            <!-- Testimonio 3: Joseph Fretez -->
            <div class="experience-card">
                <div class="experience-author">
                    <div class="experience-avatar">JF</div>
                    <div class="experience-meta">
                        <span class="experience-name">Joseph Fretez</span>
                        <span class="experience-role">Alumno del 3° BTI</span>
                    </div>
                </div>
                <p class="experience-quote">
                    "Aunque nos enfrentamos a desafíos reales en el aula, como fallas técnicas en las computadoras y problemas de conexión a internet, pudimos salir adelante trabajando en equipo con docentes y compañeros. Fue sumamente gratificante ver el resultado final."
                </p>
                <p style="font-size: 0.85rem; color: var(--color-secondary); font-weight: 500;">
                    <i class="fa-solid fa-quote-left" style="color: var(--color-primary); margin-right: 4px;"></i> Reflexión sobre la superación de desafíos técnicos
                </p>
            </div>
        </div>

        <!-- COLUMNA DERECHA: Aprendizajes y Dificultades -->
        <div>
            <div class="section-header-custom">
                <h2>Experiencias del Desarrollo</h2>
                <p>Nuestra bitácora del proyecto de Scratch</p>
            </div>

            <!-- Aprendizajes Obtenidos y Dificultades Superadas -->
            <div class="learning-box">
                <h3>Resumen Académico</h3>
                <div class="learning-list">
                    
                    <!-- Item 1: Aprendizaje -->
                    <div class="learning-item">
                        <div class="learning-icon">
                            <i class="fa-solid fa-gamepad"></i>
                        </div>
                        <div class="learning-info">
                            <h4>Enseñanza Lúdica</h4>
                            <p>Desarrollo de metodologías didácticas divertidas para enseñar lógica y algoritmos mediante el diseño de videojuegos en Scratch a alumnos de 5° y 6° grado.</p>
                        </div>
                    </div>

                    <!-- Item 2: Dificultad Superada -->
                    <div class="learning-item">
                        <div class="learning-icon difficulty">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div class="learning-info">
                            <h4>Desafíos de Infraestructura y Aula</h4>
                            <p>Superación de dificultades técnicas en las computadoras, cortes de conexión a internet y gestión de la atención del grupo estudiantil durante las clases.</p>
                        </div>
                    </div>

                    <!-- Item 3: Aprendizaje -->
                    <div class="learning-item">
                        <div class="learning-icon">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <div class="learning-info">
                            <h4>Trabajo Colaborativo</h4>
                            <p>Planificación conjunta de materiales y soporte mutuo para guiar a los niños de forma organizada en la resolución de bugs en sus proyectos.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
