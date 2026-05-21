<?php
    echo "Actividad 2 punto 6 \n";
    $num1 = 17;
    if (intdiv($num1, 2 ) === $num1) {
        echo "$num1 es un número par \n";
    } else {
        echo "$num1 es un número impar \n";
    }
    echo "\n";
    /** */
    echo "Actividad 2 punto 7 \n";
    $edad = 17;
    if ($edad >= 18) {
        echo "$edad es mayor de edad \n";
    } else {
        echo "$edad es menor de edad \n";
    }
    echo "\n";
    /** */
    echo "Actividad 2 punto 8 \n";
    $numero1 = 8;
    $numero2 = 12;
    if ($numero1 > $numero2) {
        echo "$numero1 es mayor que $numero2 \n";
    } else {
        echo "$numero1 es mayor que $numero2 \n";
    }
    echo "\n";
    /** */
    echo "Actividad 2 punto 9 \n";
    $nota1 = 3.0;
    $nota2 = 4;
    $nota3 = 5;
    if (($nota1 + $nota2 + $nota3) / 3 >= 3.0) {
        echo "el estudiante aprovo \n";
    } else {
        echo "el estudiante reprovo \n";
    }
    echo "\n";
    /** */
    echo "Actividad 2 punto 10 \n";
    $contraseña = "contraseña_segura 123";
    $intento = "contraseña";
    if ($intento === $contraseña) {
        echo "contraseña correcta \n";
    } else {
        echo "contraseña incorrecta \n";
    }
?>