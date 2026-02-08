<?php

namespace Core;

class App
{

    protected static $dependencias = [];

    public static function set($key, $value)
    {
        self::$dependencias[$key] = $value;
    }

    public static function get($key)
    {
        return self::$dependencias[$key] ?? null;
    }
}
