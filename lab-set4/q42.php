<?php
class Student {
    public static $college = "ABC College";

    public static function display() {
        echo "College: " . self::$college;
    }
}

Student::display();
?>