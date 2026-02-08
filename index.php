<?php

use Core\Router;
use Core\Request;

require 'vendor/autoload.php';

$query = require 'Core/bootstrap.php';
$rutas = require 'routes.php';

$url = Request::url();

$router = new Router;
$router->routes($rutas);
$router->redirect($url);
