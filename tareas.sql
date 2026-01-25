CREATE TABLE tareas (
    id INT NOT NULL AUTO_INCREMENT,
    titulo TEXT NOT NULL,
    color VARCHAR(7) NOT NULL DEFAULT '#000000',
    completado BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY(id)
);

DESC tareas;

INSERT INTO tareas (titulo, color, completado)
VALUES ("Aprender PHP", '#000000', true),
("Hacer ejercicio", '#000000', false),
("Leer un libro", '#000000', false);

-- SELECCIONAR --
SELECT * FROM tareas;

-- ACTUALIZAR --
UPDATE tareas SET titulo ="Aprender PHP 8.4" WHERE id = 1;

-- ELIMINAR --
DELETE FROM tareas WHERE id= 3;

INSERT INTO tareas (titulo, color, completado)
VALUES ("Leer un libro", '#000000', false);