<?php
/**
 * Página: Gestión de Asistencias (Alumnos y Profesores)
 * Proyecto Integrador - 3° BTI CRECE
 */

require_once __DIR__ . '/includes/db.php';

$successMsg = "";

// Procesar POSTs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'registrar_estudiante') {
            $nombre = trim($_POST['nombre']);
            $grado = $_POST['grado'];
            if (!empty($nombre)) {
                db_add_estudiante($nombre, $grado);
                $successMsg = "Alumno registrado con éxito.";
            }
        }
        
        elseif ($action === 'registrar_profesor') {
            $nombre = trim($_POST['nombre']);
            $materia = trim($_POST['materia']);
            if (!empty($nombre) && !empty($materia)) {
                db_add_profesor($nombre, $materia);
                $successMsg = "Profesor registrado con éxito.";
            }
        }
        
        elseif ($action === 'guardar_asistencia') {
            $tipo = $_POST['tipo'];
            $fecha = $_POST['fecha'];
            $asistencias = $_POST['asistencia'] ?? [];
            db_save_asistencias($tipo, $fecha, $asistencias);
            $successMsg = "Asistencia guardada correctamente.";
        }
    }
}

$pageTitle = "Registro de Asistencia";
require_once __DIR__ . '/includes/header.php';
?><style>
/* Estilos adicionales premium para la sección de asistencia */
.attendance-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-bottom: 3rem;
}

@media (max-width: 992px) {
    .attendance-grid {
        grid-template-columns: 1fr;
    }
}

.attendance-card {
    background-color: #ffffff;
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 20px var(--color-shadow);
}

.attendance-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.attendance-table th {
    text-align: left;
    padding: 0.75rem 1rem;
    background-color: #f7fafc;
    color: var(--color-secondary);
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--color-border);
}

.attendance-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--color-border);
    vertical-align: middle;
}

.attendance-row:hover {
    background-color: #fafbfd;
}

/* Radio buttons convertidos en botones de píldora premium sin envoltura */
.status-group {
    display: flex;
    flex-wrap: nowrap;
    gap: 0.25rem;
}

.status-label {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.35rem 0.6rem;
    border-radius: 50px;
    border: 1px solid var(--color-border);
    cursor: pointer;
    transition: var(--transition-fast);
    user-select: none;
    text-align: center;
    white-space: nowrap;
    display: inline-block;
}

.status-label:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background-color: var(--color-primary-light);
}

.status-radio {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

/* Colores y estilos al estar activo */
/* Presente: Verde */
.status-radio[value="Presente"]:checked + .status-label {
    background-color: #e6f6ec;
    color: #17bb52;
    border-color: #17bb52;
    box-shadow: 0 2px 6px rgba(23, 187, 82, 0.15);
}
/* Ausente: Rojo */
.status-radio[value="Ausente"]:checked + .status-label {
    background-color: #fce8e6;
    color: #e53e3e;
    border-color: #e53e3e;
    box-shadow: 0 2px 6px rgba(229, 62, 62, 0.15);
}
/* Llegada Tardía: Naranja */
.status-radio[value="Llegada Tardía"]:checked + .status-label {
    background-color: #fffaf0;
    color: #dd6b20;
    border-color: #dd6b20;
    box-shadow: 0 2px 6px rgba(221, 107, 32, 0.15);
}
/* Ausencia Justificada: Azul */
.status-radio[value="Ausencia Justificada"]:checked + .status-label {
    background-color: #ebf8ff;
    color: #3182ce;
    border-color: #3182ce;
    box-shadow: 0 2px 6px rgba(49, 130, 206, 0.15);
}

/* Formulario flotante tabulado con indicador estilo Aranduka */
.admin-tabs {
    display: flex;
    border-bottom: 2px solid var(--color-border);
    margin-bottom: 1.5rem;
}

.admin-tab-btn {
    flex: 1;
    padding: 0.75rem;
    text-align: center;
    font-weight: 700;
    font-size: 0.9rem;
    color: var(--color-secondary);
    background: none;
    border: none;
    cursor: pointer;
    transition: var(--transition-fast);
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    position: relative;
}

.admin-tab-btn::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 50%;
    width: 0;
    height: 2px;
    background-color: var(--color-primary);
    transition: var(--transition-fast);
    transform: translateX(-50%);
}

.admin-tab-btn.active::after {
    width: 80%;
}

.admin-tab-btn.active {
    color: var(--color-primary);
}

/* Badges de historial */
.badge-status {
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.25rem 0.6rem;
    border-radius: 50px;
    display: inline-block;
}
.badge-Presente { background-color: #e6f6ec; color: #17bb52; }
.badge-Ausente { background-color: #fce8e6; color: #e53e3e; }
.badge-Llegada-Tardia { background-color: #fffaf0; color: #dd6b20; }
.badge-Ausencia-Justificada { background-color: #ebf8ff; color: #3182ce; }

.premium-input {
    width: 100%;
    padding: 0.65rem 0.85rem;
    border: 1px solid var(--color-border);
    border-radius: 6px;
    font-family: var(--font-sans);
    font-size: 0.9rem;
    outline: none;
    transition: var(--transition-fast);
    background-color: #ffffff;
}
.premium-input:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(115, 0, 20, 0.08);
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

    <!-- Encabezado de la Sección -->
    <div class="section-header">
        <h1 class="section-title" id="attendance-main-title">Registro de Asistencia</h1>
        <p class="section-description">Control de presencia diario de alumnos y docentes del BTI.</p>
    </div>

    <!-- Mensajes de éxito -->
    <?php if (!empty($successMsg)): ?>
        <div style="background-color: #e6f6ec; border: 1px solid #17bb52; color: #17bb52; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; font-weight: 600;" id="success-banner">
            ✓ <?php echo htmlspecialchars($successMsg); ?>
        </div>
        <script>
            setTimeout(() => {
                const banner = document.getElementById('success-banner');
                if (banner) banner.style.display = 'none';
            }, 4000);
        </script>
    <?php endif; ?>

    <div class="attendance-grid">
        
        <!-- REGISTRO DE ASISTENCIA DIARIA -->
        <section class="attendance-card">
            <h2 style="color: var(--color-primary); font-size: 1.35rem; font-weight: 700; margin-bottom: 1.5rem;">Registro de Asistencia Diaria</h2>
            
            <form action="asistencia.php" method="POST" id="form-asistencia">
                <input type="hidden" name="action" value="guardar_asistencia">
                
                <!-- Selectores superiores -->
                <div style="display: flex; flex-wrap: wrap; gap: 1.25rem; margin-bottom: 2rem; align-items: flex-end;">
                    <!-- Selector de Tipo -->
                    <div style="display: flex; flex-direction: column; gap: 0.4rem; flex: 1 1 140px;">
                        <span class="filter-label" style="font-size: 0.78rem;">Tipo de Registro:</span>
                        <select id="reg-tipo" name="tipo" class="premium-select" style="width: 100%;">
                            <option value="alumno">Alumnos</option>
                            <option value="profesor">Docentes / Profesores</option>
                        </select>
                    </div>

                    <!-- Selector de Grado (Solo para Alumnos) -->
                    <div id="reg-grado-wrapper" style="display: flex; flex-direction: column; gap: 0.4rem; flex: 1 1 140px;">
                        <span class="filter-label" style="font-size: 0.78rem;">Grado:</span>
                        <select id="reg-grado" class="premium-select" style="width: 100%;">
                            <option value="5to">5to Grado</option>
                            <option value="6to">6to Grado</option>
                        </select>
                    </div>

                    <!-- Selector de Fecha -->
                    <div style="display: flex; flex-direction: column; gap: 0.4rem; flex: 1 1 160px;">
                        <span class="filter-label" style="font-size: 0.78rem;">Fecha del Registro:</span>
                        <input type="date" name="fecha" id="reg-fecha" class="premium-input" style="padding: 0.45rem 0.85rem;" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <!-- Lista de Personas -->
                <div style="max-height: 480px; overflow-y: auto; overflow-x: auto; -webkit-overflow-scrolling: touch; border: 1px solid var(--color-border); border-radius: 8px;">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th style="min-width: 220px;">Asistencia</th>
                            </tr>
                        </thead>
                        <tbody id="lista-personas">
                            <!-- Se carga dinámicamente con JS -->
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 1.5rem; text-align: right;">
                    <button type="submit" class="btn btn-primary" style="width: auto; padding: 0.75rem 2rem;">
                        ✓ Guardar Asistencia
                    </button>
                </div>
            </form>
        </section>

        <!-- AGREGAR NUEVOS ALUMNOS / PROFESORES -->
        <aside class="attendance-card" style="align-self: start;">
            <div class="admin-tabs">
                <button class="admin-tab-btn active" id="tab-alumnos" onclick="switchTab('alumno')">Nuevo Alumno</button>
                <button class="admin-tab-btn" id="tab-profesores" onclick="switchTab('profesor')">Nuevo Profesor</button>
            </div>

            <!-- Formulario Estudiante -->
            <div id="form-estudiante-container">
                <form action="asistencia.php" method="POST">
                    <input type="hidden" name="action" value="registrar_estudiante">
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <label class="filter-label" style="margin-bottom: 0.4rem; display: block;">Nombre Completo del Alumno:</label>
                            <input type="text" name="nombre" class="premium-input" placeholder="Ej. Juan Pérez" required>
                        </div>
                        <div>
                            <label class="filter-label" style="margin-bottom: 0.4rem; display: block;">Grado Académico:</label>
                            <select name="grado" class="premium-select" style="width: 100%;">
                                <option value="5to">5to Grado</option>
                                <option value="6to">6to Grado</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-top: 0.5rem;">
                            Registrar Alumno
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulario Profesor -->
            <div id="form-profesor-container" style="display: none;">
                <form action="asistencia.php" method="POST">
                    <input type="hidden" name="action" value="registrar_profesor">
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <label class="filter-label" style="margin-bottom: 0.4rem; display: block;">Nombre Completo del Docente:</label>
                            <input type="text" name="nombre" class="premium-input" placeholder="Ej. Prof. Hugo Rojas" required>
                        </div>
                        <div>
                            <label class="filter-label" style="margin-bottom: 0.4rem; display: block;">Asignatura / Materia:</label>
                            <input type="text" name="materia" class="premium-input" placeholder="Ej. Programación Móvil" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-top: 0.5rem;">
                            Registrar Docente
                        </button>
                    </div>
                </form>
            </div>
        </aside>

    </div>

    <!-- HISTORIAL Y CONSULTA -->
    <section class="attendance-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="color: var(--color-primary); font-size: 1.35rem; font-weight: 700; margin: 0;">Historial de Asistencias</h2>
            <a href="exportar_asistencia.php" class="btn btn-secondary" style="width: auto; padding: 0.5rem 1rem; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.85rem;" id="btn-exportar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Exportar Excel
            </a>
        </div>
        
        <!-- Controles de Filtros del Historial -->
        <div class="filter-wrapper" style="display: flex; flex-wrap: wrap; gap: 1.25rem; align-items: flex-end; padding: 1.25rem; border-radius: 8px; border: 1px solid var(--color-border); margin-bottom: 1.5rem;">
            <!-- Tipo -->
            <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                <span class="filter-label">Tipo:</span>
                <select id="hist-tipo" class="premium-select">
                    <option value="todos">Todos</option>
                    <option value="alumno">Alumnos</option>
                    <option value="profesor">Docentes</option>
                </select>
            </div>

            <!-- Grado -->
            <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                <span class="filter-label">Grado:</span>
                <select id="hist-grado" class="premium-select">
                    <option value="todos">Todos</option>
                    <option value="5to">5to Grado</option>
                    <option value="6to">6to Grado</option>
                </select>
            </div>

            <!-- Fecha -->
            <div style="display: flex; flex-direction: column; gap: 0.3rem; margin-left: auto;">
                <span class="filter-label">Filtrar Fecha:</span>
                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                    <input type="date" id="hist-fecha" class="premium-input" style="padding: 0.4rem 0.8rem; font-size: 0.88rem; width: auto;">
                    <button id="btn-clear-hist-date" style="background: none; border: none; color: var(--color-primary); font-size: 0.82rem; font-weight: 700; cursor: pointer; display: none;">Limpiar</button>
                </div>
            </div>
        </div>

        <!-- Tabla de Historial -->
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Grado / Especialidad</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="historial-tbody">
                    <!-- Cargado por JS -->
                </tbody>
            </table>
        </div>
        
        <div id="historial-vacio" class="placeholder-container" style="display: none; padding: 3rem 1rem;">
            <div class="placeholder-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 class="placeholder-title">Sin registros en el historial</h3>
            <p class="placeholder-text">Registra la asistencia en el panel superior para ver la información reflejada en esta tabla.</p>
        </div>
    </section>

</main>

<script>
// Base de datos inyectada desde PHP (via abstraction functions)
const db = <?php
    $db_js = [
        'estudiantes' => db_get_estudiantes(),
        'profesores'  => db_get_profesores(),
        'asistencias' => db_get_asistencias()
    ];
    echo json_encode($db_js, JSON_UNESCAPED_UNICODE);
?>;

document.addEventListener('DOMContentLoaded', () => {
    // Referencias DOM
    const regTipo = document.getElementById('reg-tipo');
    const regGrado = document.getElementById('reg-grado');
    const regGradoWrapper = document.getElementById('reg-grado-wrapper');
    const regFecha = document.getElementById('reg-fecha');
    const listaPersonas = document.getElementById('lista-personas');

    const histTipo = document.getElementById('hist-tipo');
    const histGrado = document.getElementById('hist-grado');
    const histFecha = document.getElementById('hist-fecha');
    const btnClearHistDate = document.getElementById('btn-clear-hist-date');
    const historialTbody = document.getElementById('historial-tbody');
    const historialVacio = document.getElementById('historial-vacio');

    // Cargar alumnos o profesores según selecciones del formulario
    function renderListaRegistro() {
        const tipo = regTipo.value;
        const grado = regGrado.value;
        const fecha = regFecha.value;
        
        listaPersonas.innerHTML = '';
        
        // Obtener asistencias existentes para esta fecha y tipo
        const asistenciasExistentes = db.asistencias.filter(a => a.tipo === tipo && a.fecha === fecha);
        
        let lista = [];
        if (tipo === 'alumno') {
            regGradoWrapper.style.display = 'flex';
            lista = db.estudiantes.filter(e => e.grado === grado);
        } else {
            regGradoWrapper.style.display = 'none';
            lista = db.profesores;
        }

        if (lista.length === 0) {
            listaPersonas.innerHTML = `<tr><td colspan="2" style="text-align: center; color: var(--color-secondary); padding: 2rem;">No hay registros cargados.</td></tr>`;
            return;
        }

        lista.forEach(persona => {
            // Buscar si ya tiene asistencia registrada para este día
            const registro = asistenciasExistentes.find(a => a.ref_id === persona.id);
            const estadoActivo = registro ? registro.estado : 'Presente'; // Por defecto Presente

            const tr = document.createElement('tr');
            tr.className = 'attendance-row';
            
            tr.innerHTML = `
                <td>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                            ${persona.nombre.charAt(0)}
                        </div>
                        <div>
                            <strong style="color: var(--color-text); font-size: 0.95rem;">${persona.nombre}</strong>
                            <span style="display: block; font-size: 0.78rem; color: var(--color-secondary);">
                                ${tipo === 'alumno' ? (persona.grado + ' Grado') : persona.materia}
                            </span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="status-group">
                        <label>
                            <input type="radio" name="asistencia[${persona.id}]" value="Presente" class="status-radio" ${estadoActivo === 'Presente' ? 'checked' : ''}>
                            <span class="status-label">Presente</span>
                        </label>
                        <label>
                            <input type="radio" name="asistencia[${persona.id}]" value="Ausente" class="status-radio" ${estadoActivo === 'Ausente' ? 'checked' : ''}>
                            <span class="status-label">Ausente</span>
                        </label>
                        <label>
                            <input type="radio" name="asistencia[${persona.id}]" value="Llegada Tardía" class="status-radio" ${estadoActivo === 'Llegada Tardía' ? 'checked' : ''}>
                            <span class="status-label">Tarde</span>
                        </label>
                        <label>
                            <input type="radio" name="asistencia[${persona.id}]" value="Ausencia Justificada" class="status-radio" ${estadoActivo === 'Ausencia Justificada' ? 'checked' : ''}>
                            <span class="status-label">Justificado</span>
                        </label>
                    </div>
                </td>
            `;
            listaPersonas.appendChild(tr);
        });
    }

    // Cargar historial
    function renderHistorial() {
        const tipo = histTipo.value;
        const grado = histGrado.value;
        const fecha = histFecha.value;

        // Ordenar asistencias por fecha descendente
        const asistenciasOrdenadas = [...db.asistencias].sort((a, b) => new Date(b.fecha) - new Date(a.fecha));

        historialTbody.innerHTML = '';
        let matchCount = 0;

        asistenciasOrdenadas.forEach(item => {
            const matchTipo = tipo === 'todos' || item.tipo === tipo;
            const matchGrado = grado === 'todos' || item.grado === grado;
            const matchFecha = !fecha || item.fecha === fecha;

            if (matchTipo && matchGrado && matchFecha) {
                matchCount++;
                const tr = document.createElement('tr');
                tr.className = 'attendance-row';
                
                // Formatear fecha a una legible
                const dateParts = item.fecha.split('-');
                const fechaLegible = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;

                // Formatear clase de badge
                const badgeClass = `badge-status badge-${item.estado.replace(/\s+/g, '-')}`;

                tr.innerHTML = `
                    <td><strong>${fechaLegible}</strong></td>
                    <td>${item.nombre}</td>
                    <td><span style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">${item.tipo === 'alumno' ? 'Alumno' : 'Docente'}</span></td>
                    <td>${item.tipo === 'alumno' ? (item.grado + ' Grado') : (item.materia || 'Especialidad')}</td>
                    <td><span class="${badgeClass}">${item.estado}</span></td>
                `;
                historialTbody.appendChild(tr);
            }
        });

        if (matchCount === 0) {
            historialTbody.style.display = 'none';
            historialVacio.style.display = 'block';
        } else {
            historialTbody.style.display = '';
            historialVacio.style.display = 'none';
        }

        // Actualizar el link de exportación con los filtros actuales
        const btnExportar = document.getElementById('btn-exportar');
        if (btnExportar) {
            btnExportar.href = `exportar_asistencia.php?tipo=${tipo}&grado=${grado}&fecha=${fecha}`;
        }
    }

    // Listeners de cambios
    regTipo.addEventListener('change', renderListaRegistro);
    regGrado.addEventListener('change', renderListaRegistro);
    regFecha.addEventListener('change', renderListaRegistro);

    histTipo.addEventListener('change', renderHistorial);
    histGrado.addEventListener('change', renderHistorial);
    
    histFecha.addEventListener('input', () => {
        if (histFecha.value) {
            btnClearHistDate.style.display = 'inline-block';
        } else {
            btnClearHistDate.style.display = 'none';
        }
        renderHistorial();
    });

    btnClearHistDate.addEventListener('click', () => {
        histFecha.value = '';
        btnClearHistDate.style.display = 'none';
        renderHistorial();
    });

    // Cargas iniciales
    renderListaRegistro();
    renderHistorial();
});

// Cambiar de Pestaña para carga
function switchTab(tipo) {
    const tabAlumnos = document.getElementById('tab-alumnos');
    const tabProfesores = document.getElementById('tab-profesores');
    const formEstudiante = document.getElementById('form-estudiante-container');
    const formProfesor = document.getElementById('form-profesor-container');

    if (tipo === 'alumno') {
        tabAlumnos.classList.add('active');
        tabProfesores.classList.remove('active');
        formEstudiante.style.display = 'block';
        formProfesor.style.display = 'none';
    } else {
        tabAlumnos.classList.remove('active');
        tabProfesores.classList.add('active');
        formEstudiante.style.display = 'none';
        formProfesor.style.display = 'block';
    }
}
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
