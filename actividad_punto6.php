<?php
    echo"actividad 6 punto 26 \n";
    $nombres = ["Juan", "María", "Pedro", "Ana", "Luis"];
    foreach ($nombres as $nombre) {
        echo "$nombre \n";
    }
    echo "\n";

    /** */
    echo "actividad 6 punto 27 \n";
    $numeros = [1, 2, 3, 4, 5];
    foreach ($numeros as $numero) {
        echo "$numero \n";
    }
    echo "\n";

    /** */
    echo "actividad 6 punto 28 \n";
    $frutas = ["manzana", "banana", "naranja", "uva", "pera"];
    foreach ($frutas as $fruta) {
        if ($fruta == "naranja") {
            echo "$fruta \n";
        }
    }
    echo "\n";

    /** */
    echo "actividad 6 punto 29 \n";
    $promediar = [2,3,6,8,10];
    $promedio = 0;
    foreach ($promediar as $i) {
        $promedio += $i;
    }
    $promedio /= count($promediar);
    echo "El promedio es: $promedio \n";
    echo "\n";

    /** */
    echo "actividad 6 punto 30 \n";
    $ordenar = [5, 2, 9, 1, 3];
    sort($ordenar);
    foreach ($ordenar as $numero) {
        echo "$numero \n";
    }
    echo "\n";
?>