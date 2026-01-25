<?php

class Model
{
    public function construirCadena()
    {
        $clase = new ReflectionClass($this);
        $propiedades = $clase->getProperties();

        $cadena = "";
        foreach ($propiedades as $propiedad) {
            $nombrePropiedad = $propiedad->name;
            $valorPropiedad = $this->$nombrePropiedad;

            //$cadena .= "{$nombrePropiedad}: {$valorPropiedad}\n";

            $cadena .= sprintf(
                "%s: %s\n",
                $nombrePropiedad,
                is_bool($valorPropiedad) ? var_export($valorPropiedad, true) : $valorPropiedad
            );
        }

        return $cadena;
    }

    public function guardar(string|null $nombreArchivo = null)
    {
        if (is_null($nombreArchivo)) {
            $clase = new ReflectionClass($this);
            $nombreArchivo = lcfirst($clase->getShortName()) . ".txt";
        }

        $archivo = fopen($nombreArchivo, 'w');
        fwrite($archivo, $this->construirCadena());
        fclose($archivo);
    }
}
