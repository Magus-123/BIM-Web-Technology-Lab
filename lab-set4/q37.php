<?php
class Student {
    public $roll;
    public $name;
    public $course;
    public $marks;

    function display() {
        echo "Roll Number: " . $this->roll . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "Marks: " . $this->marks;
    }
}

$s1 = new Student();

$s1->roll = 1;
$s1->name = "Ram";
$s1->course = "BIM";
$s1->marks = 85;

$s1->display();
?>