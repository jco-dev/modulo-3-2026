<?php

namespace Core\Database;

use PDO;

class Conexion
{
    public static function conectar(array $config)
    {
        try {
            return  new PDO(
                "{$config['type']}:host={$config['host']};dbname={$config['dbname']}",
                $config['user'],
                $config['password']
            );
        } catch (\PDOException $error) {
            // die("Error de conexión: {$error->getMessage()}");
            die("Error de conexión a la base de datos");
        }
    }
}
