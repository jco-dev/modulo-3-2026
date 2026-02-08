<?php

namespace App\Controllers;

use App\Models\Tarea;
use Core\Database\Validador;

class TareaController
{
    public function crear()
    {
        $reglas = [
            'titulo' => 'required|min:5|max:200',
            'color'  => 'color_hexadecimal'
        ];

        $mensajes = [
            'titulo' => [
                'required' => 'El título es obligatorio',
                'min' => 'El título debe tener al menos 5 caracteres'
            ],
            'color' => [
                'color_hexadecimal' => 'El color debe ser un código hexadecimal válido'
            ]
        ];

        $validador = new Validador();
        $validador->setReglas($reglas, $mensajes);

        if ($validador->validar($_POST)) {
            Tarea::insertar(
                [
                    'titulo' => $_POST["titulo"],
                    'color' => $_POST["color"],
                ]
            );
        } else {
            $_SESSION['errores'] = $validador->getErrores();
        }

        return redirect('/');
    }

    public function actualizar()
    {
        $tarea = Tarea::buscar($_POST['id']);

        $tarea->actualizar(
            [
                'completado' => $_POST['completado'],
            ]
        );

        return redirect('/');
    }

    public function eliminar()
    {
        $tarea = Tarea::buscar($_POST['id']);
        $tarea->eliminar();

        return redirect('/');
    }
}
