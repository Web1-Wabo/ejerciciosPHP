-- TODO 01. Crear las tablas categorias, ubicaciones y equipos según el enunciado.
CREATE TABLE categorias(
    codigo TEXT PRIMARY KEY,
    nombre TEXT
);

CREATE TABLE ubicaciones(
    id INTEGER primary key,
    nombre TEXT
);

CREATE TABLE equipos(
    id INTEGER primary key,
    nombre TEXT,
    categoria_codigo TEXT,
    ubicacion_id INTEGER,
    observaciones TEXT,
    FOREIGN KEY (categoria_codigo) REFERENCES categorias(codigo),
    FOREIGN KEY (ubicacion_id) REFERENCES ubicaciones(id)
);

-- TODO 02. Insertar las categorías, las ubicaciones y los equipos indicados en el enunciado.
INSERT INTO categorias (codigo, nombre) VALUES 
('audio', 'Audio'), 
('proyeccion', 'Proyeccion'), 
('informatica', 'Informatica');

INSERT INTO ubicaciones (id, nombre) VALUES
(1, 'Armario A1'),
(2, 'Aula 2.4');

INSERT INTO equipos (id, nombre, categoria_codigo, ubicacion_id, observaciones) VALUES
(7, 'Altavoz portatil', 'audio', 1, 'Revisar el cable de carga'),
(12, 'Microfono de mano', 'audio', 1, 'Cambiar las pilas'),
(21, 'Proyector aula', 'proyeccion', 2, 'Limpiar filtro');