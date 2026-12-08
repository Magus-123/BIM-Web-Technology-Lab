<?php
function area($base, $height, $shape) {
    if($shape == "triangle") {
        return ($base * $height) / 2;
    }
    else if($shape == "parallelogram") {
        return $base * $height;
    }
}

echo "Triangle Area = " . area(10, 5, "triangle");
echo "<br>Parallelogram Area = " . area(10, 5, "parallelogram");
?>