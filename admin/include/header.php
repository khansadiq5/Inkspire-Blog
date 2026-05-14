<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__, 2) . '/include/config.php';
require_once dirname(__DIR__, 2) . '/include/connection.php';

// Check if user is logged in and is an admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

// Fetch admin profile image for header
$header_stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
$header_stmt->execute([$_SESSION['user_id']]);
$admin_img = $header_stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Inkspire</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #334155;
            --primary-hover: #1E293B;
            --secondary: #475569;
        }
        body {
            background-color: var(--bg-light);
            margin: 0;
            overflow-x: hidden;
        }
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .logo-name{
            margin-left: 50px;
        }
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--text-dark);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 995;
            transition: opacity 0.3s ease;
            opacity: 0;
        }
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .sidebar-brand {
            padding: 15px;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .sidebar-brand a {
            color: white;
        }
        .sidebar-nav {
            list-style: none;
            padding: 0 10px;
        }
        .sidebar-nav li {
            margin-bottom: 5px;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: rgba(255,255,255,0.7);
            border-radius: var(--radius);
            font-weight: 500;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: var(--primary);
            color: white;
        }
        .admin-header {
            background: var(--bg-white);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header-toggle {
            font-size: 1.25rem;
            cursor: pointer;
            color: var(--text-dark);
            display: none;
        }
        .header-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .admin-content {
            padding: 30px;
            flex: 1;
        }
        .page-header {
            margin-bottom: 30px;
        }
        .page-title {
            font-size: 1.8rem;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .table-responsive {
            overflow-x: auto;
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }
        .admin-table th, .admin-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .admin-table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .admin-table tr:last-child td {
            border-bottom: none;
        }
        .admin-table tr:hover {
            background: rgba(249, 250, 251, 0.5);
        }
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-primary { background: rgba(79, 70, 229, 0.1); color: var(--primary); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: #EF4444; }
        
        .action-btns {
            display: flex;
            gap: 10px;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 4px;
        }
        .btn-danger {
            background: #EF4444;
            color: white;
        }
        .btn-danger:hover {
            background: #DC2626;
        }
        .btn-info {
            background: #3B82F6;
            color: white;
        }
        .btn-info:hover {
            background: #2563EB;
        }

        .form-container {
            background: var(--bg-white);
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            max-width: 800px;
            width: 100%;
        }
        
        /* Mobile Logo in Header */
        .mobile-logo {
            display: none;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-left: 15px;
            text-decoration: none;
        }
        .mobile-logo span { color: var(--primary); }

        /* STRICT MOBILE REQUIREMENTS ONLY */
        @media (max-width: 768px) {
            /* Sidebar Toggle */
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .header-toggle { display: block; }
            
            /* 1. Navbar: Mobile logo, hide title, hide logout */
            .mobile-logo { display: block !important; }
            .header-page-title { display: none !important; }
            .header-user a[title="Logout"] { display: none !important; }
            .header-user { gap: 10px; }
            .admin-header { padding: 0 15px !important; }

            /* 2. Add New Post Button / Actions */
            .page-header { flex-direction: column !important; align-items: stretch !important; gap: 15px; }
            .page-header .btn { width: 100% !important; text-align: center; justify-content: center; }
            .action-btns { flex-wrap: wrap; gap: 5px; }

            /* 3. Table (My Posts Page) - Stacked Cards on Mobile */
            .admin-table thead {
                display: none;
            }
            .admin-table, .admin-table tbody, .admin-table tr, .admin-table td {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }
            .admin-table tr {
                margin-bottom: 15px;
                border: 1px solid var(--border-color);
                border-radius: var(--radius-lg);
                background: var(--bg-white);
                padding: 10px;
                box-shadow: var(--shadow-sm);
            }
            .admin-table td {
                text-align: right;
                padding: 10px 10px 10px 50% !important;
                position: relative;
                border-bottom: 1px solid var(--border-color);
                min-height: 40px;
                display: flex;
                justify-content: flex-end;
                align-items: center;
                white-space: normal !important;
                word-wrap: break-word !important;
            }
            .admin-table td:last-child {
                border-bottom: none;
            }
            .admin-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: 600;
                color: var(--text-light);
                font-size: 12px;
                text-transform: uppercase;
                top: 50%;
                transform: translateY(-50%);
            }
            .table-responsive {
                background: transparent;
                border: none;
                box-shadow: none;
            }

            /* 4. Dashboard Page (Mobile) - Single Column Stacked */
            .stats-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }

            /* 5. General Mobile Fixes */
            .form-container { width: 100% !important; padding: 15px !important; box-sizing: border-box; }
            .admin-content { padding: 15px !important; width: 100%; overflow-x: hidden; box-sizing: border-box; }
            
            form .btn[type="submit"], button[name="add_category"] {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="<?= BASE_URL ?>/index.php" class="logo-name">Inkspire</a>
        </div>
        <ul class="sidebar-nav">
            <?php $curr_page = basename($_SERVER['PHP_SELF']); ?>
            <li>
                <a href="index.php" class="<?= $curr_page == 'index.php' ? 'active' : '' ?>">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="my_post.php" class="<?= $curr_page == 'my_post.php' || $curr_page == 'edit_post.php' ? 'active' : '' ?>">
                    My Posts
                </a>
            </li>
            <li>
                <a href="add_post.php" class="<?= $curr_page == 'add_post.php' ? 'active' : '' ?>">
                    Add Post
                </a>
            </li>
            <li>
                <a href="add_category.php" class="<?= $curr_page == 'add_category.php' ? 'active' : '' ?>">
                    Categories
                </a>
            </li>
            <li>
                <a href="profile.php" class="<?= $curr_page == 'profile.php' ? 'active' : '' ?>">
                    My Profile
                </a>
            </li>
            <li style="margin-top: 30px;">
                <a href="<?= BASE_URL ?>/index.php" target="_blank">
                    View Site
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/logout.php" style="color: #EF4444;">
                    Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div class="header-left">
                <div class="header-toggle" id="sidebar-toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <a href="<?= BASE_URL ?>/index.php" class="mobile-logo">Ink<span>spire</span></a>
                <h2 class="page-title header-page-title" style="margin: 0;">Admin Dashboard</h2>
            </div>

            <div class="header-user" style="display: flex; align-items: center; gap: 15px;">
                <span class="user-name" style="font-weight: 500;">
                    Hi, <?= htmlspecialchars($_SESSION['username']) ?>
                </span>

                <?php if(!empty($admin_img)): ?>
                    <img src="<?= BASE_URL ?>/assets/uploads/profile/<?= htmlspecialchars($admin_img) ?>" 
                        style="width:35px; height:35px; border-radius:50%; object-fit:cover;">
                <?php else: ?>
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
            </div>

        </header>

        <div class="admin-content">
