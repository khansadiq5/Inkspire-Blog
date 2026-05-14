<?php
include_once __DIR__ . '/include/header.php';

// Fetch statistics
try {
    $stmt_posts = $conn->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
    $stmt_posts->execute([$_SESSION['user_id']]);
    $total_posts = $stmt_posts->fetchColumn();

    $stmt_cats = $conn->query("SELECT COUNT(*) FROM categories");
    $total_categories = $stmt_cats->fetchColumn();

    $stmt_users = $conn->query("SELECT COUNT(*) FROM users");
    $total_users = $stmt_users->fetchColumn();

    // Fetch 5 recent posts
    $stmt_recent = $conn->prepare("
        SELECT posts.id, posts.title, posts.date, categories.name AS category_name 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id
        WHERE posts.user_id = ?
        ORDER BY posts.date DESC 
        LIMIT 5
    ");
    $stmt_recent->execute([$_SESSION['user_id']]);
    $recent_posts = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $total_posts = 0;
    $total_categories = 0;
    $total_users = 0;
    $recent_posts = [];
}
?>

<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
    <p style="color: var(--text-light);">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-bottom: 40px;
}
.stat-card {
    background: var(--bg-white);
    padding: 30px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: var(--transition);
}
.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    flex-shrink: 0;
}
.stat-info h3 {
    font-size: 2rem;
    margin: 0 0 5px 0;
    line-height: 1;
}
.stat-info p {
    margin: 0;
    color: var(--text-light);
    font-weight: 500;
}
.icon-posts { background: rgba(79, 70, 229, 0.1); color: var(--primary); }
.icon-cats { background: rgba(16, 185, 129, 0.1); color: #10B981; }
.icon-users { background: rgba(245, 158, 11, 0.1); color: #F59E0B; }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon icon-posts"><i class="fa-solid fa-file-lines"></i></div>
        <div class="stat-info">
            <h3><?= $total_posts ?></h3>
            <p>Total Posts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon icon-cats"><i class="fa-solid fa-tags"></i></div>
        <div class="stat-info">
            <h3><?= $total_categories ?></h3>
            <p>Categories</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon icon-users"><i class="fa-solid fa-users"></i></div>
        <div class="stat-info">
            <h3><?= $total_users ?></h3>
            <p>Registered Users</p>
        </div>
    </div>
</div>

<div class="table-responsive">
    <div style="padding: 20px 25px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 1.25rem;">Recent Posts</h3>
        <a href="my_post.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($recent_posts) > 0): ?>
                <?php foreach($recent_posts as $post): ?>
                <tr>
                    <td data-label="Title"><strong><?= htmlspecialchars(substr($post['title'], 0, 40)) ?><?= strlen($post['title']) > 40 ? '...' : '' ?></strong></td>
                    <td data-label="Category"><span class="badge badge-primary"><?= htmlspecialchars($post['category_name'] ?? 'None') ?></span></td>
                    <td data-label="Date"><?= date('M d, Y', strtotime($post['date'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px;">No posts created yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
