<?php

namespace App\Config;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register(function ($class) {
            // Ganti namespace ke path
            $path = str_replace('App\\', '', $class);
            $path = str_replace('\\', '/', $path);
            $basePath = dirname(__DIR__); // app folder
            $path = $basePath . '/' . $path . '.php';

            if (file_exists($path)) {
                require_once $path;
            }
        });
    }
}
