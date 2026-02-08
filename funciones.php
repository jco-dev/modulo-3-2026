<?php

function dd($dato)
{
    echo "<pre>";
    var_dump($dato);
    echo "</pre>";
    die();
}

function view($nombre, $parametros = [])
{
    extract($parametros);
    require "Views/$nombre.view.php";
}

function redirect($ruta)
{
    header("Location: {$ruta}");
}
