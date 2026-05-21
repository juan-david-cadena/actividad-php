<?php
    echo "actividad 5 punto 21 \n";
    $num = 0;
    while ($num != 0) {
        echo "numero incorrecto \n";
    }
    echo "$num numero correcto";
    echo "\n";

    /** */
    echo"actividad 5 punto 22 \n";
    $numero = 1;
    while ($numero < 21) {
        echo "$numero \n";
        $numero++;
    }
    echo "\n";

    /** */
    echo "actividad 5 punto 23 \n";
    $sumado1 = 4;
    $sumado2 = 5;
    while (($sumado1 + $sumado2) < 100) {
        echo "$sumado1 + $sumado2 = " . ($sumado1 + $sumado2) . "\n";
        $sumado1 += 4;
        $sumado2 += 5;
    }
    echo "\n";

    /** */
    echo "actividad 5 punto 24 \n";
    $contraseña = "secreto123xxd";
    $intento = "secreto123xxd";
    while ($intento != $contraseña) {
        echo "contraseña incorrecta \n";
        $intento = "php1234";
    }
    echo "$intento contraseña correcta \n";
    echo "\n";

    /** */
    echo "actividad 5 punto 25 \n";
    $cotador = 0 ;
    while ($cotador < 10) {
        echo "$cotador \n";
        $cotador++;
    }
?>