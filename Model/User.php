<<<<<<< Updated upstream
=======
<?php
require_once("db.php");

function validateUser($email, $password)
{
    $con = getConnection();
    $email = mysqli_real_escape_string($con, $email);
    $password = mysqli_real_escape_string($con, $password);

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

function verifyPassword($userId, $password)
{
    $con = getConnection();
    $userId = (int) $userId;
    $password = mysqli_real_escape_string($con, $password);

    $sql = "SELECT Password FROM Users WHERE ID = {$userId}";
    $result = mysqli_query($con, $sql);

    if ($result && $user = mysqli_fetch_assoc($result)) {
        if ($user['Password'] === $password) {
            return true;
        }
    }
    return false;
}


function createUser($name, $email, $phone, $address, $password, $role)
{
    $con = getConnection();
    $name = mysqli_real_escape_string($con, $name);
    $email = mysqli_real_escape_string($con, $email);
    $phone = mysqli_real_escape_string($con, $phone);
    $address = mysqli_real_escape_string($con, $address);
    $password = mysqli_real_escape_string($con, $password);
    $role = (int) $role;

    $sql = "INSERT INTO Users (Name, Email, Phone, Address, Password, role) VALUES ('{$name}', '{$email}', '{$phone}', '{$address}', '{$password}', {$role})";

    return mysqli_query($con, $sql);
}

function getUserById($id)
{
    $con = getConnection();
    $id = (int) $id;
    $sql = "SELECT Name, Email, Phone, Address FROM Users WHERE ID = {$id}";

    $result = mysqli_query($con, $sql);

    if ($result) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function updateUser($id, $name, $email, $phone, $address, $password)
{
    $con = getConnection();
    $id = (int) $id;
    $name = mysqli_real_escape_string($con, $name);
    $email = mysqli_real_escape_string($con, $email);
    $phone = mysqli_real_escape_string($con, $phone);
    $address = mysqli_real_escape_string($con, $address);


    $sql = "UPDATE Users SET Name = '{$name}', Email = '{$email}', Phone = '{$phone}', Address = '{$address}'";

    if (!empty($password)) {
        $password = mysqli_real_escape_string($con, $password);
        $sql .= ", Password = '{$password}'";
    }

    $sql .= " WHERE ID = {$id}";

    return mysqli_query($con, $sql);
}

function getUsers()
{
    $con = getConnection();

    $sql = "SELECT * FROM users";

    $result = mysqli_query($con, $sql);
    $users = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    return $users;
}


function deleteUser($id)
{
    $con = getConnection();
    $id = (int) $id;
    $sql = "DELETE FROM users WHERE ID = {$id}";

    return mysqli_query($con, $sql);
}
>>>>>>> Stashed changes
