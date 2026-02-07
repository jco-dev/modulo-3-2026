<?php

Auth::login($_POST['correo'], $_POST['password']);

if (Auth::verificarAutenticacion()) {
    header('Location: /');
} else {
    header('Location: /formulario-login');
}
