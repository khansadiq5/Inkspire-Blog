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
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])){
    $name = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];
    $user_type = 'user'; // default

    if(empty($name) || empty($email) || empty($password) || empty($c_password)){
        $error = "All fields are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters.";
    } elseif($password !== $c_password){
        $error = "Passwords do not match.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if($stmt->rowCount() > 0){
                $error = "Email already exists! Please login instead.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
                
                if($insert->execute([$name, $email, $hashed_password, $user_type])){
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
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
    <title>Register - Inkspire Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            padding: 40px 0;
        }
        .register-wrapper {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }
        /* Decorative background blobs */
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
            top: 10%;
            left: 10%;
        }
        .blob-2 {
            background: rgba(236, 72, 153, 0.3); /* Pink accent */
            width: 350px;
            height: 350px;
            bottom: 5%;
            right: 10%;
        }
        
        .register-card {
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
        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .register-header h2 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .register-header p {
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
        .alert-box {
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            text-align: center;
        }
        .alert-error {
            background:rgba(254,242,242,0.9); color:#991B1B; border:1px solid #FECACA;
        }
        .alert-success {
            background:rgba(236,253,245,0.9); color:#065F46; border:1px solid #A7F3D0;
        }
    </style>
</head>
<body>

<div class="blob-1"></div>
<div class="blob-2"></div>

<div class="register-wrapper">
    <div class="register-card">
        <div class="register-header">
            <h2>Create Account</h2>
            <p>Join us today</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="alert-box alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if(!empty($success)): ?>
            <div class="alert-box alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username" class="form-label">Full Name</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter your name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            
            <div class="form-group">
                <label for="c_password" class="form-label">Confirm Password</label>
                <input type="password" id="c_password" name="c_password" class="form-control" placeholder="Confrim password" required>
            </div>

            <button type="submit" name="register" class="btn-submit">Register</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="<?= BASE_URL ?>/login.php">Sign in</a>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/index.php" class="back-home">&larr; Back to Home</a>
</div>

</body>
</html>