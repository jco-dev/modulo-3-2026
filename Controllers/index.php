<?php
// $query = require 'bootstrap.php';

$tareas = App::get('database')->obtenerRegistros('tareas', 'Tarea');

$tareasCompletadas = array_filter($tareas, function ($tarea) {
    return $tarea->completado;
});

$tareasPendientes = array_filter($tareas, function ($tarea) {
    return !$tarea->completado;
});

require 'Views/index.view.php';
