<?php

if (isset($_SESSION['email']) && isset($_SESSION['role']) && $_SESSION['role'] == 1) {
    echo '<h2>Buyer Dashboard</h2>';
    echo '<p>Welcome, ' . htmlspecialchars($_SESSION['name']) . '!</p>';

    echo '<a href="index.php?action=logout">Logout</a>';
} else {

    header('Location: index.php?page=login');
}
