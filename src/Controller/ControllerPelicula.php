<?php

namespace Controller;

use Model\Pelicula;
use View\VistaPelicula;

class ControllerPelicula
{
    public function ejecutar(): void
    {
        $peliculas = [];

        $p1 = new Pelicula('Inception', 'Ciencia ficción', 148, '+13', [5, 4, 5]);
        $p1->agregarCalificacion(4);
        $p1->agregarCalificacion(3);
        $p1->agregarCalificacion(5);
        
        $peliculas[] = $p1;

        $p2 = new Pelicula('Spirited Away', 'Animación', 125, 'Todo público', [5, 5]);
        $p2->agregarCalificacion(4);
        $p2->agregarCalificacion(5);
        $peliculas[] = $p2;

        $p3 = new Pelicula('The Shawshank Redemption', 'Drama', 142, '+13', [5, 5, 5]);
        $p3->agregarCalificacion(5);
        $peliculas[] = $p3;

        $totalPeliculas = count($peliculas);

        $datos = [];
        foreach ($peliculas as $pelicula) {
            $datos[] = $pelicula->obtenerInfo();
        }

        $vista = new VistaPelicula();
        $vista->renderizar($datos, $totalPeliculas);
    }
}