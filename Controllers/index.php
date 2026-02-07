<?php

$tareas = Tarea::obtenerTodos();

$tareasCompletadas = array_filter($tareas, function ($tarea) {
    return $tarea->completado;
});

$tareasPendientes = array_filter($tareas, function ($tarea) {
    return !$tarea->completado;
});

require 'Views/index.view.php';
