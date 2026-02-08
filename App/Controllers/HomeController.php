<?php

namespace App\Controllers;

use App\Models\Tarea;

class HomeController
{
    public function index()
    {
        $tareas = Tarea::obtenerTodos();

        $tareasCompletadas = array_filter($tareas, function ($tarea) {
            return $tarea->completado;
        });

        $tareasPendientes = array_filter($tareas, function ($tarea) {
            return !$tarea->completado;
        });

        return view('index', [
            'tareasCompletadas' => $tareasCompletadas,
            'tareasPendientes' => $tareasPendientes,
        ]);
    }
}
