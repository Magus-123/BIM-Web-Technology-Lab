<?php
class Person {
    public $name;

    function __construct($name) {
        $this->name = $name;
    }

    function display() {
        echo "Name: " . $this->name . "<br>";
    }
}

class Student extends Person {
    function study() {
        echo $this->name . " is studying.<br>";
    }
}

class Teacher extends Person {
    function teach() {
        echo $this->name . " is teaching.";
    }
}

$s = new Student("Ram");
$t = new Teacher("Hari");

$s->display();
$s->study();

$t->display();
$t->teach();
?>