<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
                <h1>Create an Account</h1>
            </div>
            <form action="index.php?action=signup" method="POST" class="auth-form">

                <?php
                if (isset($_GET['error'])) {
                    $error = $_GET['error'];
                    $message = '';
                    if ($error == 'empty') {
                        $message = 'Please fill in all fields.';
                    } elseif ($error == 'already_exist') {
                        $message = 'An account with this email already exists.';
                    }
                    if ($message) {
                        echo '<p style="color: red; text-align: center; ">' . htmlspecialchars($message) . '</p>';
                    }
                }
                ?>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter your address" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" class="auth-select">
                        <option value="1">Buyer</option>
                        <option value="2">Supplier</option>
                        <!-- <option value="3">Admin</option> -->
                    </select>
                </div>
                <button type="submit" class="auth-btn">Sign Up</button>
            </form>
            <div class="auth-footer">
                <p>Already have an account? <a href="index.php?page=login">Sign In</a></p>
            </div>
        </div>
    </div>
</body>

</html>
