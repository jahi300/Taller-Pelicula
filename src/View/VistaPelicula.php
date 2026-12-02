<?php

namespace View;

class VistaPelicula
{
    public function renderizar(array $datos, int $totalPeliculas): void
    {
        echo "Total de películas registradas: {$totalPeliculas}<br><br>";

        foreach ($datos as $p) {
            echo "Título: {$p['titulo']}<br>";
            echo "Género: {$p['genero']}<br>";
            echo "Duración: {$p['duracionMinutos']} min<br>";
            echo "Duración en horas: {$p['duracion']}<br>";
            echo "Edad: {$p['edadParaVer']}<br>";
            echo "Promedio: {$p['promedio']}<br>";
            if ($p['recomendada']) {
                echo "<strong>Recomendada</strong><br><hr>";
            } else {
                echo "<hr>";
            }
        }
    }
}