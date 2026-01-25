<?php

require_once 'Models/Model.php';

class Examen extends Model
{
    public function __construct(
        public string $tema,
        public bool $completado = false,
        public string $fecha = "2026-01-25"
    ) {}

    public function completado()
    {
        $this->completado = true;
    }
}
