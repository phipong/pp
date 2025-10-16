<?php
    $image = [
        'https://i.pinimg.com/1200x/eb/0e/62/eb0e62c55ed38c14edda1e57741aaec3.jpg',
        'https://i.pinimg.com/736x/45/bd/30/45bd303efce9c8a45bbdaec2d9d8b322.jpg',
        'https://i.pinimg.com/736x/2d/5e/d0/2d5ed0cd986d6d1240affd7970ac7901.jpg',
    ];
    echo"<div style='text-align: center;'>";
    foreach ($image as $img) {
        echo "<img style='width: 300px; height: 300px; margin: 10px ; border: 2px solid black;' src='$img' alt='Image'>";
    }
?>
