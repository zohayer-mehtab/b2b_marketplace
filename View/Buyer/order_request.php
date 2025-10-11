<?php
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header('Location: index.php?page=login');
    exit();
}

$quotation_cart = $_SESSION['quotation_cart'] ?? [];
$products = $quotation_cart['products'] ?? [];
$supplier_info = null;
if (!empty($products)) {
    $first_product_id = key($products);
    $supplier_info = getSupplierByProductId($first_product_id);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Request</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php?page=products">b2b.</a>
            <span>marketplace</span>
        </div>
        <div class="user-actions">
            <a href="index.php?page=products" class="sign-in-btn">Continue Shopping</a>
            <a href="index.php?action=logout" class="sign-in-btn">Logout</a>
        </div>
    </nav>

    <div class="order-container">
        <div class="order-form-wrapper">
            <div class="auth-header">
                <h1>Quotation Request</h1>
                <p>Review your items and send a message to the supplier.</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <p class="form-error-message"><?= htmlspecialchars($_GET['error']) ?></p>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <p class="form-success-message"><?= htmlspecialchars($_GET['success']) ?></p>
            <?php endif; ?>

            <?php if (!empty($products)): ?>
                <div class="supplier-info">
                    <h3>Supplier: <?= htmlspecialchars($supplier_info['Name'] ?? 'N/A') ?></h3>
                </div>
                <form action="index.php?action=place_order" method="POST" class="order-form">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product_id => $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product['Title']) ?></td>
                                    <td>$<?= htmlspecialchars($product['Price']) ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?= $product_id ?>]"
                                            value="<?= $product['quantity'] ?>" min="1" class="quantity-input" required>
                                    </td>
                                    <td>$<?= htmlspecialchars($product['Price'] * $product['quantity']) ?></td>
                                    <td><a href="index.php?action=remove_from_quotation&product_id=<?= $product_id ?>"
                                            class="remove-link">Remove</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="form-group">
                        <label for="message">Message to Supplier</label>
                        <textarea id="message" name="message" rows="5"
                            placeholder="Include any details, questions, or requirements for the supplier..."
                            required></textarea>
                    </div>

                    <button type="submit" class="auth-btn">Submit Quotation Request</button>
                </form>
            <?php else: ?>
                <p class="empty-cart-message">Your quotation cart is empty. <a href="index.php?page=products">Browse
                        products</a> to get started.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>