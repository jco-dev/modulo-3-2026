<?php

require_once 'Models/Model.php';

class Tarea extends Model
{
    public int $id;
    public string $titulo;
    public string $color = '#000000';
    public bool $completado = false;

    public function completado()
    {
        $this->completado = true;
    }

    public function cambiarColor(string $nuevoColor)
    {
        $this->color = $nuevoColor;
    }
}
