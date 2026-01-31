<?php

session_start();

$config = require 'config.php';

if($config["error"]){
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}else{
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}


require 'Database/Conexion.php';
require 'Database/GeneradorConsultar.php';
require 'Database/Validador.php';

return new GeneradorConsultas(Conexion::conectar($config["database"]));