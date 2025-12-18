<?php
for ($i = 1; $i <= 100; $i++) {
    $prost = true;
    for ($j = 2; $j < $i; $j++) {
        if ($i % $j === 0) {
            $prost = false;
            break;
        }
    }
    if ($prost) {
        echo $i . " ";
    }
}