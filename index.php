<?php

use Core\App;
use Core\Router;
use Core\Request;
require 'vendor/autoload.php';

$query = require 'Core/bootstrap.php';

$rutas = require 'routes.php';
$url = Request::url();
$router = new Router;
$router->routes($rutas);
$router->redirect($url);

// $app = AppFactory::create();

// // get  HomeController and method index
// $app->get('/', 'App\Controllers\HomeController:index');
// $app->run();

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$db = App::get('config')['database'];

$capsule->addConnection([
    'driver' => $db['type'],
    'host' => $db['host'],
    'database' => $db['dbname'],
    'username' => $db['user'],
    'password' => $db['password'],
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix' => '',
]);

$capsule->setAsGlobal();

// Setup the Eloquent ORM... (optional; unless you've used setEventDispatcher())
$capsule->bootEloquent();

// $tareas = Capsule::table('tareas')->get();

// dd($tareas);
