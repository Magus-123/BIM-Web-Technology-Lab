<?php
function cars($people) {
    return ceil($people / 5);
}

echo "Required Cars = " . cars(12);
?>