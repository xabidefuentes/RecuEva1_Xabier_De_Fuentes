<?php

require_once "Pregunta.php";

class Desarrollo extends Pregunta
{
    private $maxCaracteres;

    public function __construct($texto, $puntuacion, $maxCaracteres)
    {
        parent::__construct($texto, $puntuacion);
        $this->maxCaracteres = $maxCaracteres;
    }

    public function getMaxCaracteres()
    {
        return $this->maxCaracteres;
    }

    public function visualizarPregunta()
    {
        parent::visualizarPregunta();
        echo "<p class='aviso'>Máximo " . $this->maxCaracteres . " caracteres para responder.</p>";
    }
}
