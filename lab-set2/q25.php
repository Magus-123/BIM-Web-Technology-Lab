<?php
$numbers = [40, 20, 50, 10, 30];

echo "Original Array: ";
print_r($numbers);

echo "<br><br>";

echo "Number of Elements: ".count($numbers);

echo "<br>";

echo "Search 50: ";
echo array_search(50, $numbers);

echo "<br><br>";

sort($numbers);
echo "Ascending Order: ";
print_r($numbers);

echo "<br><br>";

rsort($numbers);
echo "Descending Order: ";
print_r($numbers);

echo "<br><br>";

echo "Sum: ".array_sum($numbers);

echo "<br>";

echo "Maximum: ".max($numbers);

echo "<br>";

echo "Minimum: ".min($numbers);

?>