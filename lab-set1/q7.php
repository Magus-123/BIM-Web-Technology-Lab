<html>
<body>
<form method="post">
    Wins: <input type="number" name="w" min="0" required><br>
    Draws: <input type="number" name="d" min="0" required><br>
    Losses: <input type="number" name="l" min="0" required><br>
    <input type="submit" value="Calculate">
</form>

<?php
if(isset($_POST['w'])) {
    $w = $_POST['w'];
    $d = $_POST['d'];
    $l = $_POST['l'];

    if($w < 0 || $d < 0 || $l < 0) {
        echo "Negative values are not allowed.";
    } else {
        $games = $w + $d + $l;
        $points = ($w * 3) + $d;

        echo "Total Games = $games<br>";
        echo "Total Points = $points";
    }
}
?>
</body>
</html>