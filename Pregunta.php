<?php

class Pregunta
{
    private $texto;
    private $puntuacion; // lo que vale la pregunta del total del examen
    private $nota;       // lo que ha sacado el alumno en esta pregunta

    public function __construct($texto, $puntuacion)
    {
        $this->texto = $texto;
        $this->puntuacion = $puntuacion;
        $this->nota = 0; // al principio nadie ha sacado nada
    }

    public function getTexto()
    {
        return $this->texto;
    }

    public function getPuntuacion()
    {
        return $this->puntuacion;
    }

    public function getNota()
    {
        return $this->nota;
    }

    public function setNota($nota)
    {
        $this->nota = $nota;
    }

    // Las hijas lo reescriben, aqui solo se enseña el texto y lo que vale
    public function visualizarPregunta()
    {
        echo "<p class='pregunta'>" . $this->texto . " (" . $this->puntuacion . " puntos)</p>";
    }
}
