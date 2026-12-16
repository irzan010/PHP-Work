<?php
class city
{
    public $name;
    public $country;
    
function set_name($name)
    {
        $this->name = $name;
    }

    function set_country($country)
    {
        $this->country = $country;
    }

    function get_name()
    {
        return $this->name;
    }

    function get_country()
    {
        return $this->country;
    }
}

$NewYork = new City();
$America = new City();
$NewYork->set_name('New York');
$America->set_country('America');
echo $NewYork->get_name();
echo "<br>";
echo $America->get_country();