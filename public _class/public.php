<?php
class Student 
{
    public $name = "Ali ";
    public $name1 = "Salman ";
    public $name2 = "Salman Nawaz ";
    public $name3 = "Rehman ";

    public function showName()
    {
        echo "Student Name:" .$this->name;
        echo "<br>";
        echo "Student Name:" .$this->name1;
        echo "<br>";
        echo "Student Name:" .$this->name2;
        echo "<br>";
        echo "Student Name:" .$this->name3;

    }
}

$obj =new Student ();

// Acces public property outised the class
echo $obj->name;
echo "<br>";
echo $obj->name1;
echo "<br>";
echo $obj->name2;
echo "<br>";
echo $obj->name3;
echo "<br>";

// call public method outside the class 
$obj-> showName();

