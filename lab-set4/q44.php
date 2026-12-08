<?php
namespace College;

class Student {
    function display() {
        echo "This is College Student class.<br>";
    }
}

namespace School;

class Student {
    function display() {
        echo "This is School Student class.<br>";
    }
}

namespace Main;

$s1 = new \College\Student();
$s2 = new \School\Student();

$s1->display();
$s2->display();
?>