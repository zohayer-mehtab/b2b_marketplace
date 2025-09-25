<?php
require_once("db.php");

function validateUser($email, $password)
{
    $con = getConnection();
    $sql = "SELECT ID, Name, Email, role FROM Users WHERE Email = '{$email}' AND Password = '{$password}'";
    $result = mysqli_query($con, $sql);
    
    if ($result) {
        $user = mysqli_fetch_assoc($result);
        if ($user) {
            return $user;
        }
    }

    return false; 
}


function createUser($name, $email, $phone, $address, $password, $role)
{
    $con = getConnection();


    $sql = "INSERT INTO Users (Name, Email, Phone, Address, Password, role) VALUES ('{$name}', '{$email}', '{$phone}', '{$address}', '{$password}', {$role})";

    return mysqli_query($con, $sql);
}

