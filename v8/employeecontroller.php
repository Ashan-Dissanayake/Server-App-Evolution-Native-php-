<?php

include_once("employeedao.php");

$errors = "";  
class EmployeeController
{

  public static function get()
  {
    $employees = EmployeeDao::getAll();
    echo (json_encode($employees));
  }

  public static function add()
  {
    $employee = json_decode($_POST['employee']);
    if(!preg_match("/^[A-Z][a-z]*$/", $employee->name))
    echo (EmployeeDao::insert($employee));
  }
}


//"/^[A-Z][a-z]*$/"
//"/^([0-9]{9}[x|X|v|V]|[0-9]{12})$/"