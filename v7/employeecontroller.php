<?php

include_once("employeedao.php");

  class EmployeeController{

    public static function get(){
      $employees = EmployeeDao::getAll();
      echo(json_encode($employees));

    } 

    public static function add(){
      $employee = json_decode($_POST['employee']);
      echo (EmployeeDao::insert($employee));

    }
    
  }
