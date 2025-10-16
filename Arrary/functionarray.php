<?php
    $array = [
        10,20,30,40,50
    ];
    foreach($array as $ar) {
        echo"$ar <br>";
    }
    //pop push shift unshift slice 
    echo"<br>";
    echo"element removed <br>";
    array_pop($array);
    foreach($array as $ar) {
        echo "$ar <br>";
    }
    echo"element added <br>";
    array_push($array, 60);
    foreach($array as $ar) {
        echo "$ar <br>";
    }
    echo'element removed from start <br>';
    array_shift($array);
    foreach($array as $ar) {
        echo "$ar <br>";
    }
    echo'element added from start <br>';
    array_unshift($array, 0);
    foreach($array as $ar) {
        echo "$ar <br>";
    }
    echo'array finding <br>';
    if(in_array(31, $array)) {
        echo"30 is found <br>";
    } else {
        echo"30 is not found <br>";
    }
    $sliced = array_slice($array, 1, 3);

?>