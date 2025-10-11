<?php
require_once 'Model/User.php';

function showProfile()
{
    if (!isset($_SESSION['id'])) {
        header('Location: index.php?page=login');
        exit();
    }
    $user = getUserById($_SESSION['id']);
    include 'View/Shared/profile.php';
}

function handleUpdateProfile()
{
    if (!isset($_SESSION['id'])) {
        header('Location: index.php?page=login');
        exit();
    }

    $id = $_SESSION['id'];
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    $password = $_POST['password'] ?? null;

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($current_password)) {
        header('Location: index.php?page=profile&error=empty');
        exit();
    }

    if (!verifyPassword($id, $current_password)) {
        header('Location: index.php?page=profile&error=wrong_password');
        exit();
    }

    $isUpdated = updateUser($id, $name, $email, $phone, $address, $password);

    if ($isUpdated) {
        $_SESSION['name'] = $name;
        header('Location: index.php?page=profile&success=true');
    } else {
        header('Location: index.php?page=profile&error=failed');
    }
    exit();
}
