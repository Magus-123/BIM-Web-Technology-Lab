<?php
$str = "webtechnology";

if (strlen($str) < 3) {
    $result = strtoupper($str);
} else {
    $result = substr($str, 0, -3) .
              strtoupper(substr($str, -3));
}

echo "Original String: $str<br>";
echo "Result: $result";
?>