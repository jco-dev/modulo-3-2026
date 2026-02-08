<?php

namespace App\Models;

use Core\App;

class Model
{
    protected $propiedades = [];
    protected $tabla;


    public function __construct(array $propiedades = [])
    {
        $this->propiedades = $propiedades;
    }

    public function getTable()
    {
        return $this->tabla;
    }

    public function setPropiedades($propiedades)
    {
        $this->propiedades = array_merge($this->propiedades, $propiedades);
        return $this;
    }

    public static function insertar(array $propiedades)
    {
        $model = new static(); // Tarea => new Tarea();
        $model->propiedades = $propiedades;
        $model->guardar();
        return $model;
    }

    private function guardar()
    {
        if (empty($this->tabla)) {
            throw new \Exception("La propiedad 'tabla' no está definida.");
        }

        App::get('database')->insertar($this->tabla, $this->propiedades);
    }

    public static function buscar($id)
    {
        $modelo = new static();
        $propiedades = App::get('database')->buscar($modelo->getTable(), $id);
        $modelo->setPropiedades($propiedades);
        return $modelo;
    }

    public  function actualizar($propiedades)
    {
        App::get('database')->actualizar($this->getTable(), $this->propiedades['id'], $propiedades);
        $this->setPropiedades($propiedades);
        return $this;
    }

    public function eliminar()
    {
        App::get('database')->eliminar($this->getTable(), $this->propiedades['id']);
        return $this;
    }

    public static function obtenerTodos()
    {
        $modelo = new static();  // new Usuario();
        $registros = App::get('database')->obtenerRegistros($modelo->getTable());
        return array_map(function ($registro) {
            return new static($registro);
        }, $registros);
    }

    public function __get($nombre)
    {
        if (array_key_exists($nombre, $this->propiedades)) {
            return $this->propiedades[$nombre];
        }

        throw new \Exception("La propiedad '{$nombre}' no existe en el modelo.");
    }

    public static  function buscarPor(array $parametros)
    {
        $modelo = new static();
        $registros = App::get('database')->buscarPor($modelo->getTable(), $parametros);

        return array_map(function ($registro) {
            return new static($registro);
        }, $registros);
    }
}
