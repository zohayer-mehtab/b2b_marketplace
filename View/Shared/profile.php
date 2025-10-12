<?php
if (!isset($_SESSION['id'])) {
    header('Location: index.php?page=login');
    exit();
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="dashboard-body">

    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <?php if ($role == 1): ?>
                    <a href="index.php?page=products" class="logo">
                        b2b.
                        <span>marketplace</span>
                    </a>
                <?php else: ?>
                    <p class="logo">
                        b2b.
                        <span>marketplace</span>
                    </p>
                <?php endif; ?>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php?page=profile" class="active"><svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg> Profile</a>
                    </li>
                    <?php if ($role == 1): ?>
                        <li><a href="index.php?page=buyer_dashboard"><svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-3z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg> Orders</a></li>
                    <?php elseif ($role == 2): ?>
                        <li><a href="index.php?page=supplier_orders"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-3z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>Orders</a></li>
                        <li><a href="index.php?page=supplier_dashboard"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                    </path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>My Products</a></li>
                        <li><a href="index.php?page=add_product"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg> Add Product</a></li>
                    <?php elseif ($role == 3): ?>
                        <li><a href="index.php?page=admin_dashboard"><svg width="256px" height="256px" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg" fill="#000000" stroke="#000000">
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
                        <li><a href="index.php?page=admin_products"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                    </path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg> Products</a></li>
                        <li><a href="index.php?page=admin_categories"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                    <polyline points="13 2 13 9 20 9"></polyline>
                                </svg> Categories</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="index.php?action=logout" class="logout-btn"><svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg> Logout</a>
            </div>
        </aside>

        <main class="dashboard-content">
            <header class="dashboard-header">
                <h1>My Profile</h1>
            </header>

            <div class="content-wrapper">
                <div class="profile-form-container">
                    <form action="index.php?action=update_profile" method="POST" class="auth-form">

                        <?php if (isset($_GET['success'])): ?>
                            <p class="form-success-message">Profile updated successfully!</p>
                        <?php elseif (isset($_GET['error'])):
                            $error_message = 'Failed to update profile. Please try again.';
                            if ($_GET['error'] === 'wrong_password') {
                                $error_message = 'Incorrect current password. Please try again.';
                            } elseif ($_GET['error'] === 'empty') {
                                $error_message = 'Please fill in all required fields.';
                            }
                            ?>
                            <p class="form-error-message">
                                <?= htmlspecialchars($error_message) ?>
                            </p>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name"
                                value="<?= htmlspecialchars($user['Name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email"
                                value="<?= htmlspecialchars($user['Email'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone"
                                value="<?= htmlspecialchars($user['Phone'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address"
                                value="<?= htmlspecialchars($user['Address'] ?? '') ?>" required>
                        </div>

                        <hr class="form-divider">

                        <div class="form-group">
                            <label for="current_password">Current Password (required to make changes info or
                                password)</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>

                        <div class="form-group">
                            <label for="password">New Password (leave blank to keep current password)</label>
                            <input type="password" id="password" name="password">
                        </div>

                        <button type="submit" class="auth-btn">Update Profile</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

</body>

</html>