-- =========================================
-- CREAR BASE DE DATOS
-- =========================================

CREATE DATABASE unicorptec_guardias;

USE unicorptec_guardias;

-- =========================================
-- TABLA ROLES
-- =========================================

CREATE TABLE roles (

    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL

);

-- =========================================
-- TABLA USUARIOS
-- =========================================

CREATE TABLE usuarios (

    id_usuario INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,

    estado ENUM('Activo','Inactivo')
    DEFAULT 'Activo',

    id_rol INT,

    FOREIGN KEY (id_rol)
    REFERENCES roles(id_rol)

);

-- =========================================
-- TABLA PUESTOS
-- =========================================

CREATE TABLE puestos (

    id_puesto INT AUTO_INCREMENT PRIMARY KEY,

    nombre_puesto VARCHAR(100) NOT NULL,

    latitud DECIMAL(10,8),

    longitud DECIMAL(11,8),

    descripcion TEXT

);

-- =========================================
-- TABLA TURNOS
-- =========================================

CREATE TABLE turnos (

    id_turno INT AUTO_INCREMENT PRIMARY KEY,

    nombre_turno VARCHAR(50) NOT NULL,

    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,

    descripcion VARCHAR(255)

);

-- =========================================
-- TABLA GUARDIAS
-- =========================================

CREATE TABLE guardias (

    id_guardia INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,

    ci VARCHAR(20) NOT NULL UNIQUE,

    telefono VARCHAR(20),

    estado ENUM(
        'Disponible',
        'Asignado',
        'Inactivo'
    ) DEFAULT 'Disponible',

    id_usuario INT,
    id_turno INT,
    id_puesto INT,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario),

    FOREIGN KEY (id_turno)
    REFERENCES turnos(id_turno),

    FOREIGN KEY (id_puesto)
    REFERENCES puestos(id_puesto)

);

-- =========================================
-- TABLA ASISTENCIAS
-- =========================================

CREATE TABLE asistencias (

    id_asistencia INT AUTO_INCREMENT PRIMARY KEY,

    id_guardia INT NOT NULL,

    fecha DATE NOT NULL,

    hora_entrada TIME,
    hora_salida TIME,

    tipo_registro ENUM('QR','GPS'),

    ubicacion_gps VARCHAR(255),

    estado ENUM(
        'Presente',
        'Ausente',
        'Retraso'
    ) DEFAULT 'Presente',

    FOREIGN KEY (id_guardia)
    REFERENCES guardias(id_guardia)

);

-- =========================================
-- TABLA INCIDENCIAS
-- =========================================

CREATE TABLE incidencias (

    id_incidencia INT AUTO_INCREMENT PRIMARY KEY,

    id_guardia INT NOT NULL,

    fecha DATETIME NOT NULL,

    tipo_incidencia VARCHAR(100),

    descripcion TEXT,

    estado ENUM(
        'Pendiente',
        'Resuelto'
    ) DEFAULT 'Pendiente',

    FOREIGN KEY (id_guardia)
    REFERENCES guardias(id_guardia)

);

-- =========================================
-- TABLA REPORTES
-- =========================================

CREATE TABLE reportes (

    id_reporte INT AUTO_INCREMENT PRIMARY KEY,

    tipo_reporte VARCHAR(100),

    fecha_generacion DATETIME,

    generado_por INT,

    FOREIGN KEY (generado_por)
    REFERENCES usuarios(id_usuario)

);
INSERT INTO roles (nombre_rol)
VALUES
('Administrador'),
('Supervisor'),
('Guardia');

-- USUARIO ADMIN

INSERT INTO usuarios
(
    nombre,
    correo,
    contrasena,
    estado,
    id_rol
)
VALUES
(
    'Administrador',
    'admin@unicorptec.bo',
    MD5('123456'),
    'Activo',
    1
);
