<?php
/**
 * Página: Galería de Evidencias
 * Proyecto Integrador - 3° BTI CRECE
 */

$pageTitle = "Galería de Evidencias";
require_once __DIR__ . '/includes/header.php';

// Array de evidencias visuales con fechas reales (Formato AAAA-MM-DD)
// Distribuido para que ambos grados tengan evidencias en ambos años (2025 y 2026)
$galeriaItems = [
    [
        "id"             => 1,
        "titulo"         => "Defensa de Proyectos Integradores",
        "descripcion"    => "Estudiantes exponiendo la arquitectura de software de sus proyectos de egreso frente al tribunal técnico.",
        "imagen"         => "assets/img/galeria/defensa.png",
        "categoria"      => "defensas",
        "categoriaLabel" => "Defensas",
        "fecha"          => "2026-11-15",
        "fechaLabel"     => "15 de Noviembre, 2026",
        "grado"          => "6to",
        "gradoLabel"     => "6to Grado"
    ],
    [
        "id"             => 2,
        "titulo"         => "Laboratorio de Programación",
        "descripcion"    => "Sesiones de codificación práctica en PHP, diseño de bases de datos relacionales y configuraciones Cloud para despliegues Serverless.",
        "imagen"         => "assets/img/galeria/laboratorio.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2026-10-10",
        "fechaLabel"     => "10 de Octubre, 2026",
        "grado"          => "6to",
        "gradoLabel"     => "6to Grado"
    ],
    [
        "id"             => 3,
        "titulo"         => "Expo CRECE - Feria de Ciencias",
        "descripcion"    => "Exposición y divulgación a la comunidad escolar de los prototipos web y sistemas de inventariado desarrollados en el año lectivo.",
        "imagen"         => "assets/img/galeria/expo.png",
        "categoria"      => "eventos",
        "categoriaLabel" => "Eventos",
        "fecha"          => "2026-09-05",
        "fechaLabel"     => "5 de Septiembre, 2026",
        "grado"          => "6to",
        "gradoLabel"     => "6to Grado"
    ],
    [
        "id"             => 4,
        "titulo"         => "Laboratorio de Redes y Conectividad",
        "descripcion"    => "Estudiantes de 5to año realizando configuraciones de direccionamiento IP, subnetting y ponchado de cables de red UTP.",
        "imagen"         => "assets/img/galeria/laboratorio_redes.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2025-06-20",
        "fechaLabel"     => "20 de Junio, 2025",
        "grado"          => "5to",
        "gradoLabel"     => "5to Grado"
    ],
    [
        "id"             => 5,
        "titulo"         => "Taller de Soporte Técnico y Hardware",
        "descripcion"    => "Alumnos de 5to año ensamblando componentes de hardware, mantenimiento preventivo y diagnóstico de fallas en placas madre.",
        "imagen"         => "assets/img/galeria/taller_soporte.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2025-08-14",
        "fechaLabel"     => "14 de Agosto, 2025",
        "grado"          => "5to",
        "gradoLabel"     => "5to Grado"
    ],
    [
        "id"             => 6,
        "titulo"         => "Clase de Programación Colaborativa",
        "descripcion"    => "Desarrollo de algoritmos lógicos dinámicos y depuración de bases de datos relacionales en equipos de trabajo del 6to año.",
        "imagen"         => "assets/img/galeria/clase_programacion.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2025-05-18",
        "fechaLabel"     => "18 de Mayo, 2025",
        "grado"          => "6to",
        "gradoLabel"     => "6to Grado"
    ],
    [
        "id"             => 7,
        "titulo"         => "Primeros Pasos en HTML y CSS",
        "descripcion"    => "Introducción al diseño y maquetación web con HTML5 semántico y estilos CSS responsivos por estudiantes de 5to año.",
        "imagen"         => "assets/img/galeria/laboratorio.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2026-04-12",
        "fechaLabel"     => "12 de Abril, 2026",
        "grado"          => "5to",
        "gradoLabel"     => "5to Grado"
    ],
    [
        "id"             => 8,
        "titulo"         => "Presentación de Prototipos de Software",
        "descripcion"    => "Pruebas iniciales de usabilidad y defensas de prototipos frontend por parte de los grupos del 5to año.",
        "imagen"         => "assets/img/galeria/defensa.png",
        "categoria"      => "defensas",
        "categoriaLabel" => "Defensas",
        "fecha"          => "2026-10-22",
        "fechaLabel"     => "22 de Octubre, 2026",
        "grado"          => "5to",
        "gradoLabel"     => "5to Grado"
    ],
    [
        "id"             => 9,
        "titulo"         => "Taller de Configuración de Servidores",
        "descripcion"    => "Sesiones de instalación y configuración de servicios de red en servidores Linux en el 6to año.",
        "imagen"         => "assets/img/galeria/laboratorio_redes.png",
        "categoria"      => "laboratorio",
        "categoriaLabel" => "Laboratorio",
        "fecha"          => "2025-10-05",
        "fechaLabel"     => "5 de Octubre, 2025",
        "grado"          => "6to",
        "gradoLabel"     => "6to Grado"
    ]
];
?>

<style>
/* ── Galería Grid ───────────────────────────────── */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.75rem;
}

.gallery-card {
    background: #ffffff;
    border: 1px solid var(--color-border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px var(--color-shadow);
    transition: transform 0.32s cubic-bezier(0.4,0,0.2,1),
                box-shadow 0.32s ease,
                border-color 0.32s ease,
                opacity 0.3s ease;
    cursor: pointer;
    opacity: 1;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 36px rgba(115,0,20,0.10);
    border-color: rgba(115,0,20,0.18);
}

.gallery-card.hidden {
    display: none;
}

/* Imagen con relación de aspecto fija */
.gallery-img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #f7fafc;
}

.gallery-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4,0,0.2,1);
    display: block;
}

.gallery-card:hover .gallery-img-wrap img {
    transform: scale(1.06);
}

/* Overlay de zoom */
.gallery-zoom-btn {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(115,0,20,0.0);
    transition: background 0.3s ease;
    border: none;
    cursor: pointer;
    width: 100%;
}

.gallery-card:hover .gallery-zoom-btn {
    background: rgba(115,0,20,0.45);
}

.gallery-zoom-icon {
    background: rgba(255,255,255,0.95);
    color: var(--color-primary);
    border-radius: 50%;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transform: scale(0.7);
    transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.34,1.56,0.64,1);
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
}

.gallery-card:hover .gallery-zoom-icon {
    opacity: 1;
    transform: scale(1);
}

/* Cuerpo de tarjeta */
.gallery-card-body {
    padding: 1.1rem 1.35rem 1.35rem;
}

.gallery-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.gallery-cat-badge {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: var(--color-primary-light);
    color: var(--color-primary);
    padding: 0.2rem 0.65rem;
    border-radius: 50px;
}

.gallery-date {
    font-size: 0.78rem;
    color: var(--color-secondary);
}

.gallery-card-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--color-text);
    margin-bottom: 0.35rem;
    line-height: 1.35;
}

.gallery-card-desc {
    font-size: 0.85rem;
    color: var(--color-secondary);
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* ── Lightbox ───────────────────────────────────── */
.lightbox-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.92);
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.lightbox-overlay.open {
    display: flex;
    opacity: 1;
}

.lightbox-inner {
    max-width: 960px;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.25rem;
    transform: scale(0.96);
    transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
}

.lightbox-overlay.open .lightbox-inner {
    transform: scale(1);
}

.lightbox-img {
    max-height: 72vh;
    max-width: 100%;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 16px 60px rgba(0,0,0,0.5);
    display: block;
}

.lightbox-caption {
    text-align: center;
    color: #ffffff;
}

.lightbox-caption h4 {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 0.35rem;
}

.lightbox-caption p {
    font-size: 0.875rem;
    color: #a0aec0;
    max-width: 580px;
}

.lightbox-close-btn {
    position: fixed;
    top: 1.25rem;
    right: 1.5rem;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.2);
    color: #ffffff;
    font-size: 1.6rem;
    line-height: 1;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease, transform 0.2s ease;
    z-index: 3001;
}

.lightbox-close-btn:hover {
    background: rgba(115,0,20,0.7);
    transform: scale(1.08);
}

/* Counter badge */
.lightbox-counter {
    font-size: 0.78rem;
    color: #718096;
    letter-spacing: 1px;
}

/* Selector Premium */
.premium-select {
    padding: 0.45rem 1.8rem 0.45rem 0.8rem;
    border-radius: 6px;
    border: 1px solid var(--color-border);
    outline: none;
    font-size: 0.88rem;
    color: var(--color-secondary);
    background-color: #ffffff;
    cursor: pointer;
    font-family: var(--font-sans);
    transition: var(--transition-fast);
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%234a5568' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
    background-repeat: no-repeat;
    background-position: right 0.5rem center;
    background-size: 1.25rem;
}
.premium-select:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(115, 0, 20, 0.08);
}
</style>

<main class="main-content">

    <!-- Encabezado -->
    <div class="section-header">
        <h1 class="section-title" id="gallery-main-title">Galería de Evidencias</h1>
        <p class="section-description">Registro visual e interactivo de las actividades del Bachillerato Técnico en Informática.</p>
    </div>

    <!-- Filtros Multi-faceta Premium -->
    <div class="filter-wrapper" id="gallery-filters-container" style="display: flex; flex-direction: column; gap: 1.25rem; align-items: stretch; background-color: #ffffff; padding: 1.5rem; border-radius: 12px; border: 1px solid var(--color-border); margin-bottom: 2.5rem;">
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: space-between; align-items: center;">
            <div class="filter-group" id="filter-categoria">
                <span class="filter-label">Categoría:</span>
                <button class="filter-btn active" data-filter="todos">Todos</button>
                <button class="filter-btn" data-filter="defensas">Defensas</button>
                <button class="filter-btn" data-filter="laboratorio">Laboratorio</button>
                <button class="filter-btn" data-filter="eventos">Eventos</button>
            </div>
            
            <div class="results-counter" id="gallery-counter" style="font-weight: 600;">
                Mostrando <strong id="gallery-count" style="color: var(--color-primary);"><?php echo count($galeriaItems); ?></strong> registros
            </div>
        </div>

        <!-- Panel de Filtros por Grado y Calendario Ampliado -->
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; border-top: 1px dashed var(--color-border); padding-top: 1rem; align-items: center;">
            <!-- Grado -->
            <div class="filter-group" id="filter-grado" style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="filter-label">Curso/Grado:</span>
                <button class="filter-btn active" data-grado="todos">Todos</button>
                <button class="filter-btn" data-grado="5to">5to Grado</button>
                <button class="filter-btn" data-grado="6to">6to Grado</button>
            </div>

            <!-- Calendario Avanzado (Año, Mes y Día Exacto) -->
            <div class="filter-date-row">
                <div class="filter-date-item">
                    <span class="filter-label" style="font-size: 0.78rem;">Año:</span>
                    <select id="select-year" class="premium-select">
                        <option value="todos">Todos</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                    </select>
                </div>

                <div class="filter-date-item">
                    <span class="filter-label" style="font-size: 0.78rem;">Mes:</span>
                    <select id="select-month" class="premium-select">
                        <option value="todos">Todos</option>
                        <option value="01">Enero</option>
                        <option value="02">Febrero</option>
                        <option value="03">Marzo</option>
                        <option value="04">Abril</option>
                        <option value="05">Mayo</option>
                        <option value="06">Junio</option>
                        <option value="07">Julio</option>
                        <option value="08">Agosto</option>
                        <option value="09">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>
                    </select>
                </div>

                <div class="filter-date-item">
                    <span class="filter-label" style="font-size: 0.78rem;">Fecha Exacta:</span>
                    <input type="date" id="input-date" style="padding: 0.35rem 0.6rem; border-radius: 6px; border: 1px solid var(--color-border); outline: none; font-size: 0.88rem; color: var(--color-secondary); font-family: var(--font-sans);">
                    <button id="btn-clear-date" style="background: none; border: none; color: var(--color-primary); font-size: 0.82rem; font-weight: 700; cursor: pointer; display: none; margin-left: 0.25rem;">Limpiar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de fotos -->
    <div class="gallery-grid" id="gallery-grid">
        <?php foreach ($galeriaItems as $i => $item): ?>
            <article
                class="gallery-card"
                data-cat="<?php echo $item['categoria']; ?>"
                data-grado="<?php echo $item['grado']; ?>"
                data-fecha="<?php echo $item['fecha']; ?>"
                id="gallery-item-<?php echo $item['id']; ?>"
                data-index="<?php echo $i; ?>"
            >
                <div class="gallery-img-wrap">
                    <img
                        src="<?php echo htmlspecialchars($item['imagen']); ?>"
                        alt="<?php echo htmlspecialchars($item['titulo']); ?>"
                        loading="lazy"
                    >
                    <button
                        class="gallery-zoom-btn zoom-trigger"
                        data-img="<?php echo htmlspecialchars($item['imagen']); ?>"
                        data-title="<?php echo htmlspecialchars($item['titulo']); ?>"
                        data-desc="<?php echo htmlspecialchars($item['descripcion']); ?>"
                        data-index="<?php echo $i; ?>"
                        aria-label="Ampliar imagen: <?php echo htmlspecialchars($item['titulo']); ?>"
                    >
                        <span class="gallery-zoom-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                <line x1="11" y1="8" x2="11" y2="14"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                        </span>
                    </button>
                </div>

                <div class="gallery-card-body">
                    <div class="gallery-meta">
                        <span class="gallery-cat-badge"><?php echo htmlspecialchars($item['categoriaLabel']); ?></span>
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; background: rgba(26, 26, 117, 0.08); color: var(--color-accent-blue); padding: 0.2rem 0.65rem; border-radius: 50px; margin-left: 0.5rem;"><?php echo htmlspecialchars($item['gradoLabel']); ?></span>
                        <span class="gallery-date" style="margin-left: auto;"><?php echo $item['fechaLabel']; ?></span>
                    </div>
                    <h3 class="gallery-card-title"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                    <p class="gallery-card-desc"><?php echo htmlspecialchars($item['descripcion']); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

</main>

<!-- Lightbox Modal -->
<div class="lightbox-overlay" id="lightboxOverlay" role="dialog" aria-modal="true" aria-label="Vista ampliada">
    <button class="lightbox-close-btn" id="lightboxClose" aria-label="Cerrar">&#x2715;</button>
    <div class="lightbox-inner">
        <img class="lightbox-img" id="lightboxImg" src="" alt="Vista ampliada">
        <div class="lightbox-caption">
            <h4 id="lightboxTitle"></h4>
            <p id="lightboxDesc"></p>
            <p class="lightbox-counter" id="lightboxCounter"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ── Datos del PHP para JS ───────────────────── */
    const items = <?php echo json_encode(array_values($galeriaItems)); ?>;

    /* ── Filtros Combinados ────────────────────── */
    const filterCatBtns   = document.querySelectorAll('#filter-categoria .filter-btn');
    const filterGradoBtns = document.querySelectorAll('#filter-grado .filter-btn');
    
    // Selectores de fecha avanzados
    const selectYear     = document.getElementById('select-year');
    const selectMonth    = document.getElementById('select-month');
    const inputDate      = document.getElementById('input-date');
    const btnClearDate   = document.getElementById('btn-clear-date');

    const cards           = document.querySelectorAll('#gallery-grid .gallery-card');
    const countEl         = document.getElementById('gallery-count');

    let activeCat         = 'todos';
    let activeGrado       = 'todos';
    let selectedYear      = 'todos';
    let selectedMonth     = 'todos';
    let selectedExactDate = '';

    function applyFilters() {
        let n = 0;
        cards.forEach(card => {
            const cat      = card.getAttribute('data-cat');
            const grado    = card.getAttribute('data-grado');
            const fullDate = card.getAttribute('data-fecha'); // AAAA-MM-DD
            
            // Extraer componentes del string "AAAA-MM-DD"
            const parts = fullDate.split('-');
            const yearStr = parts[0];
            const monthStr = parts[1];

            const matchCat   = activeCat === 'todos' || cat === activeCat;
            const matchGrado = activeGrado === 'todos' || grado === activeGrado;
            
            // Control de filtros de fecha
            const matchYear  = selectedYear === 'todos' || yearStr === selectedYear;
            const matchMonth = selectedMonth === 'todos' || monthStr === selectedMonth;
            const matchExactDate = selectedExactDate === '' || fullDate === selectedExactDate;

            const show = matchCat && matchGrado && matchYear && matchMonth && matchExactDate;
            card.classList.toggle('hidden', !show);
            if (show) n++;
        });
        countEl.textContent = n;
    }

    filterCatBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterCatBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCat = btn.getAttribute('data-filter');
            applyFilters();
        });
    });

    filterGradoBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterGradoBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeGrado = btn.getAttribute('data-grado');
            applyFilters();
        });
    });

    // Listeners del Calendario y Selects
    selectYear.addEventListener('change', () => {
        selectedYear = selectYear.value;
        applyFilters();
    });

    selectMonth.addEventListener('change', () => {
        selectedMonth = selectMonth.value;
        applyFilters();
    });

    inputDate.addEventListener('input', () => {
        selectedExactDate = inputDate.value; // Formato AAAA-MM-DD
        if (selectedExactDate) {
            btnClearDate.style.display = 'inline-block';
        } else {
            btnClearDate.style.display = 'none';
        }
        applyFilters();
    });

    btnClearDate.addEventListener('click', () => {
        inputDate.value = '';
        selectedExactDate = '';
        btnClearDate.style.display = 'none';
        applyFilters();
    });

    /* ── Lightbox ────────────────────────────────── */
    const overlay   = document.getElementById('lightboxOverlay');
    const lbImg     = document.getElementById('lightboxImg');
    const lbTitle   = document.getElementById('lightboxTitle');
    const lbDesc    = document.getElementById('lightboxDesc');
    const lbCounter = document.getElementById('lightboxCounter');
    const closeBtn  = document.getElementById('lightboxClose');

    let currentIndex = 0;
    let visibleItems = [];

    function getVisible() {
        return items.filter(it => {
            const parts = it.fecha.split('-');
            const yearStr = parts[0];
            const monthStr = parts[1];

            const matchCat   = activeCat === 'todos' || it.categoria === activeCat;
            const matchGrado = activeGrado === 'todos' || it.grado === activeGrado;
            const matchYear  = selectedYear === 'todos' || yearStr === selectedYear;
            const matchMonth = selectedMonth === 'todos' || monthStr === selectedMonth;
            const matchExactDate = selectedExactDate === '' || it.fecha === selectedExactDate;
            return matchCat && matchGrado && matchYear && matchMonth && matchExactDate;
        });
    }

    function openLightbox(index) {
        visibleItems = getVisible();
        currentIndex = index;
        renderLightbox();
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function renderLightbox() {
        const it = visibleItems[currentIndex];
        if (!it) return;
        lbImg.src        = it.imagen;
        lbImg.alt        = it.titulo;
        lbTitle.textContent = it.titulo;
        lbDesc.textContent  = it.descripcion;
        lbCounter.textContent = `${currentIndex + 1} / ${visibleItems.length}`;
    }

    function closeLightbox() {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
        setTimeout(() => { lbImg.src = ''; }, 300);
    }

    document.querySelectorAll('.zoom-trigger').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            visibleItems = getVisible();
            const img   = btn.getAttribute('data-img');
            const idx   = visibleItems.findIndex(it => it.imagen === img);
            openLightbox(idx >= 0 ? idx : 0);
        });
    });

    closeBtn.addEventListener('click', closeLightbox);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeLightbox(); });

    document.addEventListener('keydown', e => {
        if (!overlay.classList.contains('open')) return;
        if (e.key === 'Escape')      closeLightbox();
        if (e.key === 'ArrowRight')  { currentIndex = (currentIndex + 1) % visibleItems.length; renderLightbox(); }
        if (e.key === 'ArrowLeft')   { currentIndex = (currentIndex - 1 + visibleItems.length) % visibleItems.length; renderLightbox(); }
    });
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
