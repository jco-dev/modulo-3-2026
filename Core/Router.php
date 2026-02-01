<?php


class Router
{

    protected $rutas = [];

    public function routes(array $rutas)
    {
        $this->rutas = $rutas;
    }

    public function redirect($url)
    {
        if (array_key_exists($url, $this->rutas)) {
            return $this->rutas[$url];
        }

        die("La página no existe");
    }
}
