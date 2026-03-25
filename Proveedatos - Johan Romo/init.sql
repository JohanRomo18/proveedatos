CREATE DATABASE IF NOT EXISTS proveedatos_empleados;
USE proveedatos_empleados;

CREATE TABLE IF NOT EXISTS Provincia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_provincia VARCHAR(100) NOT NULL,
    capital_provincia VARCHAR(100),
    descripcion_provincia TEXT,
    poblacion_provincia INT,
    superficie_provincia DECIMAL(10,2),
    latitud_provincia DECIMAL(10,6),
    longitud_provincia DECIMAL(10,6),
    id_region INT
);

CREATE TABLE IF NOT EXISTS empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) NOT NULL,
    provincia_id INT, -- Provincia de residencia (Personales)
    fecha_nacimiento DATE,
    email VARCHAR(150),
    observaciones TEXT,
    fotografia VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (provincia_id) REFERENCES Provincia(id)
);

CREATE TABLE IF NOT EXISTS datos_laborales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empleado_id INT NOT NULL,
    fecha_ingreso DATE,
    cargo VARCHAR(100),
    departamento VARCHAR(100),
    provincia_id INT, -- Provincia de trabajo (Laborales)
    sueldo DECIMAL(10,2),
    jornada_parcial BOOLEAN,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empleado_id) REFERENCES empleados(id) ON DELETE CASCADE,
    FOREIGN KEY (provincia_id) REFERENCES Provincia(id)
);


INSERT INTO empleados (id, nombres, apellidos, cedula, provincia_id, fecha_nacimiento, email, observaciones) VALUES 
(1, 'Juan Carlos', 'Pérez García', '1712345678', 19, '1985-03-15', 'juan.perez@email.com', 'Empleado con experiencia en ventas'),
(2, 'María Fernanda', 'López Mendoza', '1802345679', 10, '1990-07-22', 'maria.lopez@email.com', 'Especialista en marketing digital'),
(3, 'Luis Eduardo', 'Rodríguez Torres', '1703456789', 19, '1988-11-08', 'luis.rodriguez@email.com', 'Ingeniero de sistemas con 5 años de experiencia'),
(4, 'Ana Gabriela', 'Martínez Silva', '1804567890', 1, '1992-04-30', 'ana.martinez@email.com', 'Diseñadora gráfica especializada en UX/UI'),
(5, 'Carlos Andrés', 'Hernández Castillo', '1715678901', 23, '1987-09-12', 'carlos.hernandez@email.com', 'Contador con certificación internacional'),
(6, 'Sofía Alejandra', 'Gómez Vargas', '1706789012', 10, '1993-12-05', 'sofia.gomez@email.com', 'Abogada especialista en derecho laboral'),
(7, 'Roberto Carlos', 'Díaz Muñoz', '1807890123', 14, '1986-06-18', 'roberto.diaz@email.com', 'Médico general con experiencia en urgencias'),
(8, 'Patricia Elizabeth', 'Moreno Jiménez', '1718901234', 19, '1991-02-28', 'patricia.moreno@email.com', 'Psicóloga organizacional'),
(9, 'Fernando Antonio', 'Sánchez Ríos', '1709012345', 12, '1989-08-14', 'fernando.sanchez@email.com', 'Arquitecto especializado en diseño sostenible'),
(10, 'Carmen Lucía', 'Flores Salazar', '1810123456', 10, '1994-10-07', 'carmen.flores@email.com', 'Administradora de empresas con MBA');

INSERT INTO datos_laborales (empleado_id, fecha_ingreso, cargo, departamento, provincia_id, sueldo, jornada_parcial, observaciones) VALUES 
(1, '2020-01-15', 'Gerente de Ventas', 'Comercial', 19, 1500.00, false, 'Lidera equipo de 5 vendedores'),
(2, '2021-03-10', 'Especialista en Marketing', 'Marketing', 10, 1200.00, false, 'Maneja redes sociales y campañas digitales'),
(3, '2019-06-20', 'Ingeniero de Software', 'Tecnología', 19, 1800.00, false, 'Desarrollador full-stack senior'),
(4, '2022-01-05', 'Diseñadora UX/UI', 'Diseño', 1, 1100.00, true, 'Trabaja 20 horas semanales'),
(5, '2020-08-12', 'Contador Principal', 'Finanzas', 23, 1400.00, false, 'Responsable de contabilidad general'),
(6, '2021-11-08', 'Asesora Legal', 'Legal', 10, 1300.00, false, 'Experta en derecho corporativo'),
(7, '2019-04-25', 'Médico General', 'Salud', 14, 2000.00, false, 'Atención en clínica principal'),
(8, '2022-02-14', 'Psicóloga Organizacional', 'RRHH', 19, 1000.00, true, 'Capacitación y desarrollo de personal'),
(9, '2020-10-30', 'Arquitecto Senior', 'Proyectos', 12, 1600.00, false, 'Lidera proyectos de construcción'),
(10, '2021-07-19', 'Administradora', 'Administración', 10, 900.00, true, 'Soporte administrativo general');
