<?php
$str = "Hello";

if(strlen($str) < 2) {
    echo $str;
}
else {
    $result = substr($str, 0, 2);
    echo str_repeat($result, 4);
}
?>