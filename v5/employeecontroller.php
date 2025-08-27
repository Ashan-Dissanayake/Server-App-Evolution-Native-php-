<?php

include_once("employeedao.php");
include_once("genderdao.php");

  class EmployeeController{

    public static function get(){

    // $gender =  GenderDao::getById(1)->name;
    // echo(json_encode($gender));

    // $genders = GenderDao::getAll();
    // echo(json_encode($genders));

    $employees = EmployeeDao::getAll();
    echo(json_encode($employees));
    }
    
  }
  // echo(EmployeeController::get());
  // var_dump(GenderDao::getAll());
?>
