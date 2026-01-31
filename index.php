<?php

require 'funciones.php';
require 'Models/Tarea.php';
require 'Enums/ColoresEnum.php';
$query = require 'bootstrap.php';

$tareas = $query->obtenerRegistros('tareas', 'Tarea');

$tareasCompletadas = array_filter($tareas, function ($tarea) {
    return $tarea->completado;
});

$tareasPendientes = array_filter($tareas, function ($tarea) {
    return !$tarea->completado;
});

require 'index.view.php';
