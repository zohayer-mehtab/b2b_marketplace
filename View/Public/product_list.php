<div class="category-filters">
    <?php
    $all_class = empty($categoryId) ? 'active' : '';
    echo '<a href="index.php?page=products" class="category-btn ' . $all_class . '">All</a>';

    if (!empty($categories)) {
        foreach ($categories as $category) {
            if (isset($category['Name']) && isset($category['ID'])) {
                $category_class = ($categoryId == $category['ID']) ? 'active' : '';
                $url = 'index.php?page=products&category=' . urlencode($category['ID']);
                echo '<a href="' . $url . '" class="category-btn ' . $category_class . '">' . htmlspecialchars($category['Name']) . '</a>';
            }
        }
    }
    ?>
</div>

<div class="product-grid">
    <?php
    if (!empty($products) && is_array($products)) {
        foreach ($products as $product) {
            if (isset($product['Title']) && isset($product['Description']) && isset($product['Price'])) {
<<<<<<< Updated upstream
=======
                $image_path = (!empty($product['Image_path']) && file_exists($product['Image_path']))
                    ? htmlspecialchars($product['Image_path'])
                    : 'https://placehold.co/400x300/F1F5F9/111827?text=No+Image';

>>>>>>> Stashed changes
                echo '<div class="product-card">';
                echo '<img src="https://placehold.co/400x300/F1F5F9/111827?text=Product+1" alt="Product 1">';
                echo '<div class="details">';
                echo '<h2>' . htmlspecialchars($product['Title']) . '</h2>';
                echo '<p class="description">' . htmlspecialchars($product['Description']) . '</p>';
<<<<<<< Updated upstream
                echo '<p class="price">' . htmlspecialchars($product['Price']) . '</p>';
=======
                echo '<div class="price-quote">';
                echo '<p class="price">৳ ' . htmlspecialchars($product['Price']) . '</p>';
                echo '<a href="index.php?page=product_details&id=' . $product['ID'] . '" class="quotation-btn">View Details</a>';
                echo '</div>';
>>>>>>> Stashed changes
                echo '</div>';
                echo '</div>';
            }
        }
    } else {
        echo '<p>No products found for this category.</p>';
    }
    ?>
</div>