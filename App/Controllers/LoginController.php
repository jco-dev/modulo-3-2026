<?php

namespace App\Controllers;

use Core\Auth;

class LoginController
{
    public function index()
    {
        return view('formulario-login');
    }

    public function login()
    {
        Auth::login($_POST['correo'], $_POST['password']);

        if (Auth::verificarAutenticacion()) {
            return redirect('/');
        } else {
            return redirect('/formulario-login');
        }
    }

    public function salir()
    {
        Auth::cerrarSesion();
        return redirect('/formulario-login');
    }
}
