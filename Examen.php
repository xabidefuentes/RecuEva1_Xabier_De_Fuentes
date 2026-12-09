<?php

require_once "Pregunta.php";

class Examen
{
    private $nombre;
    private $apellidos;
    private $nota;
    private $preguntas; // array con todas las preguntas

    public function __construct($nombre, $apellidos, $preguntas)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->preguntas = $preguntas;
        $this->nota = 0;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellidos()
    {
        return $this->apellidos;
    }

    public function getNota()
    {
        return $this->nota;
    }

    public function getPreguntas()
    {
        return $this->preguntas;
    }

    // Enseña todas las preguntas, cada una con su propio visualizarPregunta()
    public function visualizarExamen()
    {
        foreach ($this->preguntas as $pregunta) {
            $pregunta->visualizarPregunta();
        }
    }

    // Recorre las preguntas, suma la nota de cada una y la enseña
    public function calcularNota()
    {
        $this->nota = 0; // empezamos de cero por si se llama dos veces

        foreach ($this->preguntas as $pregunta) {
            $this->nota += $pregunta->getNota();
        }

        echo "<p class='nota'>Nota de " . $this->nombre . " " . $this->apellidos . ": " . $this->nota . "</p>";
    }
}
