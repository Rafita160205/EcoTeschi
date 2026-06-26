-- EcoTESCHI / GreenTrack TESCHI
-- Base de datos PostgreSQL lista para el proyecto.
-- Paso recomendado:
-- 1) CREATE DATABASE ecoteschi;
-- 2) Conéctate a ecoteschi.
-- 3) Ejecuta este archivo completo.

DROP TABLE IF EXISTS user_achievements CASCADE;
DROP TABLE IF EXISTS attendances CASCADE;
DROP TABLE IF EXISTS registrations CASCADE;
DROP TABLE IF EXISTS achievements CASCADE;
DROP TABLE IF EXISTS campaigns CASCADE;
DROP TABLE IF EXISTS users CASCADE;

CREATE TABLE users (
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

CREATE TABLE campaigns (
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

CREATE TABLE registrations (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    campaign_id INTEGER NOT NULL REFERENCES campaigns(id) ON DELETE CASCADE,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT registrations_unique UNIQUE(user_id, campaign_id)
);

CREATE TABLE attendances (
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

CREATE TABLE achievements (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    puntos_necesarios INTEGER NOT NULL,
    icono VARCHAR(20) NOT NULL DEFAULT '🌱'
);

CREATE TABLE user_achievements (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    achievement_id INTEGER NOT NULL REFERENCES achievements(id) ON DELETE CASCADE,
    fecha_obtenida TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT user_achievements_unique UNIQUE(user_id, achievement_id)
);

CREATE INDEX idx_registrations_user ON registrations(user_id);
CREATE INDEX idx_registrations_campaign ON registrations(campaign_id);
CREATE INDEX idx_attendances_user ON attendances(user_id);
CREATE INDEX idx_attendances_campaign ON attendances(campaign_id);

INSERT INTO users (id,nombre,matricula,carrera,semestre,correo,password,puntos,nivel,rol,avatar_animal) VALUES
(1,'Administrador TESCHI','ADMIN001','Coordinación ambiental',0,'admin@teschi.edu.mx','$2y$12$YvH8dS2nbgDmjBniA3qXC.SVmO5Hfa/dHjr8E66RnkXuZCkw3w0CK',0,'Administrador','admin','🦉'),
(2,'Alumno Demo','20260001','Ingeniería en Sistemas Computacionales',6,'alumno@teschi.edu.mx','$2y$12$.Cs5EsFtOs54sJv5jeOqVuPGHpg2EeCaGLvUTOUsAfB/KZU85aNTe',170,'Brote','estudiante','🐝'),
(3,'María Verde','20260002','Ingeniería Industrial',4,'maria@teschi.edu.mx','$2y$12$2ZnE/SJ4xPDPkigJN1jMyOFmSgpe6V3yU8tqrINbYxtTHx60OJfxG',410,'Árbol Joven','estudiante','🐢');

INSERT INTO campaigns (id,titulo,descripcion,categoria,lugar,fecha,hora,cupo,puntos_recompensa,meta,unidad,estado,creado_por) VALUES
(1,'Recolección de botellas PET','Campaña universitaria para recolectar botellas de plástico y reducir residuos dentro del campus.','Reciclaje PET','Explanada principal','2026-07-01','10:00',60,50,500,'botellas','Activa',1),
(2,'Tapitas solidarias TESCHI','Recolección de tapitas para fomentar cultura ambiental y apoyo social desde la comunidad estudiantil.','Tapitas solidarias','Entrada principal','2026-07-03','09:30',80,40,800,'tapitas','Activa',1),
(3,'Jornada de limpieza del campus','Limpieza colaborativa de áreas verdes, pasillos y zonas comunes de la universidad.','Limpieza','Cancha y áreas verdes','2026-07-05','08:30',45,70,5,'zonas atendidas','Activa',1),
(4,'Reforestación TESCHI','Actividad de plantación y cuidado de árboles en zonas verdes del campus.','Reforestación','Área verde norte','2026-07-08','11:00',35,100,30,'árboles','Activa',1),
(5,'Reciclaje electrónico','Recepción de pilas, cables, cargadores y residuos electrónicos para manejo responsable.','Reciclaje electrónico','Edificio de Sistemas','2026-07-12','12:00',40,80,100,'piezas','Activa',1),
(6,'Cuidado del agua en el campus','Campaña de sensibilización y detección de fugas para cuidar el recurso hídrico.','Cuidado del agua','Pasillos principales','2026-07-15','10:30',50,45,20,'reportes','Activa',1);

INSERT INTO registrations (id,user_id,campaign_id) VALUES
(1,2,1),(2,2,3),(3,3,1),(4,3,4);

INSERT INTO attendances (id,user_id,campaign_id,asistio,cantidad_aportada,puntos_otorgados,validado_por) VALUES
(1,2,1,TRUE,25,50,1),
(2,2,3,TRUE,1,70,1),
(3,3,1,TRUE,45,50,1),
(4,3,4,TRUE,3,100,1);

INSERT INTO achievements (id,nombre,descripcion,puntos_necesarios,icono) VALUES
(1,'Primer paso verde','Participar en tu primera campaña ambiental.',50,'🌱'),
(2,'Brote activo','Acumular al menos 120 EcoPuntos.',120,'🌿'),
(3,'Árbol joven','Acumular al menos 350 EcoPuntos.',350,'🌳'),
(4,'Guardián verde','Acumular al menos 650 EcoPuntos.',650,'🛡️'),
(5,'Embajador ambiental','Acumular al menos 1000 EcoPuntos.',1000,'🏆');

INSERT INTO user_achievements (id,user_id,achievement_id) VALUES
(1,2,1),(2,2,2),(3,3,1),(4,3,2),(5,3,3);

SELECT setval(pg_get_serial_sequence('users','id'), COALESCE((SELECT MAX(id) FROM users),1), true);
SELECT setval(pg_get_serial_sequence('campaigns','id'), COALESCE((SELECT MAX(id) FROM campaigns),1), true);
SELECT setval(pg_get_serial_sequence('registrations','id'), COALESCE((SELECT MAX(id) FROM registrations),1), true);
SELECT setval(pg_get_serial_sequence('attendances','id'), COALESCE((SELECT MAX(id) FROM attendances),1), true);
SELECT setval(pg_get_serial_sequence('achievements','id'), COALESCE((SELECT MAX(id) FROM achievements),1), true);
SELECT setval(pg_get_serial_sequence('user_achievements','id'), COALESCE((SELECT MAX(id) FROM user_achievements),1), true);
