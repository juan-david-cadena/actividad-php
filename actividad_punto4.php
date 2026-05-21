<?php
    echo "Actividad 4 punto 16 \n";
    for ($i = 1; $i < 11; $i++) {
        echo "$i \n";
    }
    echo "\n";
    /**  */
    echo "Actividad 4 punto 17 \n";
    for ($i = 1; $i < 11; $i++) {
        echo "$i x 4 =" . ($i * 4) . "\n";
    }
    echo "\n";
    /**  */
    echo "Actividad 4 punto 18 \n";
    $y = 0;
    for ($i = 1; $i < 101; $i++) {
        echo "$y + $i = " . ($y + $i) . "\n";
        $y += $i;
    }
    echo "\n";
    /**  */
    echo "Actividad 4 punto 19 \n";
    for ($i = 2; $i < 51; $i++){
        if ((intdiv($i, 2) * 2) == $i) {
            echo "$i \n";
        }
    }
    echo "\n";
    /**  */
    echo "Actividad 4 punto 20 \n";
    for ($i = 10; $i > 0; $i-- ) {
        echo "$i \n";
    }   
?>