<?php

include_once "./employeecontroller.php";

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$resource =explode("/",$request)[6];

$output;

switch ($resource) {
    case "employees":
        switch ($method){
            case "GET" : $output = EmployeeController::get();
            break;
            case "POST" :  $output = EmployeeController::get();
            break;
        }
    break;
            
}

echo($output);

?>