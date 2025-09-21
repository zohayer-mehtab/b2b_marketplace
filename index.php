<?php

require_once 'Controller/PublicController.php';


$request = $_GET['page'] ?? '';



switch ($request) {
    case '':
    case 'products':
        showProductList();
        break;
    case 'login':
        showLogin();
        break;
    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        break;
}

?>