<?php
use Controller\ControllerPelicula;

spl_autoload_register(function(string $class){
    $rutaArchivo=str_replace("\\","/",$class). '.php';
    $rutaArchivo='src/'.$rutaArchivo;
    require $rutaArchivo;
});

(new ControllerPelicula())->ejecutar();