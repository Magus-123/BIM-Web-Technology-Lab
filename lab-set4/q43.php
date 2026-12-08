<?php
$age = 15;

try {
    if ($age < 18) {
        throw new Exception("Age must be 18 or above.");
    }

    echo "Valid age.";
}
catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
finally {
    echo "<br>Program completed.";
}
?>