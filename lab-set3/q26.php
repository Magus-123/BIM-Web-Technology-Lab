<html>
<body>

<form method="post">
    Enter Sentence:
    <input type="text" name="sentence" required><br><br>

    Search Word:
    <input type="text" name="search" required><br><br>

    Replace With:
    <input type="text" name="replace" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {
    $str = $_POST['sentence'];
    $word = $_POST['search'];
    $new = $_POST['replace'];

    echo "Characters: ".strlen($str)."<br>";
    echo "Words: ".str_word_count($str)."<br>";
    echo "Uppercase: ".strtoupper($str)."<br>";
    echo "Lowercase: ".strtolower($str)."<br>";
    echo "Reverse: ".strrev($str)."<br>";
    echo "Trimmed: ".trim($str)."<br>";

    echo "Position: ";
    echo var_export(strpos($str, $word), true)."<br>";

    echo "Replaced: ".str_replace($word, $new, $str);
}
?>

</body>
</html>