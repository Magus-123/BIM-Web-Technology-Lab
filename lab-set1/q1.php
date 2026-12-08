<?php
$name = "Ram";
$age = 20;
$price = 99.5;
$pass = true;
$subjects = array("PHP", "Java", "DBMS");

echo "Name: ";
print $name;

echo "<br>Age: $age";
echo "<br>Price: $price";
echo "<br>Pass: $pass";

echo "<br><br>Array Contents:<br>";
print_r($subjects);

echo "<br><br>Data Types:<br>";
var_dump($name);
var_dump($age);
var_dump($price);
var_dump($pass);

echo "<br><br>Type of Name: " . gettype($name);
?>