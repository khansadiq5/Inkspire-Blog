<?php
include_once __DIR__ . '/include/header.php';

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if(empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all the fields.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } else {
        $success = "Thank you for reaching out! Your message has been sent successfully.";
    }
}
?>

<style>
.contact-header {
    background: var(--bg-white);
    padding: 60px 0;
    text-align: center;
    border-bottom: 1px solid var(--border-color);
}
.contact-title {
    font-size: 2.5rem;
    margin-bottom: 15px;
}
.contact-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 50px;
    margin: 60px 0;
}
.contact-info {
    flex: 1;
    min-width: 300px;
}
.contact-form-container {
    flex: 2;
    min-width: 300px;
    background: var(--bg-white);
    padding: 40px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}
.info-item {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}
.info-icon {
    width: 50px;
    height: 50px;
    background: rgba(79, 70, 229, 0.1);
    color: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}
.info-text h4 {
    margin-bottom: 5px;
}
.info-text p {
    color: var(--text-light);
    margin: 0;
}
</style>

<div class="contact-header">
    <div class="container">
        <h1 class="contact-title">Get in Touch</h1>
        <p style="font-size: 1.1rem; color: var(--text-light); max-width: 600px; margin: 0 auto;">Have a question, feedback, or just want to say hi? Fill out the form below and we'll get back to you as soon as possible.</p>
    </div>
</div>

<div class="container" style="max-width: 1000px;">
    <div class="contact-wrapper">
        <div class="contact-info">
            <h3 style="margin-bottom: 30px;">Contact Information</h3>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="info-text">
                    <h4>Our Office</h4>
                    <p>123 Gunjan,<br>Vapi-396191</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                <div class="info-text">
                    <h4>Email Us</h4>
                    <p>hello@inkspire.com<br>support@inkspire.com</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="info-text">
                    <h4>Call Us</h4>
                    <p>+91 1234567890<br>Mon-Fri, 9am - 5pm</p>
                </div>
            </div>
        </div>
        
        <div class="contact-form-container">
            <h3 style="margin-bottom: 25px;">Send a Message</h3>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="https://formspree.io/f/xjgrlgab">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="Enter your name">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" required placeholder="How can we help?">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" required placeholder="Your message here..." rows="5" style="resize: vertical;"></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/include/footer.php'; ?>
