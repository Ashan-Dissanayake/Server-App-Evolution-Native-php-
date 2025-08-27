<?php

class Employee {

    public $id;
    public $name;
    public $nic;
    public $gender;

    function __construct() {}

    function setId($id) {$this->id = $id;}
    function getId() {return $this->id;}
    
    function setName($name) {$this->name = $name;}
    function getName() {return $this->name;}

    function setNic($nic) {$this->nic = $nic;}
    function getNic() {return $this->nic;}

    function setGender($gender) {$this->gender = $gender;}
    function getGender() {return $this->gender;}

    }

?>

