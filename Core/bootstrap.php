<?php

session_start();

require 'Database/Conexion.php';
require 'Database/GeneradorConsultar.php';
require 'Database/Validador.php';

require_once 'Core/App.php';
require_once 'Core/Router.php';
require_once 'Core/Request.php';
require_once 'Core/Auth.php';

require 'funciones.php';
require_once 'Models/Tarea.php';
require_once 'Models/Usuario.php';
require 'Enums/ColoresEnum.php';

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
