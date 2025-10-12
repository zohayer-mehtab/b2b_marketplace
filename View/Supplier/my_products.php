<?php
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] != 2) {
    header('Location: index.php?page=login');
    exit();
}
$currentPage = $_GET['page'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="dashboard-body">
    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <p class="logo">
                    b2b.
                    <span>marketplace</span>
                </p>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php?page=profile" class="<?= ($currentPage == 'profile') ? 'active' : '' ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg> Profile</a></li>
                    <li><a href="index.php?page=supplier_orders" class="<?= ($currentPage == 'supplier_orders') ? 'active' : '' ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-3z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg> Orders</a></li>
                    <li><a href="index.php?page=supplier_dashboard" class="<?= ($currentPage == 'supplier_dashboard') ? 'active' : '' ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                </path>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                            </svg> My Products</a></li>
                    <li><a href="index.php?page=add_product" class="<?= ($currentPage == 'add_product') ? 'active' : '' ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg> Add Product</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="index.php?action=logout" class="logout-btn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg> Logout</a>
            </div>
        </aside>

        <main class="dashboard-content">
            <header class="dashboard-header">
                <h1>My Products</h1>
                <div class="header-actions">
                     <a href="index.php?page=restock_products" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 2v6h6M21.5 22v-6h-6"/><path d="M22 11.5A10 10 0 0 0 3.2 7.2M2 12.5a10 10 0 0 0 18.8 4.2"/></svg>
                        Restock
                    </a>
                    <a href="index.php?page=add_product" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg> Add New Product
                    </a>
                </div>
            </header>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'product_removed'): ?>
                <p class="form-success-message inline-message">Product removed successfully!</p>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'delete_failed'): ?>
                <p class="form-error-message inline-message">Could not remove product. It may be associated with existing orders.</p>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'permission_denied'): ?>
                 <p class="form-error-message inline-message">Action denied. Product must be approved before it can be removed.</p>
            <?php endif; ?>

            <div class="content-wrapper">
                <div class="table-container">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>PRODUCT</th>
                                <th>CATEGORY</th>
                                <th>PRICE</th>
                                <th>QUANTITY</th>
                                <th>STATUS</th>
                                <th>APPROVAL STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)) : ?>
                                <?php foreach ($products as $product) :
                                    $image_path = (!empty($product['Image_path']) && file_exists($product['Image_path']))
                                        ? htmlspecialchars($product['Image_path'])
                                        : 'https://placehold.co/60x60/F1F5F9/111827?text=No+Img';
                                ?>
                                    <tr class="<?= $product['Status'] === 'Stockout' ? 'stockout-row' : '' ?>">
                                        <td>
                                            <div class="product-table-info">
                                                <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($product['Title']) ?>" class="product-table-image">
                                                <span><?= htmlspecialchars($product['Title']) ?></span>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($product['CategoryName'] ?? 'N/A') ?></td>
                                        <td>$<?= htmlspecialchars(number_format($product['Price'], 2)) ?></td>
                                        <td><?= htmlspecialchars($product['Quantity']) ?></td>
                                        <td>
                                            <span class="status status-<?= strtolower(htmlspecialchars($product['Status'])) ?>">
                                                <?= htmlspecialchars($product['Status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $approval_status_class = '';
                                            if ($product['ApprovalStatus'] == 'Approved') $approval_status_class = 'status-delivered';
                                            if ($product['ApprovalStatus'] == 'In review') $approval_status_class = 'status-pending';
                                            if ($product['ApprovalStatus'] == 'Declined') $approval_status_class = 'status-cancelled';
                                            ?>
                                            <span class="status <?= $approval_status_class ?>">
                                                <?= htmlspecialchars($product['ApprovalStatus']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($product['ApprovalStatus'] == 'Approved'): ?>
                                                <button class="btn-remove" data-product-id="<?= $product['ID'] ?>">Remove</button>
                                            <?php else: ?>
                                                <button class="btn-remove" disabled title="Product must be approved to be removed.">Remove</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="no-orders">You have not added any products yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="confirmationModal" class="modal-overlay">
        <div class="modal-content">
            <h2 id="modalTitle"></h2>
            <p id="modalText"></p>
            <div class="modal-actions">
                <button id="cancelButton" class="modal-btn modal-btn-cancel">Cancel</button>
                <button id="confirmAction" class="modal-btn modal-btn-confirm">Confirm</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>
