<?php

class GeneradorConsultas
{
    public function __construct(
        protected $pdo
    ) {}

    public function obtenerRegistros($tabla, $clase)
    {
        $query = $this->pdo->prepare("SELECT * FROM {$tabla}");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_CLASS, $clase);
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
            die('Error al insertar en la base de datos: ' . $e->getMessage());
        }
    }
}
