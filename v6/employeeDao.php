<?php

include_once("commondao.php");
include_once("employee.php");
include_once("GenderDao.php");


class EmployeeDao{

    public static function setData($row){

        $employee = new Employee();
        $employee->setId($row["id"]);
        $employee->setName($row["name"]);
        $employee->setNic($row["nic"]);
        $employee->setGender(GenderDao::getById(($row["gender_id"])));
    
        return $employee;

    }   

    public static function getById($id){

        $employee = null;
        $query = "select * from employee where id = ".$id;
        $result = CommonDao::getResult($query);
        if($row = $result->fetch_array()){
        $employee = EmployeeDao::setData($row);
        }
        return $employee;
    }

    public static function getAll(){
        $employees = array();

        $query = "select * from employee";
        $result = CommonDao::getResult($query);
        while ($row = $result->fetch_array()) {
           $employee = EmployeeDao::setData($row);
            array_push($employees, $employee);
        }

        return $employees;
    }

    public static function insert($employee){

        $query = "Insert into employee(name,nic,gender_id) values ('".$employee->name."','".$employee->nic."','".$employee->gender->id."')";
        $result = CommonDao::getResult($query);

        return $result;
    }

    public static function update($employee){

        $query = "update employee  set name='".$employee->name."',nic='".$employee->nic."',gender_id=".$employee->gender->id." where id =".$employee->id;
        $result = CommonDao::getResult($query);

        return $result;
    }

    public static function delete($employee){

        $query = "DELETE FROM employee WHERE id=".$employee->id;
        $result = CommonDao::getResult($query);

        return $result;
    }

}

?>