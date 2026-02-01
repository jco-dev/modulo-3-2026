<?php

$tarea = Tarea::buscar($_POST['id']);
$tarea->eliminar();

header('Location: /');