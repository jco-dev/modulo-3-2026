<?php

namespace Core\Database;

use PDO;
use PDOException;

class GeneradorConsultas
{
    public function __construct(
        protected $pdo
    ) {}

    public function obtenerRegistros($tabla)
    {
        $query = $this->pdo->prepare("SELECT * FROM {$tabla} ");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertar($tabla, $parametros)
    {
        $columnas = implode(", ", array_keys($parametros));
        $marcadores = ":" . implode(", :", array_keys($parametros));

        // INSERT INTO tareas (titulo, color, completado) VALUES(:titulo, :color, :completado);
        $sql = "INSERT INTO {$tabla} ($columnas) VALUES ($marcadores)";

        try {
            $query = $this->pdo->prepare($sql);
            $query->execute($parametros);
        } catch (PDOException $e) {
             die("Error al insertar en la {$tabla}: " . $e->getMessage());
        }
    }

    public function actualizar($tabla, $id, $parametros)
    {

        // SQL: UPDATE tabla SET columna1 = :columna1, columna2 = :columna2 WHERE id = :id;

        // $columnas = array_map(fn($columna) => "{$columna} = :{$columna}", $columnas);
        $columnas = implode(', ', array_map(function ($columna) {
            return "{$columna} = :{$columna}";
        }, array_keys($parametros)));

        $sql = "UPDATE {$tabla} SET {$columnas} WHERE id=:id";

        try {
            $query = $this->pdo->prepare($sql);
            // $parametros['id'] = $id;
            // array_merge($parametros, ['id' => $id]);
            $query->execute([...$parametros, 'id' => $id]);
        } catch (PDOException $e) {
            die("Error al actualizar en la {$tabla}: " . $e->getMessage());
        }
    }

    public function eliminar($tabla, $id)
    {
        $sql = "DELETE FROM {$tabla} WHERE id=:id";
         try {
            $query = $this->pdo->prepare($sql);
            // $parametros['id'] = $id;
            // array_merge($parametros, ['id' => $id]);
            $query->execute(['id' => $id]);
        } catch (PDOException $e) {
             die("Error al eliminar en la {$tabla}: " . $e->getMessage());
        }
    }

    public function buscar($tabla, $id)
    {
        $sql = "SELECT * FROM {$tabla} WHERE id=:id LIMIT 0, 1";
        $query = $this->pdo->prepare($sql);
        $query->execute(['id' => $id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPor($tabla, $parametros)
    {
        // SQL: SELECT * FROM tabla WHERE columna1 = :columna1 AND columna2 = :columna2;
        $columnas = implode(' AND ', array_map(function ($columna) {
            return "{$columna} = :{$columna}";
        }, array_keys($parametros)));

        $sql = "SELECT * FROM {$tabla} WHERE {$columnas}";
        try {
            $query = $this->pdo->prepare($sql);
            $query->execute($parametros);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             die("Error al buscar en la {$tabla}: " . $e->getMessage());
        }

    }
}
