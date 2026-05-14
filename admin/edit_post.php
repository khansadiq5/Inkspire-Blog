<?php
include_once __DIR__ . '/include/header.php';

$msg = "";
$msg_type = "";
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Security check: Only allow admin who created the post to edit it
if($post_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$post_id, $_SESSION['user_id']]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$post) {
        echo "<div style='padding:40px; text-align:center;'><h3>Post not found or you don't have permission!</h3><a href='my_post.php' class='btn btn-primary'>Back to Posts</a></div>";
        include_once __DIR__ . '/include/footer.php';
        exit();
    }
} else {
    header("Location: my_post.php");
    exit();
}

// Handle Form Submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $short_description = trim($_POST['short_description']);
    $description = trim($_POST['description']);
    $category_id = (int)$_POST['category'];
    $current_image = $post['image'];
    $image_name = $current_image;
    
    if(empty($title) || empty($short_description) || empty($description) || empty($category_id)) {
        $msg = "Please fill in all required fields.";
        $msg_type = "error";
    } else {
        $upload_ok = true;
        
        // Image Upload Handling
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            
            if(!in_array($file_type, $allowed_types)) {
                $msg = "Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.";
                $msg_type = "error";
                $upload_ok = false;
            } elseif($file_size > 5000000) {
                $msg = "Image size should not exceed 5MB.";
                $msg_type = "error";
                $upload_ok = false;
            } else {
                // Delete old image
                if(!empty($current_image) && file_exists(dirname(__DIR__) . '/uploads/' . $current_image)) {
                    unlink(dirname(__DIR__) . '/uploads/' . $current_image);
                }
                
                // Generate new filename
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = uniqid('post_') . '.' . $ext;
                $target_path = dirname(__DIR__) . '/uploads/' . $image_name;
                
                if(!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $msg = "Failed to upload new image.";
                    $msg_type = "error";
                    $upload_ok = false;
                    $image_name = $current_image; 
                }
            }
        }
        
        if($upload_ok) {
            try {
                $update_stmt = $conn->prepare("UPDATE posts SET title = ?, short_description = ?, content = ?, image = ?, category_id = ? WHERE id = ? AND user_id = ?");
                if($update_stmt->execute([$title, $short_description, $description, $image_name, $category_id, $post_id, $_SESSION['user_id']])) {
                    $msg = "Post updated successfully!";
                    $msg_type = "success";
                    
                    // Update local variable to show immediately
                    $post['title'] = $title;
                    $post['short_description'] = $short_description;
                    $post['content'] = $description;
                    $post['image'] = $image_name;
                    $post['category_id'] = $category_id;
                } else {
                    $msg = "Failed to update post.";
                    $msg_type = "error";
                }
            } catch(PDOException $e) {
                $msg = "Database error: " . $e->getMessage();
                $msg_type = "error";
            }
        }
    }
}

$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Edit Post</h1>
        <p style="color: var(--text-light);">Update your existing article.</p>
    </div>
    <a href="my_post.php" class="btn btn-outline">Back to Posts</a>
</div>

<?php if(!empty($msg)): ?>
    <div class="alert alert-<?= $msg_type == 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Post Title <span style="color:red;">*</span></label>
            <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($post['title']) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Short Description <span style="color:red;">*</span></label>
            <textarea name="short_description" class="form-control" required rows="3" placeholder="Brief summary for blog cards..."><?= htmlspecialchars($post['short_description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">Category <span style="color:red;">*</span></label>
            <select name="category" class="form-control" required>
                <option value="">Select Category</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Featured Image <span style="font-weight:normal; color:var(--text-light); font-size:12px;">(Leave blank to keep current)</span></label>
            <?php if(!empty($post['image'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" alt="Current Image" style="width: 150px; border-radius: 8px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*" style="padding: 9px 15px;">
        </div>
        
        <div class="form-group">
            <label class="form-label">Post Content <span style="color:red;">*</span></label>
            <textarea name="description" class="form-control" required rows="15"><?= htmlspecialchars($post['content']) ?></textarea>
        </div>
        
        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" name="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Post</button>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
