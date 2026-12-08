<?php
$students = array(
    array(1, "ram sharma", "BIM", 75),
    array(2, "sita rai", "BIM", 85),
    array(3, "hari thapa", "BCA", 65),
    array(4, "gita gurung", "BIM", 90),
    array(5, "mohan kc", "BCA", 70)
);

$total = 0;

foreach ($students as &$student) {
    $student[1] = ucwords($student[1]);
    $total += $student[3];
}
unset($student);

$average = $total / count($students);

usort($students, function($a, $b) {
    return $a[3] <=> $b[3];
});

echo "Average Marks: " . $average;

echo "<h3>Student Records</h3>";
echo "<table border='1'>
<tr>
<th>Roll</th><th>Name</th><th>Course</th><th>Marks</th>
</tr>";

foreach ($students as $s) {
    echo "<tr>
    <td>$s[0]</td>
    <td>$s[1]</td>
    <td>$s[2]</td>
    <td>$s[3]</td>
    </tr>";
}

echo "</table>";

$searchRoll = 3;

foreach ($students as $s) {
    if ($s[0] == $searchRoll) {
        echo "<br>Search Result: " . $s[1];
    }
}
?>