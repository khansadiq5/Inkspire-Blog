<?php

require_once __DIR__ . '/include/connection.php';
include_once __DIR__ . '/include/header.php';

try {
    $stmt = $conn->prepare("
        SELECT posts.*, categories.name AS category_name, users.name AS author_name, users.profile_image AS author_image 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.user_id = users.id
        ORDER BY posts.date DESC 
        LIMIT 3
    ");
    $stmt->execute();
    $featured_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
   echo $e->getMessage();
   exit;
}
?>

<style>
.hero-section {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(168, 85, 247, 0.05));
    padding: 100px 0;
    text-align: center;
    border-bottom: 1px solid var(--border-color);
}
.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 20px;
    letter-spacing: -1px;
    line-height: 1.2;
}
.hero-tagline {
    font-size: 1.25rem;
    color: var(--text-light);
    max-width: 650px;
    margin: 0 auto 35px;
}
.hero-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.featured-section {
    padding: 80px 0;
}
.section-header {
    margin-bottom: 50px;
    text-align: center;
}
.section-title {
    font-size: 2.25rem;
    font-weight: 700;
    color: var(--text-dark);
}
.section-subtitle {
    color: var(--text-light);
    font-size: 1.1rem;
    margin-top: 10px;
}

.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 32px;
}
.blog-card {
    background: var(--bg-white);
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(229, 231, 235, 0.6);
}
/* .blog-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    transform: translateY(-4px);
} */
.blog-card-img-wrap {
    height: 240px;
    width: 100%;
    overflow: hidden;
    position: relative;
    background: #F3F4F6;
}
.blog-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.blog-card:hover .blog-card-img {
    transform: scale(1.04);
}
.blog-card-category-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: white;
    color: var(--primary);
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    letter-spacing: 0.5px;
}
.blog-card-body {
    padding: 24px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.blog-card-meta {
    font-size: 13px;
    color: var(--text-light);
    margin-bottom: 12px;
}
.blog-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 12px;
    line-height: 1.4;
    color: var(--text-dark);
}
.blog-card-title a {
    color: inherit;
    text-decoration: none;
}
.blog-card-title a:hover {
    color: var(--primary);
}
.blog-card-excerpt {
    font-size: 15px;
    color: var(--text-light);
    margin-bottom: 24px;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}
.blog-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid rgba(229, 231, 235, 0.6);
}
.blog-card-author {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: var(--text-dark);
    font-weight: 500;
}
.author-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 12px;
}
.read-more-link {
    font-size: 14px;
    font-weight: 600;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 5px;
}
.read-more-link:hover {
    color: var(--primary-hover);
}
.read-more-link svg {
    width: 16px;
    height: 16px;
    transition: transform 0.2s ease;
}
.read-more-link:hover svg {
    transform: translateX(4px);
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Discover, Read, <span style="color: var(--primary);">Inspire.</span></h1>
        <p class="hero-tagline">Welcome to Inkspire. A modern platform for sharing your thoughts, stories, and ideas with a vibrant community of readers.</p>
        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>/blog.php" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px; border-radius: 8px;">Explore Articles</a>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/register.php" class="btn" style="padding: 14px 32px; font-size: 16px; border-radius: 8px; background: white; color: var(--text-dark); border: 1px solid var(--border-color); font-weight: 600;">Join Now</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Articles</h2>
            <p class="section-subtitle">Catch up on our most recent publications.</p>
        </div>

        <?php if(count($featured_posts) > 0): ?>
            <div class="cards-grid">
                <?php foreach($featured_posts as $post): ?>
                    <div class="blog-card">
                        <div class="blog-card-img-wrap">
                            <span class="blog-card-category-badge"><?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?></span>
                            <?php if(!empty($post['image'])): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" alt="" class="blog-card-img">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #F3F4F6; color: #9CA3AF;">
                                    <span style="font-size:2rem; font-family:sans-serif;">No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="blog-card-body">
                            <div class="blog-card-meta">
                                <?= date('M d, Y', strtotime($post['date'])) ?>
                            </div>
                            
                            <h3 class="blog-card-title">
                                <a href="<?= BASE_URL ?>/single_post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a>
                            </h3>
                            
                            <p class="blog-card-excerpt">
                                <?= htmlspecialchars($post['short_description'] ?? '') ?>
                            </p>
                            
                            <div class="blog-card-footer">
                                <div class="blog-card-author">
                                    <div class="author-avatar">
                                        <?php if(!empty($post['author_image'])): ?>
                                            <img src="<?= BASE_URL ?>/assets/uploads/profile/<?= htmlspecialchars($post['author_image']) ?>" alt="" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                                        <?php else: ?>
                                            <?= strtoupper(substr($post['author_name'] ?? 'U', 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <?= htmlspecialchars($post['author_name'] ?? 'Unknown') ?>
                                </div>
                                <a href="<?= BASE_URL ?>/single_post.php?id=<?= $post['id'] ?>" class="read-more-link">
                                    Read 
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 50px;">
                <a href="<?= BASE_URL ?>/blog.php" class="btn btn-primary" style="padding: 12px 30px; border-radius: 8px;">View All Posts</a>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: var(--bg-white); border-radius: 16px; border: 1px dashed var(--border-color);">
                <p style="color: var(--text-light); font-size: 1.1rem;">No posts found. Check back later for new content!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include_once __DIR__ . '/include/footer.php'; ?>