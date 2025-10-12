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
    <title>Supplier Dashboard - Orders</title>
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
                <h1>Customer Orders</h1>
            </header>

            <div class="content-wrapper">
                <div class="table-container">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>DATE</th>
                                <th>ORDER ID</th>
                                <th>BUYER</th>
                                <th>TOTAL</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)) : ?>
                                <?php foreach ($orders as $order) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars(date('d M, Y', strtotime($order['OrderDate']))) ?></td>
                                        <td>#<?= htmlspecialchars($order['ID']) ?></td>
                                        <td><?= htmlspecialchars($order['BuyerName']) ?></td>
                                        <td>$<?= htmlspecialchars(number_format($order['TotalAmount'], 2)) ?></td>
                                        <td>
                                            <span class="status status-<?= strtolower(htmlspecialchars($order['Status'])) ?>">
                                                <?= htmlspecialchars($order['Status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form class="update-status-form" action="index.php?action=update_order_status" method="POST" style="display: flex; gap: 10px;">
                                                <input type="hidden" name="order_id" value="<?= $order['ID'] ?>">
                                                <select name="status" class="status-select">
                                                    <option value="Pending" <?= $order['Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="Confirmed" <?= $order['Status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                    <option value="Shipped" <?= $order['Status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                                    <option value="Delivered" <?= $order['Status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                                    <option value="Cancelled" <?= $order['Status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="no-orders">No orders found.</td>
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
            <h2>Confirm Action</h2>
            <p>Are you sure?</p>
            <div class="modal-actions">
                <button id="cancelButton" class="modal-btn modal-btn-cancel">Cancel</button>
                <button id="confirmAction" class="modal-btn modal-btn-confirm">Confirm</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>

