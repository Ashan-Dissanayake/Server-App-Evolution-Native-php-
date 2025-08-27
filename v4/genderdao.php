<?php
include_once("./gender.php");


class GenderDao{

    public static function getById($id){

        $conn = new mysqli("localhost", "root", "1234", "eucdbv2");
    
        $gender =  new Gender();
        $query = "select * from gender where id=".$id;
        $result = mysqli_query($conn, $query);
        $row = $result->fetch_array();
        $gender->setId($row['id']);
        $gender->setName($row['name']);

        return $gender;
    }

    public static function getAll()
    {
        $conn = new mysqli("localhost", "root", "1234", "eucdbv2");
        $query = "select * from gender";
        $result = mysqli_query($conn, $query);

        $genders = array();

        while ($row = $result->fetch_array()) {
           $gender = new Gender();
           $gender->setId($row['id']);
           $gender->setName($row['name']);
            array_push($genders,$gender);
        }

        return $genders;
       
    }
}
?>
