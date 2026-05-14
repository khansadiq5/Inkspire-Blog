<?php
require_once __DIR__ . '/include/connection.php';
include_once __DIR__ . '/include/header.php';

// Pagination settings
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

try {
    // Base queries
    $whereConditions = ["1=1"];
    $params = [];
    
    if(!empty($search)){
        $whereConditions[] = "(posts.title LIKE ? OR posts.content LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if($category_id > 0){
        $whereConditions[] = "posts.category_id = ?";
        $params[] = $category_id;
    }
    
    $whereClause = implode(" AND ", $whereConditions);
    
    // Count total for pagination
    $stmt_count = $conn->prepare("SELECT COUNT(*) FROM posts WHERE $whereClause");
    $stmt_count->execute($params);
    $total_posts = $stmt_count->fetchColumn();
    $total_pages = ceil($total_posts / $limit);
    
    // Fetch posts
    $query = "
        SELECT posts.*, categories.name AS category_name, users.name AS author_name, users.profile_image AS author_image 
        FROM posts 
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.user_id = users.id
        WHERE $whereClause
        ORDER BY posts.date DESC 
        LIMIT $limit OFFSET $offset
    ";
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch categories for sidebar/filter
    $cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $posts = [];
    $categories = [];
    $total_pages = 0;
}
?>

<style>
.blog-header {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.03), rgba(168, 85, 247, 0.03));
    padding: 60px 0 40px;
    text-align: center;
    border-bottom: 1px solid rgba(229, 231, 235, 0.5);
}
.blog-title {
    font-size: 3rem;
    margin-bottom: 15px;
    font-weight: 800;
    color: var(--text-dark);
    letter-spacing: -1px;
}
.blog-controls {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 40px;
}

.search-form {
    position: relative;
    max-width: 400px;
    width: 100%;
}
.search-input {
    width: 100%;
    padding: 16px 24px;
    padding-right: 60px;
    border-radius: 50px;
    border: 1px solid var(--border-color);
    background: var(--bg-white);
    color: var(--text-dark);
    font-size: 15px;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
}
.search-input:focus {
    outline: none;
    background: var(--bg-white);
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1), 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
}
.search-btn {
    position: absolute;
    right: 8px;
    top: 8px;
    bottom: 8px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 50px;
    width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}
.search-btn:hover {
    background: var(--primary-hover);
    transform: scale(1.05);
}

.category-filter-ui {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.cat-badge {
    display: inline-block;
    padding: 10px 20px;
    background: var(--bg-white);
    color: var(--text-light);
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
}
.cat-badge:hover {
    background: #F3F4F6;
    color: var(--primary);
    border-color: rgba(79, 70, 229, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}
.cat-badge.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    box-shadow: 0 4px 6px -1px rgba(79,70,229,0.3);
}

.blog-content {
    padding: 60px 0;
}
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 40px;
}
.blog-card {
    background: var(--bg-white);
    border-radius: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(229, 231, 235, 0.6);
}
/* .blog-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    transform: translateY(-5px);
} */
.blog-card-img-wrap {
    height: 250px;
    width: 100%;
    overflow: hidden;
    position: relative;
    background: #F3F4F6;
}
.blog-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.blog-card:hover .blog-card-img {
    transform: scale(1.05);
}
.blog-card-category-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(4px);
    color: var(--primary);
    padding: 8px 16px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.blog-card-body {
    padding: 30px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.blog-card-meta {
    font-size: 13px;
    color: var(--text-light);
    margin-bottom: 15px;
    font-weight: 500;
}
.blog-card-title {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 15px;
    line-height: 1.3;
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
    font-size: 16px;
    color: var(--text-light);
    margin-bottom: 30px;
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
    padding-top: 20px;
    border-top: 1px solid rgba(229, 231, 235, 0.6);
}
.blog-card-author {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: var(--text-dark);
    font-weight: 600;
}
.author-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3);
}
.read-more-link {
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: rgba(79, 70, 229, 0.05);
    border-radius: 30px;
    transition: all 0.2s ease;
}
.read-more-link:hover {
    background: var(--primary);
    color: white;
}
.read-more-link svg {
    width: 16px;
    height: 16px;
    transition: transform 0.2s ease;
}
.read-more-link:hover svg {
    transform: translateX(4px);
}

/* Pagination Modern UI */
.pagination {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 60px;
}
.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: var(--bg-white);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    color: var(--text-dark);
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: var(--shadow-sm);
}
.page-link:hover, .page-link.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 15px -3px rgba(79,70,229,0.3);
}

@media (max-width: 768px) {
    .blog-controls {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<!-- Premium Header & Filters -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="blog-header">
    <div class="container">
        <h1 class="blog-title">
            <?php 
                if(!empty($search)) {
                    echo "Search Results";
                } elseif($category_id > 0) {
                    $cat_name = "Category";
                    foreach($categories as $c) {
                        if($c['id'] == $category_id) $cat_name = $c['name'];
                    }
                    echo htmlspecialchars($cat_name) . " Articles";
                } else {
                    echo "Inkspire Blog";
                }
            ?>
        </h1>
        <p style="color: var(--text-light); font-size:1.15rem; max-width: 600px; margin: 0 auto;">
            <?= (!empty($search)) ? "Showing results for '" . htmlspecialchars($search) . "'" : "Discover insights, tutorials, and stories from our expert authors." ?>
        </p>
        
        <div class="blog-controls">
            <!-- Full Width Pill Form -->
            <form action="" method="GET" class="search-form">
                <?php if($category_id > 0): ?>
                    <input type="hidden" name="category" value="<?= $category_id ?>">
                <?php endif; ?>
                <input type="text" name="search" class="search-input" placeholder="Search articles..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-btn" title="Search">
                    <i class="fa-solid fa-magnifying-glass" style="font-size: 1.1rem"></i>
                </button>
            </form>
        </div>
        
        <div class="blog-controls" style="margin-top: 25px;">
            <div class="category-filter-ui">
                <a href="<?= BASE_URL ?>/blog.php" class="cat-badge <?= ($category_id == 0) ? 'active' : '' ?>">All Topics</a>
                <?php foreach($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>/blog.php?category=<?= $cat['id'] ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?>" class="cat-badge <?= ($category_id == $cat['id']) ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="container blog-content">
    <?php if(count($posts) > 0): ?>
        <div class="cards-grid">
            <?php foreach($posts as $post): ?>
                <div class="blog-card">
                    <div class="blog-card-img-wrap">
                        <span class="blog-card-category-badge"><?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?></span>
                        <?php if(!empty($post['image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" alt="" class="blog-card-img">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #E5E7EB; color: #9CA3AF;">
                                <span style="font-size:2rem; font-family:sans-serif; font-weight:600;">No Image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="blog-card-body">
                        <div class="blog-card-meta">
                            <?= date('F d, Y', strtotime($post['date'])) ?>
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
                                <?= htmlspecialchars($post['author_name'] ?? 'Unknown Author') ?>
                            </div>
                            <a href="<?= BASE_URL ?>/single_post.php?id=<?= $post['id'] ?>" class="read-more-link">
                                Read Article
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php 
                    $query_string = "";
                    if(!empty($search)) $query_string .= "&search=" . urlencode($search);
                    if($category_id > 0) $query_string .= "&category=" . $category_id;
                ?>
                
                <?php if($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?><?= $query_string ?>" class="page-link">&laquo;</a>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?><?= $query_string ?>" class="page-link <?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                
                <?php if($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?><?= $query_string ?>" class="page-link">&raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <div style="text-align: center; padding: 100px 20px; background: var(--bg-white); border-radius: 20px; border: 1px dashed var(--border-color); box-shadow: var(--shadow-sm);">
            <div style="font-size: 3rem; margin-bottom: 20px;">🔍</div>
            <h3 style="margin-bottom: 15px; font-size:1.8rem; font-weight:700;">No articles found</h3>
            <p style="color: var(--text-light); font-size:1.15rem; max-width: 400px; margin: 0 auto;">We couldn't find any content matching your criteria. Try adjusting your search term or picking a different category.</p>
            <?php if(!empty($search) || $category_id > 0): ?>
                <a href="<?= BASE_URL ?>/blog.php" class="btn btn-primary" style="margin-top: 30px; border-radius:30px; padding:14px 28px; font-size: 16px;">Clear All Filters</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
