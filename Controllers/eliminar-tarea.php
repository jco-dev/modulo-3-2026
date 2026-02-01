<?php

App::get('database')->eliminar(
    'tareas',
    $_POST['id']
);

header('Location: /');