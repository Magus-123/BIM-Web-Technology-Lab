<?php
$students = [
    "Ram", "Sita", "Hari", "Gita", "Shyam",
    "Rita", "Mohan", "Ramesh", "Nita", "Ram"
];

echo "Original Array: ";
print_r($students);

echo "<br><br>Number of Students: ".count($students);

echo "<br><br>";

if (in_array("Sita", $students)) {
    echo "Sita Found";
} else {
    echo "Sita Not Found";
}

echo "<br><br>";

sort($students);
echo "Ascending Order: ";
print_r($students);

echo "<br><br>";

rsort($students);
echo "Descending Order: ";
print_r($students);

echo "<br><br>";

$students = array_reverse($students);
echo "Reversed Array: ";
print_r($students);

echo "<br><br>";

array_push($students, "Kiran");
echo "After Adding: ";
print_r($students);

echo "<br><br>";

array_pop($students);
echo "After Removing Last Element: ";
print_r($students);

echo "<br><br>";

$students = array_unique($students);
echo "After Removing Duplicates: ";
print_r($students);
?>