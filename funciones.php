<?php

function dd($dato)
{
    echo "<pre>";
    var_dump($dato);
    echo "</pre>";
    die();
}

// function obtenerTareas($pdo)
// {
//     $query = $pdo->prepare("SELECT * FROM tareas");
//     $query->execute();

//     return $query->fetchAll(PDO::FETCH_CLASS, 'Tarea');
// }
