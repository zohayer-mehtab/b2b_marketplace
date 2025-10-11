<<<<<<< Updated upstream=======<?php
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] != 3) {
    header('Location: index.php?page=login');
    exit();
}
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>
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
                    <?php $currentPage = $_GET['page'] ?? ''; ?>
                    <ul>
                        <li><a href="index.php?page=profile"
                                class="<?= ($currentPage == 'profile') ? 'active' : '' ?>"><svg
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg> Profile</a></li>
                        <li><a href="index.php?page=admin_dashboard"
                                class="<?= ($currentPage == 'admin_dashboard') ? 'active' : '' ?>"><svg width="256px"
                                    height="256px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#000000"
                                    stroke="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <title>i</title>
                                        <g id="Complete">
                                            <g id="user-add">
                                                <g>
                                                    <path d="M17,21V19a4,4,0,0,0-4-4H5a4,4,0,0,0-4,4v2" fill="none"
                                                        stroke="#000000" stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"></path>
                                                    <circle cx="9" cy="7" r="4" fill="none" stroke="#000000"
                                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                    </circle>
                                                    <line x1="17" y1="11" x2="23" y2="11" fill="none" stroke="#000000"
                                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                    </line>
                                                    <line x1="20" y1="8" x2="20" y2="14" fill="none" stroke="#000000"
                                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                    </line>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg> Users</a></li>
                        <li><a href="index.php?page=admin_products"
                                class="<?= ($currentPage == 'admin_products') ? 'active' : '' ?>"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                    </path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg> Products</a></li>
                        <li><a href="index.php?page=admin_categories"
                                class="<?= ($currentPage == 'admin_categories') ? 'active' : '' ?>"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                    <polyline points="13 2 13 9 20 9"></polyline>
                                </svg> Categories</a></li>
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
                    <h1>User Management</h1>
                </header>

                <div class="content-wrapper">
                    <div class="table-container">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>NAME</th>
                                    <th>E-MAIL</th>
                                    <th>PHONE</th>
                                    <th>ROLE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>#<?= htmlspecialchars($user['ID']) ?></td>
                                            <td><?= htmlspecialchars($user['Name']) ?></td>
                                            <td><?= htmlspecialchars($user['Email']) ?></td>
                                            <td><?= htmlspecialchars($user['Phone']) ?></td>
                                            <td>
                                                <?php
                                                switch ($user['role']) {
                                                    case 1:
                                                        echo 'Buyer';
                                                        break;
                                                    case 2:
                                                        echo 'Supplier';
                                                        break;
                                                    case 3:
                                                        echo 'Admin';
                                                        break;
                                                    default:
                                                        echo 'Unknown';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($user['ID'] != $_SESSION['id']): ?>

                                                    <button class="btn-remove" data-user-id="<?= $user['ID'] ?>">Remove</button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="no-orders">No users found.</td>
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
                <h2>Confirm Deletion</h2>
                <p>Are you sure you want to remove this user? This action cannot be undone.</p>
                <div class="modal-actions">
                    <button id="cancelButton" class="modal-btn modal-btn-cancel">Cancel</button>
                    <a id="confirmLink" href="#" class="modal-btn modal-btn-confirm">Remove</a>
                </div>
            </div>
        </div>

        <script src="script.js"></script>

    </body>

    </html>
    >>>>>>> Stashed changes