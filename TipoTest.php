<?php

require_once "Pregunta.php";

class TipoTest extends Pregunta
{
    private $correcta;
    private $incorrecta1;
    private $incorrecta2;
    private $incorrecta3;

    public function __construct($texto, $puntuacion, $correcta, $incorrecta1, $incorrecta2, $incorrecta3)
    {
        // el texto y la puntuacion se los pasamos al padre
        parent::__construct($texto, $puntuacion);
        $this->correcta = $correcta;
        $this->incorrecta1 = $incorrecta1;
        $this->incorrecta2 = $incorrecta2;
        $this->incorrecta3 = $incorrecta3;
    }

    public function getCorrecta()
    {
        return $this->correcta;
    }

    public function visualizarPregunta()
    {
        // primero lo del padre: el texto de la pregunta
        parent::visualizarPregunta();

        // metemos las 4 respuestas en un array y lo mezclamos
        // para que salgan en un orden distinto cada vez
        $respuestas = [$this->correcta, $this->incorrecta1, $this->incorrecta2, $this->incorrecta3];
        shuffle($respuestas);

        echo "<ul>";
        foreach ($respuestas as $respuesta) {
            echo "<li>" . $respuesta . "</li>";
        }
        echo "</ul>";
    }
}
