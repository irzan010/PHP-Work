<?php
class Student {
    private $marks = 90;
    public function showMarks() {
        echo "Student Marks:" .$this->marks;

    }
}
$obj = new Student();
// access private property through a public method
$obj->showMarks();

// this cause an error because marks is private:
// echo $obj->marks
?>