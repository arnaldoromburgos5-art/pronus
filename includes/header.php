<?php
/**
 * Componente modular: Encabezado (Header)
 * Proyecto Integrador - 3° BTI CRECE
 */

// Normalizar variables si no están definidas
if (!isset($pageTitle)) {
    $pageTitle = "Proyecto Integrador";
}

// Obtener el nombre del archivo actual sin extensión para marcar la pestaña activa
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Proyecto Integrador del 3° Bachillerato Tecnológico en Informática (BTI) del Centro Regional de Educación de Ciudad del Este (CRECE). Inspirado en el diseño limpio de Aranduka.">
    
    <!-- Título dinámico -->
    <title><?php echo htmlspecialchars($pageTitle); ?> | BTI</title>
    
    <!-- Favicon (Minilogo) -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    
    <!-- Estilos de Google Fonts e Iconos -->
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body>
    <!-- Barra de Navegación Estilo Aranduka -->
    <header class="header-navigation">
        <div class="nav-container">
            <!-- Logotipo y Nombre Institucional -->
            <a href="index.php" class="logo-link" id="nav-brand">
                <img src="/assets/img/logo.png" alt="Logo Proyecto BTI CRECE" style="width: 48px; height: 48px; object-fit: contain; display: block;">
                <div class="logo-text">
                    <span class="logo-title">PROYECTO BTI</span>
                    <span class="logo-subtitle">3° CRECE</span>
                </div>
            </a>
            
            <!-- Navegación de Escritorio -->
            <nav aria-label="Navegación principal">
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item <?php echo ($currentPage == 'index' || $currentPage == '') ? 'active' : ''; ?>">
                        <a href="index.php" id="nav-home">Inicio</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'proyectos') ? 'active' : ''; ?>">
                        <a href="proyectos.php" id="nav-projects">Proyectos</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'planificaciones') ? 'active' : ''; ?>">
                        <a href="planificaciones.php" id="nav-plans">Planificaciones</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'galeria') ? 'active' : ''; ?>">
                        <a href="galeria.php" id="nav-gallery">Galería</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'experiencias') ? 'active' : ''; ?>">
                        <a href="experiencias.php" id="nav-experiencias">Experiencias</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'historia') ? 'active' : ''; ?>">
                        <a href="historia.php" id="nav-history">Historia</a>
                    </li>
                    <li class="nav-item <?php echo ($currentPage == 'asistencia') ? 'active' : ''; ?>">
                        <a href="asistencia.php" id="nav-attendance">Asistencia</a>
                    </li>
                </ul>
            </nav>
            
            <!-- Botón de Acción Destacada (escritorio) -->
            <a href="ubicacion.php" class="nav-cta" id="nav-info-btn">Ubicación</a>
            
            <!-- Toggle para móviles -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Abrir menú de navegación" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Menú Móvil Desplegable (separado del header para posición fixed correcta) -->
    <div class="nav-mobile-overlay" id="navMobileOverlay" role="navigation" aria-label="Menú móvil">

        <!-- Sección de navegación -->
        <ul class="nav-mobile-list">
            <li class="<?php echo ($currentPage == 'index' || $currentPage == '') ? 'active' : ''; ?>">
                <a href="index.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    </span>
                    <span class="mob-label">Inicio</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'proyectos') ? 'active' : ''; ?>">
                <a href="proyectos.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                    </span>
                    <span class="mob-label">Proyectos</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'planificaciones') ? 'active' : ''; ?>">
                <a href="planificaciones.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </span>
                    <span class="mob-label">Planificaciones</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'galeria') ? 'active' : ''; ?>">
                <a href="galeria.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    </span>
                    <span class="mob-label">Galería</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'experiencias') ? 'active' : ''; ?>">
                <a href="experiencias.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    </span>
                    <span class="mob-label">Experiencias</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'historia') ? 'active' : ''; ?>">
                <a href="historia.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    </span>
                    <span class="mob-label">Historia</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'asistencia') ? 'active' : ''; ?>">
                <a href="asistencia.php">
                    <span class="mob-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </span>
                    <span class="mob-label">Asistencia</span>
                    <span class="mob-arrow">›</span>
                </a>
            </li>
        </ul>

        <!-- Divisor -->
        <div class="mob-divider"></div>

        <!-- CTA Principal -->
        <a href="ubicacion.php" class="nav-mobile-cta" id="nav-mobile-info-btn">
            <span class="mob-cta-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </span>
            Ubicación y Contacto
        </a>
    </div>

