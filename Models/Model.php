<?php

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
            throw new Exception("La propiedad 'tabla' no está definida.");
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
}
