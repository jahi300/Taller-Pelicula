<?php

namespace Model;

class Pelicula
{
    private string $titulo;
    private string $genero;
    private int $duracionMinutos;
    private string $edadParaVer;
    private array $calificacionUsuarios = [];

    public function __construct(string $titulo, string $genero, int $duracionMinutos, string $edadParaVer, array $calificacionUsuarios) {
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->duracionMinutos = $duracionMinutos;
        $this->edadParaVer = $edadParaVer;
        $this->calificacionUsuarios = $calificacionUsuarios;
    }
    public function getTitulo(): string {
        return $this->titulo;
    }
    PUBLIC function getGenero(): string {
        return $this->genero;
    }
    PUBLIC function getDuracionMinutos(): int {
        return $this->duracionMinutos;
    }
    public function getEdadParaVer(): string {
        return $this->edadParaVer;
    }
    public function getCalificacionUsuarios(): array {
        return $this->calificacionUsuarios;
    }

   public function agregarCalificacion(int $puntaje): bool
{
    if ($puntaje < 1 || $puntaje > 5) {
        return false;
    }

    $this->calificacionUsuarios[] = $puntaje;
    return true;
}

public function calcularPromedio(): float
{
    $total = count($this->calificacionUsuarios);

    if ($total === 0) {
        return 0.0;
    }

    return array_sum($this->calificacionUsuarios) / $total;
}

public function esRecomendada(): bool
{
    return $this->calcularPromedio() >= 4;
}

public function minutosAHoras(): string
{
    $horas = intdiv($this->duracionMinutos, 60);
    $minutos = $this->duracionMinutos % 60;
    return "{$horas}h {$minutos}m";
}

public function obtenerInfo(): array
{
    return [
        'titulo' => $this->titulo,
        'genero' => $this->genero,
        'duracionMinutos' => $this->duracionMinutos,
        'edadParaVer' => $this->edadParaVer,
        'promedio' => round($this->calcularPromedio(), 2),
        'recomendada' => $this->esRecomendada(),
        'duracion' => $this->minutosAHoras()
    ];
}
}