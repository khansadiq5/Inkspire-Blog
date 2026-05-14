<?php
include_once __DIR__ . '/include/header.php';

$msg = "";
$msg_type = "";

// Handle Form Submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $short_description = trim($_POST['short_description']);
    $description = trim($_POST['description']);
    $category_id = (int)$_POST['category'];
    $author_id = $_SESSION['user_id'];
    $date = date('Y-m-d');
    
    // Image Upload Handling
    $image_name = "";
    
    if(empty($title) || empty($short_description) || empty($description) || empty($category_id)) {
        $msg = "Please fill in all required fields.";
        $msg_type = "error";
    } else {
        $upload_ok = true;
        
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            
            if(!in_array($file_type, $allowed_types)) {
                $msg = "Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.";
                $msg_type = "error";
                $upload_ok = false;
            } elseif($file_size > 5000000) { // 5MB limit
                $msg = "Image size should not exceed 5MB.";
                $msg_type = "error";
                $upload_ok = false;
            } else {
                // Generate unique filename
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = uniqid('post_') . '.' . $ext;
                $target_path = dirname(__DIR__) . '/uploads/' . $image_name;
                
                if(!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $msg = "Failed to upload image.";
                    $msg_type = "error";
                    $upload_ok = false;
                }
            }
        }
        
        if($upload_ok) {
            try {
                $stmt = $conn->prepare("INSERT INTO posts (title, short_description, content, image, category_id, user_id, date) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if($stmt->execute([$title, $short_description, $description, $image_name, $category_id, $author_id, $date])) {
                    $msg = "Post created successfully!";
                    $msg_type = "success";
                    // Clear form variables
                    $title = "";
                    $short_description = "";
                    $description = "";
                } else {
                    $msg = "Failed to create post. Database error.";
                    $msg_type = "error";
                }
            } catch(PDOException $e) {
                $msg = "Database error: " . $e->getMessage();
                $msg_type = "error";
            }
        }
    }
}

// Fetch categories for dropdown
$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <div>
        <h1 class="page-title">Create New Post</h1>
        <p style="color: var(--text-light);">Publish a new article to the blog.</p>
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
            <input type="text" name="title" class="form-control" required placeholder="Enter compelling title..." value="<?= isset($title) ? htmlspecialchars($title) : '' ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Short Description <span style="color:red;">*</span></label>
            <textarea name="short_description" class="form-control" required rows="3" placeholder="Brief summary for blog cards..."><?= isset($short_description) ? htmlspecialchars($short_description) : '' ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">Category <span style="color:red;">*</span></label>
            <select name="category" class="form-control" required>
                <option value="">Select Category</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Featured Image <span style="font-weight:normal; color:var(--text-light); font-size:12px;">(Max 5MB)</span></label>
            <input type="file" name="image" class="form-control" accept="image/*" style="padding: 9px 15px;">
        </div>
        
        <div class="form-group">
            <label class="form-label">Post Content <span style="color:red;">*</span></label>
            <textarea name="description" class="form-control" required rows="15" placeholder="Write your post content here..."><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>
        </div>
        
        <div style="text-align: right; margin-top: 30px;">
            <button type="submit" name="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Publish Post</button>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
