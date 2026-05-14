<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inkspire Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        /* Navbar Styles */
        .navbar {
            background: var(--bg-white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            position: relative;
            padding: 0 20px;
        }

        /* LEFT - Logo */
        .nav-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CENTER - Links */
        .nav-links {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-dark);
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--primary);
        }

        /* RIGHT - Auth */
        .nav-auth {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-dark);
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        @media (max-width: 768px) {

            /* reset center alignment for mobile */
            .nav-links {
                position: static;
                transform: none;
                flex-direction: column;
                width: 100%;
                align-items: flex-start;
            }

            .nav-menu {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .navbar.active .nav-menu {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--bg-white);
                padding: 20px;
                box-shadow: var(--shadow-md);
                align-items: flex-start;
                gap: 15px;
            }

            .navbar.active .nav-links, 
            .navbar.active .nav-auth {
                display: flex;
                flex-direction: column;
                width: 100%;
                align-items: flex-start;
                gap: 15px;
            }

            .navbar.active .nav-auth {
                padding-top: 15px;
                border-top: 1px solid var(--border-color);
            }
        }
    </style>
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="<?= BASE_URL ?>/index.php" class="nav-logo">
            Inkspire
        </a>
        
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <div class="nav-menu">
            <div class="nav-links">
                <a href="<?= BASE_URL ?>/index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a>
                <a href="<?= BASE_URL ?>/blog.php" class="<?= basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'single_post.php' ? 'active' : '' ?>">Blog</a>
                <a href="<?= BASE_URL ?>/about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">About</a>
                <a href="<?= BASE_URL ?>/contact.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">Contact</a>
            </div>

            <div class="nav-auth">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/index.php" class="btn btn-primary" style="padding: 8px 15px; font-size: 14px;">Dashboard</a>
                    <?php endif; ?>
                    <span style="font-weight: 500; margin-right: 10px;">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="<?= BASE_URL ?>/logout.php" style="color: #EF4444;">Logout</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" style="font-weight: 500;">Login</a>
                    <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary" style="padding: 8px 15px; font-size: 14px;">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu').addEventListener('click', function() {
        document.getElementById('navbar').classList.toggle('active');
    });
</script>

<main style="min-height: calc(100vh - 140px);">