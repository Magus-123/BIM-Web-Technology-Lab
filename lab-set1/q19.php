<?php
$str = "Hello";

$first = substr($str, 0, 3);

$result = $first . $str . $first;

echo $result;
?>