<?php
class Person {
    public $name = "Ram";
    private $age = 20;
    protected $address = "Nepal";

    public function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
        echo "Address: " . $this->address;
    }
}

$p = new Person();
$p->display();
?>