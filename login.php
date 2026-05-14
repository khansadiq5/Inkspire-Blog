<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/connection.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'){
        header("Location: " . BASE_URL . "/admin/index.php");
    } else {
        header("Location: " . BASE_URL . "/index.php");
    }
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        $error = "Please fill in all fields.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if($user && password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_type'] = $user['user_type'];

                if($user['user_type'] === "admin"){
                    header("Location: " . BASE_URL . "/admin/index.php");
                } else {
                    header("Location: " . BASE_URL . "/index.php");
                }
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } catch(PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inkspire Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }
        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }
        .blob-1, .blob-2 {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
        }
        .blob-1 {
            background: rgba(79, 70, 229, 0.4);
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
        }
        .blob-2 {
            background: rgba(236, 72, 153, 0.3); 
            width: 250px;
            height: 250px;
            bottom: -50px;
            right: -50px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.6);
            position: relative;
            z-index: 10;
        }
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .login-header h2 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .login-header p {
            color: var(--text-light);
            font-size: 15px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
        }
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid rgba(229, 231, 235, 0.8);
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-dark);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            transform: translateY(-1px);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.25);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 12px rgba(79, 70, 229, 0.3);
        }
        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: var(--text-light);
        }
        .auth-footer a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }
        .auth-footer a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
            font-size: 14px;
            text-decoration: none;
            transition: color 0.2s ease;
            font-weight: 500;
            position: relative;
            z-index: 10;
        }
        .back-home:hover {
            color: var(--text-dark);
        }
    </style>
</head>
<body>

<div class="blob-1"></div>
<div class="blob-2"></div>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <h2>Welcome Back</h2>
            <p>Sign in to continue to Inkspire</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="alert alert-error" style="background:rgba(254,242,242,0.9); padding:14px; border-radius:12px; margin-bottom:24px; font-size:14px; text-align:center;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="btn-submit">Sign In</button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="<?= BASE_URL ?>/register.php">Create an account</a>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/index.php" class="back-home">&larr; Back to Home</a>
</div>

</body>
</html>