<?php
abstract class Animal {
    abstract public function sound();

    public function eat() {
        echo "Animal is eating.<br>";
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function sound() {
        echo "Dog barks.<br>";
    }

    public function play() {
        echo "Dog is playing.";
    }
}

$d = new Dog();

$d->eat();
$d->sound();
$d->play();
?>