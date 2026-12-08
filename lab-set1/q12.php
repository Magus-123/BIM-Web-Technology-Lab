<?php
function findString($arr, $str) {
    return array_search($str, $arr);
}

$names = array("Ram", "Shyam", "Hari");

$result = findString($names, "Shyam");

if($result !== false) {
    echo "Index = " . $result;
}
else {
    echo "String not found";
}
?>