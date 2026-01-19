<?php
require 'funciones.php';

class Tarea
{
    public function __construct(
        public string $titulo,
        public bool $completado = false
    ){}

    public function completado()
    {
        $this->completado = true;
    }
}

//$tarea = new Tarea(completado:true, titulo:"Aprender PHP");
//$tarea->completado();
//dd($tarea);

// $tareas = [
//     [
//         'titulo'     => 'Aprender php',
//         'completado' => true
//     ],
//     [
//         'titulo'     => 'Hacer ejercicio',
//         'completado' => false
//     ],
//     [
//         'titulo'     => 'Leer un libro',
//         'completado' => false
//     ]
// ];

$tareas = [
    new Tarea("Aprender PHP", true),
    new Tarea("Hacer ejercicio"),
    new Tarea("Leer un libro")
];

$tareasCompletadas = array_filter($tareas, function ($tarea) {
    return $tarea->completado;
});

$tareasPendientes = array_filter($tareas, function ($tarea) {
    return !$tarea->completado;
});

// require include  include_once require_once
require 'index.view.php';
