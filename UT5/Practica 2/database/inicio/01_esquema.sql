CREATE TABLE planetas(
    id INT PRIMARY KEY CHECK(id>0),
    nombre VARCHAR(80)
);

CREATE TABLE bases(
    id INT PRIMARY KEY,
    nombre VARCHAR(80),
    planeta_id INT NOT NULL,
    FOREIGN KEY (planeta_id) REFERENCES planetas(id)
); 

CREATE TABLE facciones(
    id INT PRIMARY KEY  CHECK(id>0),
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE naves(
    id INT PRIMARY KEY CHECK(id>0),
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE personajes(
    id INT PRIMARY KEY CHECK(id>0),
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE expediciones(
    id INT PRIMARY KEY CHECK(id>0),
    nombre VARCHAR(80) NOT NULL,
    fecha_salida DATE NOT NULL,
    base_id INT NOT NULL,
    faccion_id INT NOT NULL,
    nave_id INT NOT NULL,
    cometido VARCHAR(80) NOT NULL,
    FOREIGN KEY (base_id) REFERENCES bases(id),
    FOREIGN KEY (faccion_id) REFERENCES facciones(id),
    FOREIGN KEY (nave_id) REFERENCES naves(id)
);

CREATE TABLE participaciones(
    expedicion_id INT NOT NULL,
    personaje_id INT NOT NULL,
    cometido VARCHAR(80) NOT NULL,
    PRIMARY KEY (expedicion_id, personaje_id),
    FOREIGN KEY (expedicion_id) REFERENCES expediciones(id),
    FOREIGN KEY (personaje_id) REFERENCES personajes(id)
);