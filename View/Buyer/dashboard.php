<<<<<<< Updated upstream=======<?php
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header('Location: index.php?page=login');
    exit();
}
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Buyer Dashboard</title>
        <link rel="stylesheet" href="styles.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    </head>

    <body class="dashboard-body">
        <div class="dashboard-container">
            <aside class="dashboard-sidebar">
                <div class="sidebar-header">
                    <a href="index.php?page=products" class="logo">
                        b2b.
                        <span>marketplace</span>
                    </a>
                </div>
                <nav class="sidebar-nav">
                    <ul>
                        <li><a href="index.php?page=profile"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg> Profile</a></li>
                        <li><a href="index.php?page=buyer_dashboard" class="active"><svg
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-3z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                                Orders</a></li>
                    </ul>
                </nav>
                <div class="sidebar-footer">
                    <a href="index.php?action=logout" class="logout-btn"><svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg> Logout</a>
                </div>
            </aside>

            <main class="dashboard-content">
                <header class="dashboard-header">
                    <h1>My Orders</h1>
                    <div class="header-actions">
                        <a href="index.php?page=products" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg> New Quotation
                        </a>
                    </div>
                </header>

                <div class="content-wrapper">
                    <div class="table-container">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>DATE</th>
                                    <th>ORDER ID</th>
                                    <th>SUPPLIER</th>
                                    <th>TOTAL</th>
                                    <th>STATUS</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($orders)): ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars(date('d M, Y', strtotime($order['OrderDate']))) ?>
                                            </td>
                                            <td>#
                                                <?= htmlspecialchars($order['ID']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($order['SupplierName']) ?>
                                            </td>
                                            <td>$
                                                <?= htmlspecialchars(number_format($order['TotalAmount'], 2)) ?>
                                            </td>
                                            <td>
                                                <span
                                                    class="status status-<?= strtolower(htmlspecialchars($order['Status'])) ?>">
                                                    <?= htmlspecialchars($order['Status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="no-orders">You have not placed any orders yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>

    </body>

    </html>
    >>>>>>> Stashed changes