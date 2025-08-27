<?php
include_once("./employee.php");

class EmployeeDao
{

    public static function setData($row)
    {

        $employee = new Employee();
        $employee->setId($row['id']);
        $employee->setName($row['name']);
        $employee->setNic($row['nic']);
        $employee->setGender($row['gender']);

        return $employee;
    }

    public static function getAll()
    {
        $conn = new mysqli("localhost", "root", "1234", "eucdbv1");
        $query = "select * from employee";
        $result = mysqli_query($conn, $query);

        $employees = array();

        while ($row = $result->fetch_array()) {
            $employee = EmployeeDao::setData($row);
            array_push($employees, $employee);
        }
        return json_encode($employees);
    }
}
