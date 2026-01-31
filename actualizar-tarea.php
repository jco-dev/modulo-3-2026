<?php

$query = require 'bootstrap.php';

$query->actualizar(
    'tareas',
    $_POST['id'],
    [
        'completado' => $_POST['completado'],
        'color' => 'red',
    ]
);

header('Location: /');