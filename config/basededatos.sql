
CREATE DATABASE restaurante;
use restaurante;

create Table usuario(
    id_usuario int (5) AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR (30),
    apellido VARCHAR (30),
    Correo varchar (20),
    Contrasena varchar (255),
    rol VARCHAR(10),
    imagen BLOB NOT NULL

);

create Table plato(
    id_menu int (5) AUTO_INCREMENT PRIMARY KEY,
    nombre_plato VARCHAR (30),
    descripcion VARCHAR (100),
    precio DECIMAL (6,2),
    disponible boolean,
    imagen blob
);

create Table mesas(
    id_mesa int (5) AUTO_INCREMENT PRIMARY KEY,
    Numero_mesa int (5),
    ubicacion VARCHAR (50),
    capacidad int (5),
    estado BOOLEAN
);

CREATE Table Pedidos(
    id_pedido int (5) AUTO_INCREMENT PRIMARY KEY,
    id_menu int (5),
    id_usuario int (5),
    fecha DATE,
    hora TIME
);

CREATE TABLE IF NOT EXISTS Detalle_Pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_menu INT,
    cantidad INT,
    FOREIGN KEY (id_pedido) REFERENCES Pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES plato(id_menu)
);

INSERT INTO mesas (numero_mesa, ubicacion, capacidad, estado)
VALUES
(6, 'Interior', 4, 1),
(7, 'Terraza', 2, 1),
(8, 'Terraza', 6, 0),
(9, 'VIP', 2, 1),
(10, 'Interior', 8, 1),
(11, 'Patio', 4, 0),
(12, 'Patio', 6, 1),
(13, 'Terraza', 4, 1),
(14, 'VIP', 6, 0),
(15, 'Interior', 2, 1);



create Table Reservas(
    id_reserva int(5) AUTO_INCREMENT PRIMARY KEY,
    fecha DATE,
    hora TIME

);

ALTER TABLE Pedidos ADD COLUMN IF NOT EXISTS estado VARCHAR(20) DEFAULT 'pendiente';
ALTER TABLE Reservas ADD id_mesa int(5);
ALTER TABLE Reservas ADD id_usuario int(5);
ALTER TABLE Reservas ADD estado VARCHAR(30);
alter Table mesas add estado VARCHAR(30);


ALTER TABLE Reservas ADD CONSTRAINT Fk_mesas FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa);
ALTER TABLE Reservas ADD CONSTRAINT Fk_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario);

/* correcion de error patos y pedidos llave foranea */


ALTER TABLE Detalle_Pedido 
DROP FOREIGN KEY detalle_pedido_ibfk_2;


ALTER TABLE Detalle_Pedido 
ADD CONSTRAINT detalle_pedido_ibfk_2 
FOREIGN KEY (id_menu) 
REFERENCES plato(id_menu) 
ON DELETE CASCADE;

--error valor null en pedido

DESCRIBE plato;

-- Si permite NULL, cambia la estructura
ALTER TABLE plato MODIFY precio DECIMAL(6,2) NOT NULL DEFAULT 0.00;

-- Actualizar registros existentes con NULL
UPDATE plato SET precio = 0.00 WHERE precio IS NULL;





