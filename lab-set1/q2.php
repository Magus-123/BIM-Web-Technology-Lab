<html>
<body>
<form method="post">
    Enter Radius:
    <input type="number" name="r" required>
    <input type="submit" value="Calculate">
</form>

<?php
define("PI", 3.14);

if(isset($_POST['r'])) {
    $r = $_POST['r'];
    $area = PI * $r * $r;

    echo "Area of Circle = " . $area;
}
?>
</body>
</html>