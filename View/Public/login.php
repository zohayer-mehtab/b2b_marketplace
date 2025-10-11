<?php
<<<<<<< Updated upstream

echo '<h2>Login</h2>';

?>
=======
if (isset($_SESSION["email"]) && isset($_SESSION["role"])) {
    if ($_SESSION["role"] == 1) {
        header('Location: index.php?page=products');
        exit();
    } elseif ($_SESSION["role"] == 2) {
        header("Location: index.php?page=supplier_dashboard");
        exit();
    } else {
        header("Location: index.php?page=admin_dashboard");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - b2b Marketplace</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php?page=products">b2b.</a>
            <span>marketplace</span>
        </div>
    </nav>

    <div class="auth-container">
        <div class="auth-form-wrapper">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Please enter your details to sign in.</p>
            </div>

            <form action="index.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <?php
                if (isset($_GET['error']) && $_GET['error'] == 'invalid_info') {
                    echo '<p style="color: red; text-align: center; ">Invalid email or password.</p>';
                }
                ?>

                <button type="submit" name="submit" class="auth-btn">Sign In</button>
            </form>
            <div class="auth-footer">
                <p>Don't have an account? <a href="index.php?page=signup">Sign Up</a></p>
            </div>
        </div>
    </div>
</body>

</html>
>>>>>>> Stashed changes
