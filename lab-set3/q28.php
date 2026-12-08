<html>
<body>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Sentence:
    <input type="text" name="sentence" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sentence = $_POST['sentence'];

    $newName = ucwords(strtolower(trim($name)));
    $newEmail = strtolower(trim($email));
    $newSentence = trim($sentence);

    $clean = strtolower(str_replace(" ", "", $newSentence));

    echo "Original Name: $name<br>";
    echo "Processed Name: $newName<br>";

    echo "Original Email: $email<br>";
    echo "Processed Email: $newEmail<br>";

    echo "Original Sentence: $sentence<br>";
    echo "Word Count: ".str_word_count($newSentence)."<br>";

    if ($clean == strrev($clean)) {
        echo "Sentence is Palindrome";
    } else {
        echo "Sentence is not Palindrome";
    }
}
?>

</body>
</html>