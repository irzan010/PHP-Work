<?php
class Student {
    protected $name = "Ali";   
    protected $name4 = "Nawaz";   
    protected $name5 = "Sheraz";   
    protected $name6 = "Salman";   
}
class Result extends Student {
    public function showName() {
    echo "Student Name:" .$this->name;
    echo "<br>";
    echo "Student Name:" .$this->name4;
    echo "<br>";
    echo "Student Name:" .$this->name5;
    echo "<br>";
    echo "Student Name:" .$this->name6;

}
}

$obj = new Result ();

// Access protected property through a child class method
$obj->showName();

// This causes an error because name is protected:
// echo $obj->name;