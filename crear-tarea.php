<?php


$query = require 'bootstrap.php';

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
    $query->insertar(
        'tareas',
        [
            'titulo' => $_POST["titulo"],
            'color' => $_POST["color"],
        ]
    );
} else {
    $_SESSION['errores'] = $validador->getErrores();
}

header('Location: /');
