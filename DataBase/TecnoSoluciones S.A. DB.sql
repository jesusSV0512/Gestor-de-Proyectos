create database tecnosoluciones;
use tecnosoluciones;

create table usuarios (
	id_usuario int auto_increment primary key,
    correo varchar(50) not null unique,
    password varchar(255) not null,
    nombre varchar(100) not null,
    apellidos varchar (150) not null,
    rol varchar(30) not null,
    fecha_creacion timestamp default current_timestamp,
    constraint check (rol in('Administrador', 'Gestor de Proyectos', 'Trabajador'))
);

create table clientes(
	id_cliente int auto_increment primary key,
    razon_social varchar(100) not null,
    dni varchar (11) not null unique,
    telefono varchar (11),
    correo varchar(50) not null unique,
    direccion varchar(200),
    fecha_creacion timestamp default current_timestamp,
    fecha_modificacion timestamp default current_timestamp on update current_timestamp
);

create table proyectos (
	id_proyecto int auto_increment primary key,
    nombre_proyecto varchar(100) not null,
    descripcion varchar(255),
    fecha_inicio date not null,
    fecha_fin_estimada date,
    estado varchar (20) not null default 'Planificado',
    id_cliente int not null,
    id_personal_asignado int not null,
    fecha_creacion timestamp default current_timestamp on update current_timestamp,

	constraint fk_proyecto_cliente foreign key (id_cliente) 
	references clientes(id_cliente)
	on delete restrict
	on update cascade,
        
    constraint fk_proyecto_personal foreign key (id_personal_asignado) 
    references usuarios(id_usuario) 
	on delete restrict
	on update cascade
);


INSERT INTO usuarios (correo, password, nombre, apellidos, rol) VALUES 
('admin@tecnosoluciones.com', '$2y$10$4yBABs/plUOYoIZGZUdkmeXnDuvLy2E4yIYm9GUVUHSOajPfAUxJq', 'Jesus', 'Salcedo', 'Administrador'),      
('gestor1@tecnosoluciones.com', '$2y$10$4yBABs/plUOYoIZGZUdkmeXnDuvLy2E4yIYm9GUVUHSOajPfAUxJq', 'Juan', 'Perez', 'Gestor de Proyectos'),
('gestor2@tecnosoluciones.com', '$2y$10$4yBABs/plUOYoIZGZUdkmeXnDuvLy2E4yIYm9GUVUHSOajPfAUxJq', 'Ana', 'Lopez', 'Gestor de Proyectos'), 
('trabajador1@tecnosoluciones.com', '$2y$10$4yBABs/plUOYoIZGZUdkmeXnDuvLy2E4yIYm9GUVUHSOajPfAUxJq', 'Luis', 'Gomez', 'Trabajador'),      
('trabajador2@tecnosoluciones.com', '$2y$10$4yBABs/plUOYoIZGZUdkmeXnDuvLy2E4yIYm9GUVUHSOajPfAUxJq', 'Maria', 'Diaz', 'Trabajador');      

INSERT INTO clientes (razon_social, dni, telefono, correo, direccion) VALUES 
('Construcciones S.A.', '20111111111', '900000001', 'info@const.com', 'Calle A 101'),
('Tecnología Global', '20222222222', '900000002', 'ventas@tecno.com', 'Av B 202'),
('Logística Rápida', '20333333333', '900000003', 'contacto@logis.com', 'Jr C 303'),
('Consultores SAC', '20444444444', '900000004', 'admin@consul.com', 'Paseo D 404'),
('Innovación Digital', '20555555555', '900000005', 'hola@innova.com', 'Plaza E 505');


INSERT INTO proyectos (nombre_proyecto, descripcion, fecha_inicio, fecha_fin_estimada, estado, id_cliente, id_personal_asignado) VALUES 
('Web Corporativa', 'Diseño de sitio', '2026-06-01', '2026-07-01', 'PLANIFICACION', 1, 2),
('App Móvil', 'Desarrollo iOS/Android', '2026-06-05', '2026-09-01', 'EN_PROGRESO', 2, 3),
('Base de Datos', 'Migración SQL', '2026-06-10', '2026-08-15', 'EN_PAUSA', 3, 2),
('Redes LAN', 'Instalación de fibra', '2026-06-12', '2026-07-20', 'COMPLETADO', 4, 3),
('Soporte TI', 'Mantenimiento mensual', '2026-06-15', '2026-12-30', 'EN_PAUSA', 5, 2);

select * from usuarios;
select * from clientes;
select * from proyectos;