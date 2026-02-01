<?php

$query = require 'Core/bootstrap.php';
$rutas = require 'routes.php';

$url = Request::url();

$router = new Router;
$router->routes($rutas);
require $router->redirect($url);
