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
}
