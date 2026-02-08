<?php

namespace Core\Database;

class Validador
{
    private $reglas = [];
    private $errores = [];
    private $mensajes = [];

    public function setReglas(array $reglas, array $mensajes)
    {
        $this->reglas = $reglas;
        $this->mensajes = $mensajes;
        return $this;
    }

    public function validar(array $datos)
    {
        $this->errores = [];

        foreach ($this->reglas as $campo => $reglasCampo) {
            $valor = $datos[$campo] ?? null;
            $reglas = explode('|', $reglasCampo);
            foreach ($reglas as  $regla) {
                if ($this->aplicarRegla($regla, $valor, $campo) == false) {
                    break;
                }
            }
        }

        return empty($this->errores);
    }

    private function aplicarRegla($regla, $valor, $campo)
    {
        [$nombreRegla, $parametro] = array_pad(explode(':', $regla), 2, null);
        switch ($nombreRegla) {

            case 'required':
                if (empty($valor) && $valor != '0') {
                    $this->agregarError($campo, 'required', "El campo {$campo} es obligatorio");
                    return false;
                }
                break;

            case 'color_hexadecimal':
                if (!preg_match('/^#([a-f0-9]{3}){1,2}$/i', $valor)) {
                    $this->agregarError($campo, 'color_hexadecimal', "El campo {$campo} debe ser un código hexadecimal válido");
                    return false;
                }
                break;

            case 'min':
                if (strlen($valor) < $parametro) {
                    $this->agregarError($campo, 'min', "El campo {$campo} debe tener al menos {$parametro} caracteres");
                    return false;
                }
                break;

            case 'max':
                if (strlen($valor) > $parametro) {
                    $this->agregarError($campo, 'max', "El campo {$campo} debe tener como máximo {$parametro} caracteres");
                    return false;
                }
                break;

            case 'email':
                if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                    $this->agregarError($campo, 'email', "El campo {$campo} debe ser un correo electrónico válido");
                    return false;
                }
                break;

            default:
                $this->agregarError($campo, 'desconocido', "La regla {$nombreRegla} no es válida");
                return false;
                break;
        }

        return true;
    }

    private function agregarError($campo, $regla, $mensaje)
    {
        $this->errores[$campo] = $this->mensajes[$campo][$regla] ?? $mensaje;
    }

    public function getErrores()
    {
        return $this->errores;
    }
}
