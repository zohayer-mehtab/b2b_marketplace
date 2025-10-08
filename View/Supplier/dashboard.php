<?php

if (isset($_SESSION['email']) && isset($_SESSION['role']) && $_SESSION['role'] == 2) {
    echo '<h2>Supplier Dashboard</h2>';
    echo '<p>Welcome, ' . htmlspecialchars($_SESSION['name']) . '!</p>';

    echo '<a href="index.php?page=add_product" >Add New Product</a>';

    echo '<a href="index.php?action=logout" >Logout</a>';

} else {
    header('Location: index.php?page=login');
    exit();
}
