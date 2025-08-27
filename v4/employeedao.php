<?php
include_once("./employee.php");
include_once("./genderdao.php");

class EmployeeDao
{

    public static function setData($row)
    {

        $employee = new Employee();
        $employee->setId($row['id']);
        $employee->setName($row['name']);
        $employee->setNic($row['nic']);
        $employee->setGender(GenderDao::getById($row["gender_id"]));

        return $employee;
    }

    public static function getAll()
    {
        $conn = new mysqli("localhost", "root", "1234", "eucdbv2");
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
