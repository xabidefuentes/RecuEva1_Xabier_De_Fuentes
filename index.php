<?php
require_once "TipoTest.php";
require_once "Desarrollo.php";
require_once "Examen.php";

// Preguntas de prueba
$p1 = new TipoTest("¿Qué significa POO?", 2, "Programación orientada a objetos", "Programa ordenado online", "Proceso operativo oficial", "Programación openGL");
$p2 = new TipoTest("¿Qué palabra se usa para heredar en PHP?", 2, "extends", "inherits", "implements", "super");
$p3 = new Desarrollo("Explica qué es una clase y qué es un objeto.", 3, 300);
$p4 = new Desarrollo("Explica para qué sirve el constructor.", 3, 200);

// Notas que ha sacado el alumno en cada una
$p1->setNota(2);
$p2->setNota(0);
$p3->setNota(2.5);
$p4->setNota(1.5);

$examen = new Examen("Xabier", "De Fuentes", [$p1, $p2, $p3, $p4]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Examen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Examen de DWES</h1>
    <p>Alumno: <?php echo $examen->getNombre() . " " . $examen->getApellidos(); ?></p>

    <?php
    $examen->visualizarExamen();
    $examen->calcularNota();
    ?>
</body>
</html>
