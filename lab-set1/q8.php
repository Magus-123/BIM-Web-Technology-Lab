<?php
function compare($a, $b) {
    return strlen($a) == strlen($b);
}

var_dump(compare("Hello", "World"));
?>