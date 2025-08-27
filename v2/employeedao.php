<?php
class EmployeeDao
{
    public static function getAll()
    {
        $conn = new mysqli("localhost", "root", "1234", "eucdbv1");
        $query = "select * from employee";
        $result = mysqli_query($conn, $query);

        $employees = array();

        while ($employee = mysqli_fetch_assoc($result)) {
            array_push($employees, $employee);
        }
        return json_encode($employees);
    }
}
