<?php
class Cat {
    private $name;
    private $color;
    
    public function __construct($name, $color) {
        $this->name = $name;
        $this->color = $color;
    }

    public function sayHello() {
        return "Hello, I am a {$this->color} cat named {$this->name}.";
    }

    public function getColor() {
        return $this->color;
    }
}
echo new Cat('Joe', 'black')->sayHello();