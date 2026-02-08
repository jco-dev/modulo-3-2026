<?php

namespace Core;

use App\Models\Usuario;

class Auth
{
    public static function login($correo, $password)
    {
        $usuario =  Usuario::buscarPor(['correo' => $correo])[0];

        if ($usuario && password_verify($password, $usuario->password)) {
            static::iniciarSesion();

            $_SESSION['correo'] = $usuario->correo;
            $_SESSION['nombre'] = $usuario->nombre;
            $_SESSION['id']     = $usuario->id;

            return true;
        }

        return false;
    }

    protected static function iniciarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function verificarAutenticacion()
    {
        static::iniciarSesion();

        if (!isset($_SESSION['id'])) {
            return false;
        }
        return true;
    }

    public static function cerrarSesion()
    {
        static::iniciarSesion();
        session_destroy();
    }
}
