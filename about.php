<?php include_once __DIR__ . '/include/header.php'; ?>

<style>
.about-hero {
    background: linear-gradient(135deg, var(--primary), #a855f7);
    color: white;
    padding: 80px 0;
    text-align: center;
}
.about-title {
    font-size: 2.5rem;
    color: white;
    margin-bottom: 15px;
}
.about-content {
    max-width: 800px;
    margin: 60px auto;
    background: var(--bg-white);
    padding: 40px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    line-height: 1.8;
}
.about-content h2 {
    color: var(--primary);
    margin-top: 30px;
    margin-bottom: 15px;
}
.about-content p {
    margin-bottom: 20px;
    font-size: 1.1rem;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin-top: 40px;
    text-align: center;
}
.feature-box {
    padding: 30px;
    background: var(--bg-light);
    border-radius: var(--radius);
    transition: var(--transition);
}
.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}
.feature-icon {
    font-size: 2.5rem;
    color: var(--primary);
    margin-bottom: 15px;
}
</style>

<div class="about-hero">
    <div class="container">
        <h1 class="about-title">About Inkspire</h1>
        <p style="font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">Your trusted platform for discovering insightful articles and expressing your unique voice.</p>
    </div>
</div>

<div class="container">
    <div class="about-content">
        <h2>Our Mission</h2>
        <p>At Inkspire, our mission is to empower writers and thinkers from all walks of life to share their stories. We believe that everyone has a unique perspective that deserves to be heard. We strive to create a space that is inclusive, inspiring, and thought-provoking.</p>
        
        <h2>Who We Are</h2>
        <p>We are a community-driven platform built by passionate developers and designers who love reading as much as writing. Born out of a desire for a cleaner, more focused reading experience, Inkspire cuts through the noise of modern social media to deliver pure, uninterrupted content.</p>
        
        <div class="features-grid">
            <div class="feature-box">
                <i class="fa-solid fa-pen-nib feature-icon"></i>
                <h3>Write Freely</h3>
                <p style="font-size: 14px; margin-top: 10px;">A distraction-free editor to help your ideas flow.</p>
            </div>
            <div class="feature-box">
                <i class="fa-solid fa-globe feature-icon"></i>
                <h3>Global Reach</h3>
                <p style="font-size: 14px; margin-top: 10px;">Connect with an audience spanning across the world.</p>
            </div>
            <div class="feature-box">
                <i class="fa-solid fa-shield-halved feature-icon"></i>
                <h3>Secure Platform</h3>
                <p style="font-size: 14px; margin-top: 10px;">Your data and content are protected by industry standards.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
