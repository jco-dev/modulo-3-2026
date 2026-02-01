<?php

$tarea = Tarea::buscar($_POST['id']);

$tarea->actualizar(
    [
        'completado' => $_POST['completado'],
    ]
);


header('Location: /');