<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>PHP 01 - Variabili e costanti</title>

</head>

<body>

    <h1>Tipi di dato</h1>

    <?php

    // 4 variabili

    $numeroIntero = 25;

    $numeroDecimale = 3.14;

    $testo = "Ciao mondo";

    $vero = true;

    // Tipologia variabili
    echo "Intero: " . gettype($numeroIntero) . "<br>";

    echo "Float: " . gettype($numeroDecimale) . "<br>";

    echo "Stringa: " . gettype($testo) . "<br>";

    echo "Booleano: " . gettype($vero) . "<br>";

    ?>

    <h1>Costante</h1>

    <?php

    // Dichiarazione costante

    define("nome", "Donato");

    echo "Il nome è: " . nome . "<br>";

    // Tentativo cambio valore

    define("nome", "Marco");

    echo "Dopo il cambio, il nome è: " . nome . "<br>";

    ?>

</body>

</html>