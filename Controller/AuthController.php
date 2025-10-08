<?php
require_once 'Model/User.php';

function handleLogin()
{
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header('Location: index.php?page=login&error=empty');
        
    }

    $user = validateUser($email, $password);

    if ($user) {
        session_start();
        $_SESSION['id'] = $user['ID'];
        $_SESSION['email'] = $user['Email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['Name'];


        switch ($user['role']) {
            case 1:
                header('Location: index.php?page=buyer_dashboard');
                break;
            case 2:
                header('Location: index.php?page=supplier_dashboard');
                break;
            case 3:
                header('Location: index.php?page=admin_dashboard');
                break;
            default:
                header('Location: index.php?page=login');
                break;
        }
        
    } else {

        header('Location: index.php?page=login&error=invalid_info');
    }
}

function handleSignup()
{
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';


    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password)) {
        header('Location: index.php?page=signup&error=empty');

    }

    
    $isCreated = createUser($name, $email, $phone, $address, $password, $role);

    if ($isCreated) {

        header('Location: index.php?page=login&signup=success');
 
    } else {
        header('Location: index.php?page=signup&error=already_exist');
    }
}
function handleLogout()
{
    session_start();
    session_unset();
    session_destroy();
    header('Location: index.php?page=login');
}
