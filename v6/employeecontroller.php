<?php

include_once("employeedao.php");

  class EmployeeController{

    public static function get(){

      $employees = EmployeeDao::getAll();
      echo(json_encode($employees));
    } 
    
  }
  
?>
