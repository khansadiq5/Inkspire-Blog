<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/connection.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($post_id > 0) {
    try {
        $stmt = $conn->prepare("
            SELECT posts.*, categories.name AS category_name, users.name AS author_name, users.profile_image AS author_image
            FROM posts 
            LEFT JOIN categories ON posts.category_id = categories.id
            LEFT JOIN users ON posts.user_id = users.id
            WHERE posts.id = ?
        ");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $post = false;
    }
} else {
    header("Location: " . BASE_URL . "/blog.php");
    exit();
}

include_once __DIR__ . '/include/header.php';
?>

<style>
/* Clean Reading Layout */
.article-header {
    max-width: 900px;
    margin: 60px auto 40px;
    text-align: center;
    padding: 0 20px;
}
.article-category {
    display: inline-block;
    padding: 8px 16px;
    background: rgba(79, 70, 229, 0.1);
    color: var(--primary);
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 20px;
}
.article-title {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.2;
    color: var(--text-dark);
    margin-bottom: 25px;
    letter-spacing: -1px;
}
.article-meta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    color: var(--text-light);
    font-size: 15px;
    font-weight: 500;
}
.article-author {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-dark);
}
.author-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
}
.article-hero-wrap {
    max-width: 1000px;
    margin: 0 auto 50px;
    padding: 0 20px;
}
.article-hero {
    width: 100%;
    height: auto;
    max-height: 600px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: var(--shadow-lg);
}
.article-content {
    max-width: 800px;
    margin: 0 auto 80px;
    padding: 0 20px;
    font-size: 1.15rem;
    line-height: 1.8;
    color: #374151;
}
.article-content p {
    margin-bottom: 25px;
}
.article-content h2, .article-content h3 {
    margin: 40px 0 20px;
    color: var(--text-dark);
}
.back-blog {
    display: flex;
    justify-content: center;
}
@media (max-width: 768px) {
    .article-title {
        font-size: 2.2rem;
    }
}
</style>

<?php if($post): ?>
    <article>
        <div class="article-header">
            <span class="article-category"><?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?></span>
            <h1 class="article-title"><?= htmlspecialchars($post['title']) ?></h1>
            <div class="article-meta">
                <div class="article-author">
                    <div class="author-avatar">
                        <?php if(!empty($post['author_image'])): ?>
                            <img src="<?= BASE_URL ?>/assets/uploads/profile/<?= htmlspecialchars($post['author_image']) ?>" alt="" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($post['author_name'] ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <?= htmlspecialchars($post['author_name'] ?? 'Unknown Author') ?>
                </div>
                <span>•</span>
                <time><?= date('F d, Y', strtotime($post['date'])) ?></time>
            </div>
        </div>
        
        <?php if(!empty($post['image'])): ?>
            <div class="article-hero-wrap">
                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" alt="" class="article-hero">
            </div>
        <?php endif; ?>
        
        <div class="article-content">
            <!-- nl2br used assuming content is plain text from textarea -->
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>
        <a href="<?= BASE_URL ?>/blog.php" class="back-blog">&larr; Back</a>
    </article>
<?php else: ?>
    <div style="text-align: center; padding: 100px 20px; max-width: 600px; margin: 0 auto;">
        <h2 style="font-size: 2rem; margin-bottom: 20px;">Article Not Found</h2>
        <p style="color: var(--text-light); margin-bottom: 30px; font-size: 1.1rem;">The strictly managed article you are looking for has either been moved or deleted.</p>
        <a href="<?= BASE_URL ?>/blog.php" class="btn btn-primary" style="padding: 14px 30px; border-radius: 30px;">Return to Articles</a>
    </div>
<?php endif; ?>

<?php include_once __DIR__ . '/include/footer.php'; ?>
