<?php
include_once __DIR__ . '/include/header.php';

// Handle Deletion
$msg = "";
$msg_type = "";

if(isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    // First get the image to delete from server
    $stmt_img = $conn->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt_img->execute([$delete_id]);
    $img_to_delete = $stmt_img->fetchColumn();
    
    // Delete from DB
    $delete_stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    if($delete_stmt->execute([$delete_id])) {
        // Delete image file if exists
        if(!empty($img_to_delete) && file_exists(dirname(__DIR__) . '/uploads/' . $img_to_delete)) {
            unlink(dirname(__DIR__) . '/uploads/' . $img_to_delete);
        }
        $msg = "Post deleted successfully!";
        $msg_type = "success";
    } else {
        $msg = "Failed to delete post.";
        $msg_type = "error";
    }
}

// Fetch all posts (or just user's posts if we want strict authorship, but for admin, usually they see all or their own)
// The original code listed "all posts" for admin. We'll list all posts.
try {
    $stmt = $conn->prepare("
        SELECT posts.*, categories.name AS category_name, users.name AS author_name 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.user_id = users.id
        WHERE posts.user_id = ?
        ORDER BY posts.date DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $posts = [];
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <div>
        <h1 class="page-title">Manage Posts</h1>
        <p style="color: var(--text-light);">View, edit, or delete published articles.</p>
    </div>
    <a href="add_post.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Post</a>
</div>

<?php if(!empty($msg)): ?>
    <div class="alert alert-<?= $msg_type == 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($posts) > 0): ?>
                <?php foreach($posts as $post): ?>
                <tr>
                    <td data-label="Image">
                        <?php if(!empty($post['image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" alt="Img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #E5E7EB; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #9CA3AF;"><i class="fa-regular fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td data-label="Title"><strong><?= htmlspecialchars(substr($post['title'], 0, 40)) ?><?= strlen($post['title']) > 40 ? '...' : '' ?></strong></td>
                    <td data-label="Category"><span class="badge badge-primary"><?= htmlspecialchars($post['category_name'] ?? 'None') ?></span></td>
                    <td data-label="Author"><?= htmlspecialchars($post['author_name'] ?? 'Unknown') ?></td>
                    <td data-label="Date"><?= date('M d, Y', strtotime($post['date'])) ?></td>
                    <td data-label="Actions">
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/single_post.php?id=<?= $post['id'] ?>" target="_blank" class="btn-sm" style="background:var(--bg-light); color:var(--text-dark); border:1px solid var(--border-color);" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn-sm btn-info" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?= $post['id'] ?>" class="btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        <i class="fa-solid fa-file-lines" style="font-size: 2.5rem; color: var(--text-light); margin-bottom: 15px; display: block;"></i>
                        <p>No posts found.</p>
                        <a href="add_post.php" class="btn btn-primary" style="margin-top: 10px;">Create your first post</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>