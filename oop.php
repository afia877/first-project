<?php

class Fruits
{
    public $name;
    public $color;
    public function __construct($name,$color)
    {
        $this->name=$name;
        $this->color=$color;
    }
    public function intro()
    {
        echo "The fruits is {$this->name} and the color is {$this->color}";

    }
}
class Strawberry extends Fruits{
    public function message()
    {
        echo "Am I a fruit or a berry? <br>";

    }
   
}
$strawberry=new Strawberry("Strawberry", "red");
$strawberry->message();
$strawberry->intro();

?>