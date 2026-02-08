<?php

return [
    ''                  => ['HomeController', 'index'], //   /
    'contacto'          => ['PaginaController', 'contacto'],
    'nosotros'          => ['PaginaController', 'nosotros'],
    'servicios'         => ['PaginaController', 'servicios'],
    'tarea/crear'       => ['TareaController', 'crear'],
    'tarea/actualizar'  => ['TareaController', 'actualizar'],
    'tarea/eliminar'    => ['TareaController', 'eliminar'],
    'formulario-login'  => ['LoginController', 'index'],
    'login'             => ['LoginController', 'login'],
    'cerrar-sesion'     => ['LoginController', 'salir'],
];
