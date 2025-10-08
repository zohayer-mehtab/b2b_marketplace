<?php
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] != 2) {
    header('Location: index.php?page=login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php?page=supplier_dashboard">b2b.</a>
            <span>marketplace</span>
        </div>
        <div class="user-actions">
             <a href="index.php?page=supplier_dashboard" class="sign-in-btn">Dashboard</a>
            <a href="index.php?action=logout" class="sign-in-btn">Logout</a>
        </div>
    </nav>

    <div class="auth-container">
        <div class="auth-form-wrapper">
            <div class="auth-header">
                <h1>Add a New Product</h1>
                <p>Fill in the details below to list a new product.</p>
            </div>

            <?php
            if (isset($_GET['error'])) {
                $error = $_GET['error'];
                $message = '';
                if ($error == 'empty') {
                    $message = 'Please fill in all required fields.';
                } elseif ($error == 'upload_failed') {
                    $message = 'There was an error uploading the product image.';
                } elseif ($error == 'creation_failed') {
                     $message = 'Failed to add the product. Please try again.';
                }
                if ($message) {
                    echo '<p class="form-error-message">' . htmlspecialchars($message) . '</p>';
                }
            }
            if (isset($_GET['success'])) {
                 echo '<p class="form-success-message">Product added successfully!</p>';
            }
            ?>

            <form action="index.php?action=add_product" method="POST" class="auth-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Product Title</label>
                    <input type="text" id="title" name="title" placeholder="e.g., iPhone 17 Pro" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Enter product description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" id="price" name="price" placeholder="e.g., 1299.99" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" placeholder="e.g., 50" required>
                </div>
                 <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category_id" id="category" class="auth-select" required>
                        <option value="">Select a Category</option>
                        <?php
                            foreach ($categories as $category) {
                                echo '<option value="' . htmlspecialchars($category['ID']) . '">' . htmlspecialchars($category['Name']) . '</option>';
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="product_image">Product Image</label>
                    <input type="file" id="product_image" name="product_image" required>
                </div>

                <input type="hidden" name="status" value="Available">

                <button type="submit" class="auth-btn">Add Product</button>
            </form>
        </div>
    </div>
</body>
</html>

