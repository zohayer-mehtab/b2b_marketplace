<?php

$product = getProducts();
echo '<h2>Product Listings</h2>';
echo '<p>Temporary</p>';

echo '<div class="product-list">';
if (!empty($products)) {
    foreach ($products as $product) {
        echo '<div class="product-item">';
        echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
        echo '<p>' . htmlspecialchars($product['description']) . '</p>';
        echo '</div>';
    }
} else {
    echo '<p>No products found.</p>';
}
echo '</div>';

?>