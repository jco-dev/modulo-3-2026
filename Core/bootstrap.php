<?php

use Core\App;
use Core\Database\Conexion;
use Core\Database\GeneradorConsultas;

session_start();

App::set('config', require 'config.php');

$config = App::get('config');

if ($config["error"]) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

App::set('database', new GeneradorConsultas(
    Conexion::conectar($config["database"])
));
