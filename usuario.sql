CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

SELECT * FROM usuarios;

INSERT INTO usuarios (nombre, correo, password) VALUES ('Juan Carlos', 'juan@gmail.com', '$2y$12$eIFoWG2AEv5mvdP.T/mX7eokNYrkXy3Iu.B.Ooyg6LshrM/bM/SHK');