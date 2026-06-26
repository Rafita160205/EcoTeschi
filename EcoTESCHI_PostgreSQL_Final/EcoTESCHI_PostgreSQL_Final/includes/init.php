<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function db() {
    global $conn;
    return $conn;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash flash-' . h($flash['type']) . '">' . h($flash['message']) . '</div>';
    }
}

function truthy($value) {
    return $value === true || $value === 1 || $value === '1' || $value === 't' || $value === 'true' || $value === 'TRUE';
}

function normalize_user($u) {
    if (!$u) return null;
    $u['id'] = (int)$u['id'];
    $u['semestre'] = (int)$u['semestre'];
    $u['puntos'] = (int)$u['puntos'];
    return $u;
}

function normalize_campaign($c) {
    if (!$c) return null;
    $c['id'] = (int)$c['id'];
    $c['cupo'] = (int)$c['cupo'];
    $c['puntos_recompensa'] = (int)$c['puntos_recompensa'];
    $c['meta'] = (float)$c['meta'];
    $c['hora'] = substr((string)$c['hora'], 0, 5);
    return $c;
}

function normalize_registration($r) {
    if (!$r) return null;
    $r['id'] = (int)$r['id'];
    $r['user_id'] = (int)$r['user_id'];
    $r['campaign_id'] = (int)$r['campaign_id'];
    return $r;
}

function normalize_attendance($a) {
    if (!$a) return null;
    $a['id'] = (int)$a['id'];
    $a['user_id'] = (int)$a['user_id'];
    $a['campaign_id'] = (int)$a['campaign_id'];
    $a['asistio'] = truthy($a['asistio']);
    $a['cantidad_aportada'] = (float)$a['cantidad_aportada'];
    $a['puntos_otorgados'] = (int)$a['puntos_otorgados'];
    $a['validado_por'] = $a['validado_por'] === null ? null : (int)$a['validado_por'];
    return $a;
}

function ensure_schema() {
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    matricula VARCHAR(40) NOT NULL UNIQUE,
    carrera VARCHAR(140) NOT NULL,
    semestre INTEGER NOT NULL DEFAULT 1,
    correo VARCHAR(140) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    puntos INTEGER NOT NULL DEFAULT 0,
    nivel VARCHAR(60) NOT NULL DEFAULT 'Semilla',
    rol VARCHAR(30) NOT NULL DEFAULT 'estudiante',
    avatar_animal VARCHAR(10) NOT NULL DEFAULT '🐝',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS campaigns (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(160) NOT NULL,
    descripcion TEXT NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    lugar VARCHAR(150) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    cupo INTEGER NOT NULL DEFAULT 30,
    puntos_recompensa INTEGER NOT NULL DEFAULT 50,
    meta NUMERIC(12,2) NOT NULL DEFAULT 100,
    unidad VARCHAR(60) NOT NULL DEFAULT 'piezas',
    estado VARCHAR(40) NOT NULL DEFAULT 'Activa',
    creado_por INTEGER REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    campaign_id INTEGER NOT NULL REFERENCES campaigns(id) ON DELETE CASCADE,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT registrations_unique UNIQUE(user_id, campaign_id)
);

CREATE TABLE IF NOT EXISTS attendances (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    campaign_id INTEGER NOT NULL REFERENCES campaigns(id) ON DELETE CASCADE,
    asistio BOOLEAN NOT NULL DEFAULT FALSE,
    cantidad_aportada NUMERIC(12,2) NOT NULL DEFAULT 0,
    puntos_otorgados INTEGER NOT NULL DEFAULT 0,
    validado_por INTEGER REFERENCES users(id) ON DELETE SET NULL,
    fecha_validacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT attendances_unique UNIQUE(user_id, campaign_id)
);

CREATE TABLE IF NOT EXISTS achievements (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    puntos_necesarios INTEGER NOT NULL,
    icono VARCHAR(20) NOT NULL DEFAULT '🌱'
);

CREATE TABLE IF NOT EXISTS user_achievements (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    achievement_id INTEGER NOT NULL REFERENCES achievements(id) ON DELETE CASCADE,
    fecha_obtenida TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT user_achievements_unique UNIQUE(user_id, achievement_id)
);

CREATE INDEX IF NOT EXISTS idx_registrations_user ON registrations(user_id);
CREATE INDEX IF NOT EXISTS idx_registrations_campaign ON registrations(campaign_id);
CREATE INDEX IF NOT EXISTS idx_attendances_user ON attendances(user_id);
CREATE INDEX IF NOT EXISTS idx_attendances_campaign ON attendances(campaign_id);
SQL;
    db()->exec($sql);
    seed_database_if_empty();
}

function seed_database_if_empty() {
    $count = (int)db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($count > 0) return;

    db()->beginTransaction();
    try {
        $stmt = db()->prepare("INSERT INTO users (id,nombre,matricula,carrera,semestre,correo,password,puntos,nivel,rol,avatar_animal) VALUES
            (1,'Administrador TESCHI','ADMIN001','Coordinación ambiental',0,'admin@teschi.edu.mx',:adminpass,0,'Administrador','admin','🦉'),
            (2,'Alumno Demo','20260001','Ingeniería en Sistemas Computacionales',6,'alumno@teschi.edu.mx',:alumnopass,170,'Brote','estudiante','🐝'),
            (3,'María Verde','20260002','Ingeniería Industrial',4,'maria@teschi.edu.mx',:mariapass,410,'Árbol Joven','estudiante','🐢')
        ");
        $stmt->execute([':adminpass'=>'$2y$12$YvH8dS2nbgDmjBniA3qXC.SVmO5Hfa/dHjr8E66RnkXuZCkw3w0CK', ':alumnopass'=>'$2y$12$.Cs5EsFtOs54sJv5jeOqVuPGHpg2EeCaGLvUTOUsAfB/KZU85aNTe', ':mariapass'=>'$2y$12$2ZnE/SJ4xPDPkigJN1jMyOFmSgpe6V3yU8tqrINbYxtTHx60OJfxG']);

        db()->exec("INSERT INTO campaigns (id,titulo,descripcion,categoria,lugar,fecha,hora,cupo,puntos_recompensa,meta,unidad,estado,creado_por) VALUES
            (1,'Recolección de botellas PET','Campaña universitaria para recolectar botellas de plástico y reducir residuos dentro del campus.','Reciclaje PET','Explanada principal','2026-07-01','10:00',60,50,500,'botellas','Activa',1),
            (2,'Tapitas solidarias TESCHI','Recolección de tapitas para fomentar cultura ambiental y apoyo social desde la comunidad estudiantil.','Tapitas solidarias','Entrada principal','2026-07-03','09:30',80,40,800,'tapitas','Activa',1),
            (3,'Jornada de limpieza del campus','Limpieza colaborativa de áreas verdes, pasillos y zonas comunes de la universidad.','Limpieza','Cancha y áreas verdes','2026-07-05','08:30',45,70,5,'zonas atendidas','Activa',1),
            (4,'Reforestación TESCHI','Actividad de plantación y cuidado de árboles en zonas verdes del campus.','Reforestación','Área verde norte','2026-07-08','11:00',35,100,30,'árboles','Activa',1),
            (5,'Reciclaje electrónico','Recepción de pilas, cables, cargadores y residuos electrónicos para manejo responsable.','Reciclaje electrónico','Edificio de Sistemas','2026-07-12','12:00',40,80,100,'piezas','Activa',1),
            (6,'Cuidado del agua en el campus','Campaña de sensibilización y detección de fugas para cuidar el recurso hídrico.','Cuidado del agua','Pasillos principales','2026-07-15','10:30',50,45,20,'reportes','Activa',1)
        ");

        db()->exec("INSERT INTO registrations (id,user_id,campaign_id) VALUES
            (1,2,1),(2,2,3),(3,3,1),(4,3,4)
        ");

        db()->exec("INSERT INTO attendances (id,user_id,campaign_id,asistio,cantidad_aportada,puntos_otorgados,validado_por) VALUES
            (1,2,1,TRUE,25,50,1),
            (2,2,3,TRUE,1,70,1),
            (3,3,1,TRUE,45,50,1),
            (4,3,4,TRUE,3,100,1)
        ");

        db()->exec("INSERT INTO achievements (id,nombre,descripcion,puntos_necesarios,icono) VALUES
            (1,'Primer paso verde','Participar en tu primera campaña ambiental.',50,'🌱'),
            (2,'Brote activo','Acumular al menos 120 EcoPuntos.',120,'🌿'),
            (3,'Árbol joven','Acumular al menos 350 EcoPuntos.',350,'🌳'),
            (4,'Guardián verde','Acumular al menos 650 EcoPuntos.',650,'🛡️'),
            (5,'Embajador ambiental','Acumular al menos 1000 EcoPuntos.',1000,'🏆')
        ");

        db()->exec("INSERT INTO user_achievements (id,user_id,achievement_id) VALUES
            (1,2,1),(2,2,2),(3,3,1),(4,3,2),(5,3,3)
        ");

        db()->exec("SELECT setval(pg_get_serial_sequence('users','id'), COALESCE((SELECT MAX(id) FROM users),1), true)");
        db()->exec("SELECT setval(pg_get_serial_sequence('campaigns','id'), COALESCE((SELECT MAX(id) FROM campaigns),1), true)");
        db()->exec("SELECT setval(pg_get_serial_sequence('registrations','id'), COALESCE((SELECT MAX(id) FROM registrations),1), true)");
        db()->exec("SELECT setval(pg_get_serial_sequence('attendances','id'), COALESCE((SELECT MAX(id) FROM attendances),1), true)");
        db()->exec("SELECT setval(pg_get_serial_sequence('achievements','id'), COALESCE((SELECT MAX(id) FROM achievements),1), true)");
        db()->exec("SELECT setval(pg_get_serial_sequence('user_achievements','id'), COALESCE((SELECT MAX(id) FROM user_achievements),1), true)");

        db()->commit();
    } catch (Exception $e) {
        db()->rollBack();
        throw $e;
    }
}

ensure_schema();

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) redirect('login.php');
}

function all_users() {
    $rows = db()->query("SELECT * FROM users ORDER BY id")->fetchAll();
    return array_map('normalize_user', $rows);
}

function all_campaigns() {
    $rows = db()->query("SELECT * FROM campaigns ORDER BY id")->fetchAll();
    return array_map('normalize_campaign', $rows);
}

function all_registrations() {
    $rows = db()->query("SELECT * FROM registrations ORDER BY id")->fetchAll();
    return array_map('normalize_registration', $rows);
}

function all_attendances() {
    $rows = db()->query("SELECT * FROM attendances ORDER BY id")->fetchAll();
    return array_map('normalize_attendance', $rows);
}

function all_achievements() {
    $rows = db()->query("SELECT * FROM achievements ORDER BY puntos_necesarios")->fetchAll();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
        $r['puntos_necesarios'] = (int)$r['puntos_necesarios'];
    }
    return $rows;
}

function all_user_achievements() {
    $rows = db()->query("SELECT * FROM user_achievements ORDER BY id")->fetchAll();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
        $r['user_id'] = (int)$r['user_id'];
        $r['achievement_id'] = (int)$r['achievement_id'];
    }
    return $rows;
}

function find_user_by_id($id) {
    $stmt = db()->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id'=>(int)$id]);
    return normalize_user($stmt->fetch());
}

function current_user() {
    return is_logged_in() ? find_user_by_id($_SESSION['user_id']) : null;
}

function find_user_by_login($login) {
    $login = strtolower(trim($login));
    $stmt = db()->prepare("SELECT * FROM users WHERE LOWER(correo)=:login OR LOWER(matricula)=:login LIMIT 1");
    $stmt->execute([':login'=>$login]);
    return normalize_user($stmt->fetch());
}

function verify_demo_password($input, $stored) {
    if (str_starts_with((string)$stored, '$2y$') || str_starts_with((string)$stored, '$argon2')) {
        return password_verify($input, $stored);
    }
    return hash_equals((string)$stored, (string)$input);
}

function save_user($updated) {
    $current = find_user_by_id($updated['id'] ?? 0);
    if (!$current) return false;
    $u = array_merge($current, $updated);
    try {
        $stmt = db()->prepare("UPDATE users SET nombre=:nombre, matricula=:matricula, carrera=:carrera, semestre=:semestre, correo=:correo, password=:password, puntos=:puntos, nivel=:nivel, rol=:rol, avatar_animal=:avatar_animal WHERE id=:id");
        return $stmt->execute([
            ':id'=>(int)$u['id'],
            ':nombre'=>$u['nombre'],
            ':matricula'=>$u['matricula'],
            ':carrera'=>$u['carrera'],
            ':semestre'=>(int)$u['semestre'],
            ':correo'=>$u['correo'],
            ':password'=>$u['password'],
            ':puntos'=>(int)$u['puntos'],
            ':nivel'=>$u['nivel'],
            ':rol'=>$u['rol'],
            ':avatar_animal'=>$u['avatar_animal'] ?? '🐝'
        ]);
    } catch (Exception $e) {
        return false;
    }
}

function create_user($data) {
    $stmt = db()->prepare("INSERT INTO users (nombre,matricula,carrera,semestre,correo,password,puntos,nivel,rol,avatar_animal) VALUES (:nombre,:matricula,:carrera,:semestre,:correo,:password,0,'Semilla','estudiante',:avatar_animal) RETURNING *");
    $stmt->execute([
        ':nombre'=>$data['nombre'],
        ':matricula'=>$data['matricula'],
        ':carrera'=>$data['carrera'],
        ':semestre'=>(int)$data['semestre'],
        ':correo'=>$data['correo'],
        ':password'=>$data['password'],
        ':avatar_animal'=>$data['avatar_animal'] ?? '🐝'
    ]);
    return normalize_user($stmt->fetch());
}

function require_role($roles) {
    $role = $_SESSION['rol'] ?? '';
    if (!in_array($role, (array)$roles, true)) {
        set_flash('error', 'No tienes permisos para entrar a esa sección.');
        redirect('dashboard.php');
    }
}

function level_from_points($points) {
    $points = (int)$points;
    if ($points >= 1000) return 'Embajador Ambiental';
    if ($points >= 650) return 'Guardián Verde';
    if ($points >= 350) return 'Árbol Joven';
    if ($points >= 120) return 'Brote';
    return 'Semilla';
}

function next_level_info($points) {
    $levels = [
        ['name'=>'Semilla','points'=>0],
        ['name'=>'Brote','points'=>120],
        ['name'=>'Árbol Joven','points'=>350],
        ['name'=>'Guardián Verde','points'=>650],
        ['name'=>'Embajador Ambiental','points'=>1000]
    ];
    $points = (int)$points;
    $current = $levels[0];
    $next = null;
    foreach ($levels as $i => $level) {
        if ($points >= $level['points']) {
            $current = $level;
            $next = $levels[$i + 1] ?? null;
        }
    }
    if (!$next) return ['current'=>$current['name'], 'next'=>'Máximo nivel', 'percent'=>100, 'missing'=>0];
    $range = $next['points'] - $current['points'];
    $progress = $points - $current['points'];
    return ['current'=>$current['name'], 'next'=>$next['name'], 'percent'=>max(0, min(100, round(($progress / $range) * 100))), 'missing'=>max(0, $next['points'] - $points)];
}

function update_user_level($user_id) {
    $u = find_user_by_id($user_id);
    if (!$u || ($u['rol'] ?? '') === 'admin') return;
    $u['nivel'] = level_from_points($u['puntos'] ?? 0);
    save_user($u);
}

function campaign_by_id($id) {
    $stmt = db()->prepare("SELECT * FROM campaigns WHERE id = :id");
    $stmt->execute([':id'=>(int)$id]);
    return normalize_campaign($stmt->fetch());
}

function create_campaign($data) {
    $stmt = db()->prepare("INSERT INTO campaigns (titulo,descripcion,categoria,lugar,fecha,hora,cupo,puntos_recompensa,meta,unidad,estado,creado_por) VALUES (:titulo,:descripcion,:categoria,:lugar,:fecha,:hora,:cupo,:puntos_recompensa,:meta,:unidad,:estado,:creado_por) RETURNING *");
    $stmt->execute([
        ':titulo'=>$data['titulo'],
        ':descripcion'=>$data['descripcion'],
        ':categoria'=>$data['categoria'],
        ':lugar'=>$data['lugar'],
        ':fecha'=>$data['fecha'],
        ':hora'=>$data['hora'],
        ':cupo'=>(int)$data['cupo'],
        ':puntos_recompensa'=>(int)$data['puntos_recompensa'],
        ':meta'=>(float)$data['meta'],
        ':unidad'=>$data['unidad'],
        ':estado'=>$data['estado'],
        ':creado_por'=>$data['creado_por'] ?? null
    ]);
    return normalize_campaign($stmt->fetch());
}

function campaign_registered_count($campaign_id) {
    $stmt = db()->prepare("SELECT COUNT(*) FROM registrations WHERE campaign_id = :id");
    $stmt->execute([':id'=>(int)$campaign_id]);
    return (int)$stmt->fetchColumn();
}

function user_is_registered($user_id, $campaign_id) {
    $stmt = db()->prepare("SELECT COUNT(*) FROM registrations WHERE user_id=:user_id AND campaign_id=:campaign_id");
    $stmt->execute([':user_id'=>(int)$user_id, ':campaign_id'=>(int)$campaign_id]);
    return (int)$stmt->fetchColumn() > 0;
}

function add_registration($user_id, $campaign_id) {
    $campaign = campaign_by_id($campaign_id);
    if (!$campaign) throw new Exception('Campaña no encontrada.');
    if (($campaign['estado'] ?? '') !== 'Activa') throw new Exception('La campaña no está activa.');
    if (user_is_registered($user_id, $campaign_id)) return false;
    if (campaign_registered_count($campaign_id) >= (int)$campaign['cupo']) throw new Exception('El cupo está lleno.');
    $stmt = db()->prepare("INSERT INTO registrations (user_id,campaign_id) VALUES (:user_id,:campaign_id) ON CONFLICT (user_id,campaign_id) DO NOTHING RETURNING id");
    $stmt->execute([':user_id'=>(int)$user_id, ':campaign_id'=>(int)$campaign_id]);
    return (bool)$stmt->fetchColumn();
}

function get_attendance($user_id, $campaign_id) {
    $stmt = db()->prepare("SELECT * FROM attendances WHERE user_id=:user_id AND campaign_id=:campaign_id LIMIT 1");
    $stmt->execute([':user_id'=>(int)$user_id, ':campaign_id'=>(int)$campaign_id]);
    return normalize_attendance($stmt->fetch());
}

function get_user_registrations($user_id) {
    $stmt = db()->prepare("SELECT r.id, r.user_id, r.campaign_id, r.fecha_registro, c.*, COALESCE(a.asistio,FALSE) AS asistio, COALESCE(a.puntos_otorgados,0) AS puntos_otorgados
        FROM registrations r
        INNER JOIN campaigns c ON c.id = r.campaign_id
        LEFT JOIN attendances a ON a.user_id = r.user_id AND a.campaign_id = r.campaign_id
        WHERE r.user_id = :user_id
        ORDER BY c.fecha DESC, c.hora DESC");
    $stmt->execute([':user_id'=>(int)$user_id]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row = array_merge(normalize_campaign($row), [
            'id'=>(int)$row['id'],
            'user_id'=>(int)$row['user_id'],
            'campaign_id'=>(int)$row['campaign_id'],
            'fecha_registro'=>$row['fecha_registro'],
            'asistio'=>truthy($row['asistio']),
            'puntos_otorgados'=>(int)$row['puntos_otorgados']
        ]);
    }
    return $rows;
}

function get_campaign_participants($campaign_id) {
    $stmt = db()->prepare("SELECT u.id AS user_id, u.nombre, u.matricula, u.carrera, r.fecha_registro,
        COALESCE(a.asistio,FALSE) AS asistio, COALESCE(a.cantidad_aportada,0) AS cantidad_aportada, COALESCE(a.puntos_otorgados,0) AS puntos_otorgados
        FROM registrations r
        INNER JOIN users u ON u.id = r.user_id
        LEFT JOIN attendances a ON a.user_id = r.user_id AND a.campaign_id = r.campaign_id
        WHERE r.campaign_id = :campaign_id
        ORDER BY u.nombre");
    $stmt->execute([':campaign_id'=>(int)$campaign_id]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) {
        $r['user_id'] = (int)$r['user_id'];
        $r['asistio'] = truthy($r['asistio']);
        $r['cantidad_aportada'] = (float)$r['cantidad_aportada'];
        $r['puntos_otorgados'] = (int)$r['puntos_otorgados'];
    }
    return $rows;
}

function unlock_achievements_for_user($user_id) {
    $u = find_user_by_id($user_id);
    if (!$u || ($u['rol'] ?? '') !== 'estudiante') return;
    $stmt = db()->prepare("INSERT INTO user_achievements (user_id, achievement_id)
        SELECT :user_id, id FROM achievements
        WHERE puntos_necesarios <= :points
        ON CONFLICT (user_id, achievement_id) DO NOTHING");
    $stmt->execute([':user_id'=>(int)$user_id, ':points'=>(int)$u['puntos']]);
}

function mark_attendance($user_id, $campaign_id, $asistio, $cantidad, $admin_id) {
    $campaign = campaign_by_id($campaign_id);
    if (!$campaign) throw new Exception('Campaña no encontrada.');
    $existing = get_attendance($user_id, $campaign_id);
    $oldPoints = (int)($existing['puntos_otorgados'] ?? 0);
    $newPoints = $asistio ? (int)$campaign['puntos_recompensa'] : 0;

    db()->beginTransaction();
    try {
        $stmt = db()->prepare("INSERT INTO attendances (user_id,campaign_id,asistio,cantidad_aportada,puntos_otorgados,validado_por,fecha_validacion)
            VALUES (:user_id,:campaign_id,:asistio,:cantidad,:puntos,:admin_id,CURRENT_TIMESTAMP)
            ON CONFLICT (user_id,campaign_id) DO UPDATE SET
                asistio=EXCLUDED.asistio,
                cantidad_aportada=EXCLUDED.cantidad_aportada,
                puntos_otorgados=EXCLUDED.puntos_otorgados,
                validado_por=EXCLUDED.validado_por,
                fecha_validacion=CURRENT_TIMESTAMP");
        $stmt->execute([
            ':user_id'=>(int)$user_id,
            ':campaign_id'=>(int)$campaign_id,
            ':asistio'=>$asistio ? 1 : 0,
            ':cantidad'=>(float)$cantidad,
            ':puntos'=>$newPoints,
            ':admin_id'=>(int)$admin_id
        ]);

        $u = find_user_by_id($user_id);
        if ($u) {
            $newTotal = max(0, (int)$u['puntos'] + ($newPoints - $oldPoints));
            $newLevel = level_from_points($newTotal);
            $up = db()->prepare("UPDATE users SET puntos=:puntos, nivel=:nivel WHERE id=:id");
            $up->execute([':puntos'=>$newTotal, ':nivel'=>$newLevel, ':id'=>(int)$user_id]);
        }
        db()->commit();
        unlock_achievements_for_user($user_id);
    } catch (Exception $e) {
        db()->rollBack();
        throw $e;
    }
}

function user_achievements($user_id) {
    $stmt = db()->prepare("SELECT a.*, ua.fecha_obtenida
        FROM user_achievements ua
        INNER JOIN achievements a ON a.id = ua.achievement_id
        WHERE ua.user_id = :user_id
        ORDER BY a.puntos_necesarios");
    $stmt->execute([':user_id'=>(int)$user_id]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
        $r['puntos_necesarios'] = (int)$r['puntos_necesarios'];
    }
    return $rows;
}

function dashboard_stats_for_user($user_id) {
    $active = (int)db()->query("SELECT COUNT(*) FROM campaigns WHERE estado='Activa'")->fetchColumn();

    $stmt = db()->prepare("SELECT COUNT(*) FROM registrations WHERE user_id=:id");
    $stmt->execute([':id'=>(int)$user_id]);
    $regs = (int)$stmt->fetchColumn();

    $stmt = db()->prepare("SELECT COUNT(*) FROM attendances WHERE user_id=:id AND asistio=TRUE");
    $stmt->execute([':id'=>(int)$user_id]);
    $assist = (int)$stmt->fetchColumn();

    $stmt = db()->query("SELECT id FROM users WHERE rol='estudiante' ORDER BY puntos DESC, nombre ASC");
    $rank = '-';
    $i = 1;
    foreach ($stmt->fetchAll() as $row) {
        if ((int)$row['id'] === (int)$user_id) { $rank = '#' . $i; break; }
        $i++;
    }
    return ['campanas_activas'=>$active, 'mis_inscripciones'=>$regs, 'mis_asistencias'=>$assist, 'ranking'=>$rank];
}

function attended_history($user_id, $limit = null) {
    $sql = "SELECT c.*, a.id AS attendance_id, a.user_id, a.campaign_id, a.asistio, a.cantidad_aportada, a.puntos_otorgados, a.validado_por, a.fecha_validacion
            FROM attendances a
            INNER JOIN campaigns c ON c.id = a.campaign_id
            WHERE a.user_id = :user_id AND a.asistio = TRUE
            ORDER BY a.fecha_validacion DESC";
    if ($limit) $sql .= " LIMIT " . (int)$limit;
    $stmt = db()->prepare($sql);
    $stmt->execute([':user_id'=>(int)$user_id]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $base = normalize_campaign($row);
        $row = array_merge($base, normalize_attendance($row));
    }
    return $rows;
}

function result_rows() {
    $rows = [];
    foreach (all_campaigns() as $c) {
        $registered = campaign_registered_count($c['id']);
        $assist = 0; $impact = 0; $points = 0;
        $stmt = db()->prepare("SELECT * FROM attendances WHERE campaign_id=:id AND asistio=TRUE");
        $stmt->execute([':id'=>(int)$c['id']]);
        foreach ($stmt->fetchAll() as $a) {
            $a = normalize_attendance($a);
            $assist++;
            $impact += (float)($a['cantidad_aportada'] ?? 0);
            $points += (int)($a['puntos_otorgados'] ?? 0);
        }
        $rows[] = array_merge($c, ['registrados'=>$registered, 'asistentes'=>$assist, 'impacto'=>$impact, 'puntos_otorgados'=>$points]);
    }
    usort($rows, fn($a,$b) => strcmp($b['fecha'], $a['fecha']));
    return $rows;
}
?>
