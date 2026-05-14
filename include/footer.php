<footer class="site-footer">
    <div class="container footer-wrap">
        <div class="footer-brand">
            <a href="<?= BASE_URL ?>/index.php" class="footer-logo">
                Inkspire<span>.</span>
            </a>
            <p class="footer-desc">
                Your premier destination for inspiring stories, expert tutorials, and insightful tech discussions. Join our community and explore a world of boundless creativity.
            </p>
        </div>
        
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>/index.php">Home Page</a></li>
                <li><a href="<?= BASE_URL ?>/blog.php">Our Articles</a></li>
                <li><a href="<?= BASE_URL ?>/about.php">About Inkspire</a></li>
                <li><a href="<?= BASE_URL ?>/contact.php">Contact Us</a></li>
            </ul>
        </div>
        
        <div class="footer-links">
            <h4>Legal & Support</h4>
            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Community Guidelines</a></li>
                <li><a href="#">Help Center</a></li>
            </ul>
        </div>
    </div>
    
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> Inkspire Blog Platform. All rights reserved.</p>
    </div>
</footer>

<script>
// Minimal JS for mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileBtn = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');
    
    if(mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
});
</script>

</body>
</html>
