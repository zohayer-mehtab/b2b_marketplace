<?php
if (!isset($product)) {
    die('Product not found.');
}

$image_path = (!empty($product['Image_path']) && file_exists($product['Image_path']))
    ? htmlspecialchars($product['Image_path'])
    : 'https://placehold.co/600x400/F1F5F9/111827?text=No+Image';
?>

<div class="product-details-container">
    <div class="product-details-card">
        <div class="product-image-gallery">
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['Title']); ?>"
                class="main-product-image">
        </div>
        <div class="product-info-section">
            <h1 class="product-title"><?php echo htmlspecialchars($product['Title']); ?></h1>
            <p class="product-supplier">By: <?php echo htmlspecialchars($product['SupplierName']); ?></p>
            <p class="product-price">$<?php echo htmlspecialchars(number_format($product['Price'], 2)); ?></p>

            <?php if ($product['Status'] === 'Stockout' || $product['Quantity'] == 0): ?>
                <div class="stockout-div">
                    Stock Out
                </div>
            <?php else: ?>
                <form action="index.php?action=add_to_quotation&product_id=<?php echo $product['ID']; ?>" method="POST">
                    <div class="quantity-selector">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo htmlspecialchars($product['Quantity']); ?>" class="quantity-input">
                    </div>
                    <button type="submit" class="quotation-btn-large">Get a Quotation</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div class="product-description-section">
        <h2>Description</h2>
        <p><?php echo nl2br(htmlspecialchars($product['Description'])); ?></p>
    </div>
</div>
