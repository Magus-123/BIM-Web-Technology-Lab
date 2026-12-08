<?php
$students = [
    [
        "name" => "Ram",
        "marks" => [70, 80, 75]
    ],
    [
        "name" => "Sita",
        "marks" => [85, 90, 80]
    ],
    [
        "name" => "Hari",
        "marks" => [60, 65, 70]
    ]
];
?>

<html>
<body>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>PHP</th>
    <th>Web</th>
    <th>Database</th>
    <th>Total</th>
    <th>Average</th>
</tr>

<?php
foreach ($students as $student) {
    $total = array_sum($student["marks"]);
    $average = $total / count($student["marks"]);

    echo "<tr>";
    echo "<td>".$student["name"]."</td>";

    foreach ($student["marks"] as $mark) {
        echo "<td>$mark</td>";
    }

    echo "<td>$total</td>";
    echo "<td>$average</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>