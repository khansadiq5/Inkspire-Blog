<?php
include_once __DIR__ . '/include/header.php';

$msg = "";
$msg_type = "";
$user_id = $_SESSION['user_id'];

// Handle Profile Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $c_password = $_POST['c_password'];
    
    $update_name = false;
    
    if(empty($name) || empty($email)) {
        $msg = "Name and Email are required fields.";
        $msg_type = "error";
    } else {
        // Build base query
        $query = "UPDATE users SET name = ?, email = ?";
        $params = [$name, $email];
        
        // Handle password change if requested
        if(!empty($new_password)) {
            if(strlen($new_password) < 6) {
                $msg = "New password must be at least 6 characters.";
                $msg_type = "error";
            } elseif($new_password !== $c_password) {
                $msg = "Confirm password does not match.";
                $msg_type = "error";
            } else {
                $query .= ", password = ?";
                $params[] = password_hash($new_password, PASSWORD_DEFAULT);
                $update_name = true; // flag clear to proceed
            }
        } else {
            $update_name = true; // flag clear to proceed
        }
        
        // Handle image upload
        if($update_name && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            $file_type = $_FILES['profile_image']['type'];
            $file_size = $_FILES['profile_image']['size'];
            
            if(!in_array($file_type, $allowed_types)) {
                $msg = "Invalid file type. Only JPG, PNG, and WEBP are allowed.";
                $msg_type = "error";
                $update_name = false;
            } elseif($file_size > 3000000) { // 3MB limit
                $msg = "Image size should not exceed 3MB.";
                $msg_type = "error";
                $update_name = false;
            } else {
                // Fetch old image to delete
                $stmt_old = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
                $stmt_old->execute([$user_id]);
                $old_img = $stmt_old->fetchColumn();
                
                if(!empty($old_img)) {
                    $old_path = dirname(__DIR__) . '/assets/uploads/profile/' . $old_img;
                    if(file_exists($old_path)) unlink($old_path);
                }
                
                $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                $new_img_name = uniqid('profile_') . '.' . $ext;
                $target_path = dirname(__DIR__) . '/assets/uploads/profile/' . $new_img_name;
                
                if(move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_path)) {
                    $query .= ", profile_image = ?";
                    $params[] = $new_img_name;
                } else {
                    $msg = "Failed to upload image.";
                    $msg_type = "error";
                    $update_name = false;
                }
            }
        }
        
        // Execute Final Query
        if($update_name) {
            $query .= " WHERE id = ?";
            $params[] = $user_id;
            
            try {
                $stmt = $conn->prepare($query);
                if($stmt->execute($params)) {
                    $msg = "Profile updated successfully!";
                    $msg_type = "success";
                    // Update session data
                    $_SESSION['username'] = $name;
                    $_SESSION['email'] = $email;
                } else {
                    $msg = "Failed to update profile.";
                    $msg_type = "error";
                }
            } catch(PDOException $e) {
                // Check if email already exists
                if ($e->getCode() == 23000) {
                    $msg = "Email address is already in use by another account.";
                } else {
                    $msg = "Database Error: " . $e->getMessage();
                }
                $msg_type = "error";
            }
        }
    }
}

// Fetch current user data
$stmt = $conn->prepare("SELECT name, email, profile_image FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Admin Profile</h1>
        <p style="color: var(--text-light);">Update your personal information and credentials.</p>
    </div>
</div>

<?php if(!empty($msg)): ?>
    <div class="alert alert-<?= $msg_type == 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div style="background: var(--bg-white); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); max-width: 600px;">
    
    <div style="text-align: center; margin-bottom: 30px;">
        <?php if(!empty($user_data['profile_image'])): ?>
            <img src="<?= BASE_URL ?>/assets/uploads/profile/<?= htmlspecialchars($user_data['profile_image']) ?>" alt="Avatar" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); box-shadow: var(--shadow-sm);">
        <?php else: ?>
            <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: 800; margin: 0 auto; box-shadow: var(--shadow-sm);">
                <?= strtoupper(substr($user_data['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
    </div>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Profile Image <span style="font-weight:normal; color:var(--text-light); font-size:12px;">(Optional max 3MB)</span></label>
            <input type="file" name="profile_image" class="form-control" accept="image/jpeg, image/png, image/jpg, image/webp" style="padding: 9px 15px;">
        </div>

        <div class="form-group">
            <label class="form-label">Full Name <span style="color:red;">*</span></label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($user_data['name']) ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Email Address <span style="color:red;">*</span></label>
            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($user_data['email']) ?>">
        </div>
        
        <div style="margin: 30px 0; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <h3 style="font-size: 16px; margin-bottom: 15px;">Update Password <span style="font-weight:normal; color:var(--text-light); font-size:13px;">(Leave blank to keep current)</span></h3>
        </div>

        <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" placeholder="••••••••">
        </div>

        <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="c_password" class="form-control" placeholder="••••••••">
        </div>
        
        <div style="margin-top: 30px;">
            <button type="submit" name="update_profile" class="btn btn-primary" style="width: 100%">Save Profile Changes</button>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
