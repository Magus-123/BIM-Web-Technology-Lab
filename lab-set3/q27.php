<html>
<body>

<form method="post">
    First String:
    <input type="text" name="s1" required><br><br>

    Second String:
    <input type="text" name="s2" required><br><br>

    Search Word:
    <input type="text" name="word" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {
    $s1 = $_POST['s1'];
    $s2 = $_POST['s2'];
    $word = $_POST['word'];
    $email = $_POST['email'];

    if (strcmp($s1, $s2) == 0) {
        echo "Strings are equal<br>";
    } else {
        echo "Strings are not equal<br>";
    }

    echo "Search Position: ";
    echo var_export(strpos($s1, $word), true)."<br>";

    echo "Substring: ".substr($s1, 0, 3)."<br>";

    $parts = explode("@", $email);

    echo "Username: ".$parts[0]."<br>";
    echo "Domain: ".$parts[1];
}
?>

</body>
</html>