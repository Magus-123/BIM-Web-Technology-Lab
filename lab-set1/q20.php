<?php
$a = 10;
$b = 25;
$c = 15;

if($a >= $b && $a >= $c) {
    $largest = $a;
}
else if($b >= $a && $b >= $c) {
    $largest = $b;
}
else {
    $largest = $c;
}

echo "Largest Number = " . $largest;
?>