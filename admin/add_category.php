<?php
include_once __DIR__ . '/include/header.php';

$msg = "";
$msg_type = "";

// Handle Deletion
if(isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    // Check if category is used in posts (prevent deletion if used, or set to null, best is to restrict)
    $check_stmt = $conn->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
    $check_stmt->execute([$delete_id]);
    if($check_stmt->fetchColumn() > 0) {
        $msg = "Cannot delete category because it is being used by one or more posts.";
        $msg_type = "error";
    } else {
        $delete_stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        if($delete_stmt->execute([$delete_id])) {
            $msg = "Category deleted successfully!";
            $msg_type = "success";
        } else {
            $msg = "Failed to delete category.";
            $msg_type = "error";
        }
    }
}

// Handle Add Category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    
    if(empty($name)) {
        $msg = "Category name cannot be empty.";
        $msg_type = "error";
    } else {
        $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$name]);
        if($stmt->rowCount() > 0) {
            $msg = "Category already exists.";
            $msg_type = "error";
        } else {
            $insert = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            if($insert->execute([$name])) {
                $msg = "Category added successfully!";
                $msg_type = "success";
            } else {
                $msg = "Failed to add category.";
                $msg_type = "error";
            }
        }
    }
}

// Fetch all categories
$stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1 class="page-title">Manage Categories</h1>
    <p style="color: var(--text-light);">Add new categories or remove existing ones.</p>
</div>

<?php if(!empty($msg)): ?>
    <div class="alert alert-<?= $msg_type == 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div style="display: flex; gap: 30px; flex-wrap: wrap;">
    <!-- Add Category Form -->
    <div class="form-container" style="flex: 1; min-width: 300px; max-width: 100%; align-self: flex-start;">
        <h3 style="margin-bottom: 20px;">Add New Category</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Technology">
            </div>
            <button type="submit" name="add_category" class="btn btn-primary" style="width: 100%;">Save Category</button>
        </form>
    </div>

    <!-- Category List -->
    <div style="flex: 2; min-width: 300px;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th style="width: 100px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($categories) > 0): ?>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td data-label="Name"><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
                            <td data-label="Actions" style="text-align: center;">
                                <a href="?delete=<?= $cat['id'] ?>" class="btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 30px;">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>