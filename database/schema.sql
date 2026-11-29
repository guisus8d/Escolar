-- =====================================================================
--  Escuela Primaria "Profesor Germán López Trujillo"
--  Esquema MySQL / MariaDB  (motor InnoDB, utf8mb4)
--  Uso:  mysql -u root -p < database/schema.sql
--  Es idempotente: se puede ejecutar más de una vez sin duplicar datos.
--  NO crea usuarios administradores: usa  php bin/crear-admin.php
-- =====================================================================

CREATE DATABASE IF NOT EXISTS escuela_primaria
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escuela_primaria;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Roles y usuarios (acceso al panel)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
  id          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre      VARCHAR(40)  NOT NULL,
  descripcion VARCHAR(255) NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  rol_id            TINYINT UNSIGNED NOT NULL,
  nombre            VARCHAR(120) NOT NULL,
  email             VARCHAR(150) NOT NULL,
  password_hash     VARCHAR(255) NOT NULL,
  activo            TINYINT(1) NOT NULL DEFAULT 1,
  ultimo_acceso     DATETIME NULL,
  intentos_fallidos TINYINT UNSIGNED NOT NULL DEFAULT 0,
  bloqueado_hasta   DATETIME NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email),
  KEY idx_usuarios_rol (rol_id),
  CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Cargos y personal
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cargos (
  id         SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre     VARCHAR(80) NOT NULL,
  categoria  ENUM('directivo','docente','administrativo','intendencia') NOT NULL,
  orden      SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cargos_nombre (nombre),
  KEY idx_cargos_categoria (categoria, orden)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS personal (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  cargo_id    SMALLINT UNSIGNED NOT NULL,
  nombre      VARCHAR(150) NOT NULL,
  grado_grupo VARCHAR(60)  NULL,
  correo      VARCHAR(150) NULL,
  telefono    VARCHAR(30)  NULL,
  orden       SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  activo      TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_personal_cargo (cargo_id),
  KEY idx_personal_activo_orden (activo, orden),
  CONSTRAINT fk_personal_cargo FOREIGN KEY (cargo_id) REFERENCES cargos (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Avisos y eventos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias_avisos (
  id         SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre     VARCHAR(80) NOT NULL,
  slug       VARCHAR(80) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS avisos (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id      SMALLINT UNSIGNED NOT NULL,
  autor_id          INT UNSIGNED NULL,
  titulo            VARCHAR(180) NOT NULL,
  slug              VARCHAR(200) NOT NULL,
  resumen           VARCHAR(300) NULL,
  contenido         TEXT NOT NULL,
  publicado         TINYINT(1) NOT NULL DEFAULT 0,
  fecha_publicacion DATE NOT NULL,
  fecha_expiracion  DATE NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_avisos_slug (slug),
  KEY idx_avisos_publico (publicado, fecha_publicacion),
  KEY idx_avisos_categoria (categoria_id),
  KEY idx_avisos_autor (autor_id),
  CONSTRAINT fk_avisos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_avisos (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_avisos_autor FOREIGN KEY (autor_id) REFERENCES usuarios (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS eventos (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  creado_por   INT UNSIGNED NULL,
  titulo       VARCHAR(180) NOT NULL,
  descripcion  TEXT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin    DATE NULL,
  hora_inicio  TIME NULL,
  lugar        VARCHAR(150) NULL,
  imagen       VARCHAR(120) NULL,
  publicado    TINYINT(1) NOT NULL DEFAULT 1,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_eventos_fecha (publicado, fecha_inicio),
  KEY idx_eventos_creador (creado_por),
  CONSTRAINT fk_eventos_creador FOREIGN KEY (creado_por) REFERENCES usuarios (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Galería y configuración
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS galeria (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  subido_por  INT UNSIGNED NULL,
  titulo      VARCHAR(150) NULL,
  descripcion VARCHAR(255) NULL,
  archivo     VARCHAR(120) NOT NULL,
  seccion     VARCHAR(40)  NOT NULL DEFAULT 'instalaciones',
  orden       INT UNSIGNED NOT NULL DEFAULT 0,
  activo      TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_galeria_listado (seccion, activo, orden),
  KEY idx_galeria_autor (subido_por),
  CONSTRAINT fk_galeria_autor FOREIGN KEY (subido_por) REFERENCES usuarios (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS configuracion (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  clave      VARCHAR(60) NOT NULL,
  valor      TEXT NULL,
  grupo      VARCHAR(40) NOT NULL DEFAULT 'general',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_configuracion_clave (clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
--  DATOS INICIALES (solo información proporcionada por la institución)
-- =====================================================================

INSERT IGNORE INTO roles (id, nombre, descripcion) VALUES
  (1, 'administrador', 'Acceso total: personal, avisos, eventos, galería, configuración y usuarios'),
  (2, 'editor',        'Gestiona personal, avisos, eventos y galería');

INSERT IGNORE INTO cargos (id, nombre, categoria, orden) VALUES
  (1, 'Director',       'directivo',      1),
  (2, 'Docente',        'docente',        2),
  (3, 'Administrativo', 'administrativo', 3),
  (4, 'Intendente',     'intendencia',    4);

INSERT IGNORE INTO categorias_avisos (id, nombre, slug) VALUES
  (1, 'Comunicados',      'comunicados'),
  (2, 'Noticias',         'noticias'),
  (3, 'Avisos generales', 'avisos-generales');

-- Personal (1 director, 6 docentes, 1 administrativo, 2 intendentes)
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Julio César Pérez', 1, 1 FROM cargos c
  WHERE c.nombre = 'Director' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Julio César Pérez');

INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'María del Carmen Marín Sánchez', 1, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'María del Carmen Marín Sánchez');
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Karina Sánchez', 2, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Karina Sánchez');
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'José Inés López', 3, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'José Inés López');
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Clara López', 4, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Clara López');
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'José Juan Marín', 5, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'José Juan Marín');
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Ana Laura López', 6, 1 FROM cargos c
  WHERE c.nombre = 'Docente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Ana Laura López');

INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Jorge López', 1, 1 FROM cargos c
  WHERE c.nombre = 'Administrativo' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Jorge López');

INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Sergio Posada', 1, 1 FROM cargos c
  WHERE c.nombre = 'Intendente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Sergio Posada');
-- Segundo registro de intendencia: inactivo hasta completar sus datos desde el panel.
INSERT INTO personal (cargo_id, nombre, orden, activo)
  SELECT c.id, 'Por completar (Intendencia 2)', 2, 0 FROM cargos c
  WHERE c.nombre = 'Intendente' AND NOT EXISTS (SELECT 1 FROM personal p WHERE p.nombre = 'Por completar (Intendencia 2)');

-- Configuración inicial. Las claves vacías se completan desde el panel.
-- mapa_lat / mapa_lng: referencia aproximada del municipio de Unión Hidalgo;
-- ajustar a la ubicación exacta de la escuela en Configuración.
INSERT IGNORE INTO configuracion (clave, valor, grupo) VALUES
  ('nombre_escuela',  'Escuela Primaria "Profesor Germán López Trujillo"', 'institucional'),
  ('lema',            '', 'institucional'),
  ('clave_cct',       '', 'institucional'),
  ('turno',           '', 'institucional'),
  ('texto_inicio',    '', 'institucional'),
  ('direccion',       'Av. 16 de septiembre', 'contacto'),
  ('colonia',         'Barrio Palmeros', 'contacto'),
  ('localidad',       'Unión Hidalgo', 'contacto'),
  ('estado',          'Oaxaca', 'contacto'),
  ('pais',            'México', 'contacto'),
  ('cp',              '70150', 'contacto'),
  ('telefono',        '', 'contacto'),
  ('correo',          '', 'contacto'),
  ('horario',         '', 'contacto'),
  ('facebook',        '', 'contacto'),
  ('mapa_lat',        '16.4667', 'mapa'),
  ('mapa_lng',        '-94.8500', 'mapa'),
  ('mapa_zoom',       '15', 'mapa'),
  ('mapa_referencia', '', 'mapa'),
  ('historia',        '', 'nosotros'),
  ('mision',          '', 'nosotros'),
  ('vision',          '', 'nosotros'),
  ('valores',         '', 'nosotros');
