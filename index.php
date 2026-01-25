<?php

require 'funciones.php';
require 'Models/Tarea.php';
require 'Enums/ColoresEnum.php';
$query = require 'bootstrap.php';

$tareas = $query->obtenerRegistross('tareas', 'Tarea');

$tareas[0]->cambiarColor(ColoresEnum::BLUE->value);
$tareas[1]->cambiarColor(ColoresEnum::GREEN->value);

$tareasCompletadas = array_filter($tareas, function ($tarea) {
    return $tarea->completado;
});

$tareasPendientes = array_filter($tareas, function ($tarea) {
    return !$tarea->completado;
});

require 'index.view.php';
