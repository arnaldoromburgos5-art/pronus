<?php
/**
 * Componente modular: Conexión Híbrida a Base de Datos
 * Proyecto Integrador - 3° BTI CRECE
 * 
 * Este script intenta conectarse a una base de datos MySQL (por defecto en XAMPP).
 * Si no está disponible o no existe, realiza un fallback automático a almacenamiento JSON local.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = 'localhost';
$db_name = 'crece_bti';
$db_user = 'root';
$db_pass = '';

$pdo = null;
$db_mode = 'json'; // Modo por defecto en caso de fallo

try {
    // Conexión PDO con un timeout corto para que el fallback sea inmediato si MySQL está apagado
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 2
    ]);
    $db_mode = 'mysql';
} catch (PDOException $e) {
    $pdo = null;
    $db_mode = 'json';
}

// ── AUXILIARES ALMACENAMIENTO JSON ─────────────────────────────────────

function getJsonPath() {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $localPath = $dir . '/asistencia_db.json';
    if (!is_writable(dirname($localPath)) && !is_writable($localPath)) {
        return '/tmp/asistencia_db.json';
    }
    return $localPath;
}

function getJsonData() {
    if (isset($_SESSION['asistencia_db'])) {
        return $_SESSION['asistencia_db'];
    }
    $path = getJsonPath();
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $data = json_decode($content, true);
        if ($data) {
            $_SESSION['asistencia_db'] = $data;
            return $data;
        }
    }
    
    // Datos iniciales por defecto si no existe el JSON
    $defaultData = [
        "estudiantes" => [
            ["id" => 1, "nombre" => "Carlos Mendoza", "grado" => "5to"],
            ["id" => 2, "nombre" => "Ana Gómez", "grado" => "5to"],
            ["id" => 3, "nombre" => "Luis Peralta", "grado" => "5to"],
            ["id" => 4, "nombre" => "Sofía Rodriguez", "grado" => "6to"],
            ["id" => 5, "nombre" => "Diego Martínez", "grado" => "6to"],
            ["id" => 6, "nombre" => "Elena Rostova", "grado" => "6to"]
        ],
        "profesores" => [
            ["id" => 1, "nombre" => "Prof. Lic. Carlos Ferreira", "materia" => "Programación Web"],
            ["id" => 2, "nombre" => "Prof. Ing. Andrea Espínola", "materia" => "Bases de Datos"],
            ["id" => 3, "nombre" => "Prof. Lic. Mabel Rojas", "materia" => "Análisis y Diseño"],
            ["id" => 4, "nombre" => "Prof. Ing. Gustavo Galeano", "materia" => "Redes de Computadoras"]
        ],
        "asistencias" => [
            ["id" => 1, "tipo" => "alumno", "ref_id" => 1, "nombre" => "Carlos Mendoza", "grado" => "5to", "fecha" => "2026-06-17", "estado" => "Presente"],
            ["id" => 2, "tipo" => "alumno", "ref_id" => 2, "nombre" => "Ana Gómez", "grado" => "5to", "fecha" => "2026-06-17", "estado" => "Llegada Tardía"],
            ["id" => 3, "tipo" => "alumno", "ref_id" => 4, "nombre" => "Sofía Rodriguez", "grado" => "6to", "fecha" => "2026-06-17", "estado" => "Presente"],
            ["id" => 4, "tipo" => "profesor", "ref_id" => 1, "nombre" => "Prof. Lic. Carlos Ferreira", "materia" => "Programación Web", "fecha" => "2026-06-17", "estado" => "Presente"]
        ]
    ];
    saveJsonData($defaultData);
    return $defaultData;
}

function saveJsonData($data) {
    $_SESSION['asistencia_db'] = $data;
    $path = getJsonPath();
    @file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}


// ── MÉTODOS DE ABSTRACCIÓN DE BASE DE DATOS (CRUD) ──────────────────────

// Obtener Alumnos
function db_get_estudiantes() {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            $stmt = $pdo->query("SELECT e.id, e.nombre, g.nombre AS grado_nombre, CASE WHEN g.nombre LIKE '%5to%' THEN '5to' ELSE '6to' END AS grado FROM estudiantes e LEFT JOIN grados g ON e.grado_id = g.id");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // Fallback a JSON si la consulta falla
        }
    }
    $data = getJsonData();
    return $data['estudiantes'];
}

// Obtener Profesores
function db_get_profesores() {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            $stmt = $pdo->query("SELECT id, nombre, materia FROM profesores");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // Fallback
        }
    }
    $data = getJsonData();
    return $data['profesores'];
}

// Obtener Asistencias
function db_get_asistencias() {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            $sql = "
                SELECT 
                    a.id, 
                    a.tipo, 
                    a.fecha, 
                    a.estado,
                    CASE 
                        WHEN a.tipo = 'alumno' THEN a.estudiante_id 
                        ELSE a.profesor_id 
                    END AS ref_id,
                    CASE 
                        WHEN a.tipo = 'alumno' THEN e.nombre 
                        ELSE p.nombre 
                    END AS nombre,
                    CASE 
                        WHEN a.tipo = 'alumno' THEN (CASE WHEN g.nombre LIKE '%5to%' THEN '5to' ELSE '6to' END)
                        ELSE NULL 
                    END AS grado,
                    CASE 
                        WHEN a.tipo = 'profesor' THEN p.materia 
                        ELSE NULL 
                    END AS materia
                FROM asistencias a
                LEFT JOIN estudiantes e ON a.estudiante_id = e.id
                LEFT JOIN grados g ON e.grado_id = g.id
                LEFT JOIN profesores p ON a.profesor_id = p.id
            ";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // Fallback
        }
    }
    $data = getJsonData();
    return $data['asistencias'];
}

// Registrar Alumno
function db_add_estudiante($nombre, $grado) {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            // Obtener ID del grado correspondiente
            $gradoNombre = ($grado === '5to') ? '5to Grado' : '6to Grado';
            $stmt = $pdo->prepare("SELECT id FROM grados WHERE nombre = ?");
            $stmt->execute([$gradoNombre]);
            $gradoId = $stmt->fetchColumn();
            
            if (!$gradoId) {
                // Si por alguna razón no existe el grado, insertarlo
                $stmt = $pdo->prepare("INSERT INTO grados (nombre) VALUES (?)");
                $stmt->execute([$gradoNombre]);
                $gradoId = $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare("INSERT INTO estudiantes (nombre, grado_id) VALUES (?, ?)");
            return $stmt->execute([$nombre, $gradoId]);
        } catch (PDOException $e) {
            // Fallback
        }
    }
    $data = getJsonData();
    $newId = count($data['estudiantes']) > 0 ? max(array_column($data['estudiantes'], 'id')) + 1 : 1;
    $data['estudiantes'][] = [
        "id" => $newId,
        "nombre" => $nombre,
        "grado" => $grado
    ];
    saveJsonData($data);
    return true;
}

// Registrar Profesor
function db_add_profesor($nombre, $materia) {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            $stmt = $pdo->prepare("INSERT INTO profesores (nombre, materia) VALUES (?, ?)");
            return $stmt->execute([$nombre, $materia]);
        } catch (PDOException $e) {
            // Fallback
        }
    }
    $data = getJsonData();
    $newId = count($data['profesores']) > 0 ? max(array_column($data['profesores'], 'id')) + 1 : 1;
    $data['profesores'][] = [
        "id" => $newId,
        "nombre" => $nombre,
        "materia" => $materia
    ];
    saveJsonData($data);
    return true;
}

// Guardar Asistencias
function db_save_asistencias($tipo, $fecha, $asistencias) {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            $pdo->beginTransaction();
            
            // Eliminar registros existentes para ese tipo y fecha
            if ($tipo === 'alumno') {
                $stmt = $pdo->prepare("DELETE FROM asistencias WHERE tipo = 'alumno' AND fecha = ?");
                $stmt->execute([$fecha]);
                
                // Insertar los nuevos registros
                $stmt = $pdo->prepare("INSERT INTO asistencias (tipo, estudiante_id, fecha, estado) VALUES ('alumno', ?, ?, ?)");
                foreach ($asistencias as $refId => $estado) {
                    $stmt->execute([(int)$refId, $fecha, $estado]);
                }
            } else {
                $stmt = $pdo->prepare("DELETE FROM asistencias WHERE tipo = 'profesor' AND fecha = ?");
                $stmt->execute([$fecha]);
                
                // Insertar los nuevos registros
                $stmt = $pdo->prepare("INSERT INTO asistencias (tipo, profesor_id, fecha, estado) VALUES ('profesor', ?, ?, ?)");
                foreach ($asistencias as $refId => $estado) {
                    $stmt->execute([(int)$refId, $fecha, $estado]);
                }
            }
            
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            // Fallback
        }
    }
    
    // Modo JSON Fallback
    $data = getJsonData();
    
    // Eliminar previos
    $data['asistencias'] = array_filter($data['asistencias'], function($item) use ($tipo, $fecha) {
        return !($item['tipo'] === $tipo && $item['fecha'] === $fecha);
    });
    $data['asistencias'] = array_values($data['asistencias']);
    
    $nextId = count($data['asistencias']) > 0 ? max(array_column($data['asistencias'], 'id')) + 1 : 1;
    
    foreach ($asistencias as $refId => $estado) {
        if ($tipo === 'alumno') {
            $estudiante = null;
            foreach ($data['estudiantes'] as $est) {
                if ($est['id'] == $refId) { $estudiante = $est; break; }
            }
            if ($estudiante) {
                $data['asistencias'][] = [
                    "id" => $nextId++,
                    "tipo" => "alumno",
                    "ref_id" => (int)$refId,
                    "nombre" => $estudiante['nombre'],
                    "grado" => $estudiante['grado'],
                    "fecha" => $fecha,
                    "estado" => $estado
                ];
            }
        } else {
            $profesor = null;
            foreach ($data['profesores'] as $prof) {
                if ($prof['id'] == $refId) { $profesor = $prof; break; }
            }
            if ($profesor) {
                $data['asistencias'][] = [
                    "id" => $nextId++,
                    "tipo" => "profesor",
                    "ref_id" => (int)$refId,
                    "nombre" => $profesor['nombre'],
                    "materia" => $profesor['materia'],
                    "fecha" => $fecha,
                    "estado" => $estado
                ];
            }
        }
    }
    saveJsonData($data);
    return true;
}

// Guardar Mensaje de Contacto
function db_add_mensaje($nombre, $email, $asunto, $mensaje) {
    global $pdo, $db_mode;
    if ($db_mode === 'mysql') {
        try {
            // Asegurarnos de que la tabla existe
            $pdo->exec("CREATE TABLE IF NOT EXISTS mensajes_contacto (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                asunto VARCHAR(100) NOT NULL,
                mensaje TEXT NOT NULL,
                fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB");
            
            $stmt = $pdo->prepare("INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$nombre, $email, $asunto, $mensaje]);
        } catch (PDOException $e) {
            // Fallback to JSON
        }
    }
    
    // Fallback JSON
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $path = $dir . '/mensajes_contacto.json';
    $data = [];
    if (file_exists($path)) {
        $data = json_decode(file_get_contents($path), true) ?: [];
    }
    $newId = count($data) > 0 ? max(array_column($data, 'id')) + 1 : 1;
    $data[] = [
        "id" => $newId,
        "nombre" => $nombre,
        "email" => $email,
        "asunto" => $asunto,
        "mensaje" => $mensaje,
        "fecha_envio" => date('Y-m-d H:i:s')
    ];
    @file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

