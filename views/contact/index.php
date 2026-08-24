<!-- views/contact/index.php -->
<?php $pageTitle = $meta['title'] ?? 'Contact Us'; ?>

<style>
/* Contact Page Custom Premium Styling */
.contact-section {
    padding: 100px 0;
    background-color: #fafbfc;
}

.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 70px;
    margin-bottom: 60px;
    align-items: start;
    max-width: 1140px;
    margin: 0 auto;
}

.contact-info {
    display: flex;
    flex-direction: column;
}

.contact-info h3 {
    font-size: 2.2rem;
    color: #1e293b;
    font-weight: 800;
    margin-bottom: 15px;
    font-family: 'Outfit', sans-serif;
}

.contact-info p {
    color: #64748b;
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 35px;
}

.contact-info ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.contact-info ul li {
    background: #ffffff;
    padding: 24px;
    border-radius: 16px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    transition: all 0.3s ease;
}

.contact-info ul li:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    border-color: #e2e8f0;
}

.contact-info ul li i {
    width: 50px;
    height: 50px;
    background-color: rgba(39, 174, 96, 0.08); /* brand primary alpha */
    color: #27ae60;
    border-radius: 14px;
    text-align: center;
    line-height: 50px;
    margin-right: 20px;
    font-size: 1.25rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.contact-info ul li:hover i {
    background-color: #27ae60;
    color: #ffffff;
}

.contact-info ul li span, .contact-info ul li a {
    font-size: 1.05rem;
    color: #334155;
    font-weight: 600;
    line-height: 1.5;
    word-break: break-word;
    text-align: left;
}

.contact-info ul li a {
    transition: color 0.3s ease;
}

.contact-info ul li a:hover {
    color: #27ae60;
}

/* Social links styling */
.contact-info .social-links {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.contact-info .social-links a {
    width: 44px;
    height: 44px;
    background: #ffffff;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
}

.contact-info .social-links a:hover {
    background-color: #27ae60;
    color: #ffffff;
    border-color: #27ae60;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(39, 174, 96, 0.2);
}

/* Form Wrapper styling */
.contact-form-wrapper {
    background: #ffffff;
    padding: 50px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.04);
    border: 1px solid #f1f5f9;
}

.contact-form-wrapper h3 {
    font-size: 2rem;
    color: #1e293b;
    font-weight: 800;
    margin-bottom: 30px;
    font-family: 'Outfit', sans-serif;
}

.contact-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    text-align: left;
}

.form-group label {
    font-size: 0.95rem;
    font-weight: 700;
    color: #475569;
}

.form-group input, .form-group textarea {
    padding: 14px 18px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-size: 1rem;
    color: #334155;
    background-color: #f8fafc;
    transition: all 0.3s ease;
    width: 100%;
}

.form-group input:focus, .form-group textarea:focus {
    outline: none;
    border-color: #27ae60;
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.1);
}

.contact-form-wrapper .btn-primary {
    padding: 14px 30px;
    font-size: 1.05rem;
    border-radius: 30px;
    font-weight: 700;
    background: #27ae60;
    color: #ffffff;
    border: none;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(39, 174, 96, 0.2);
    transition: all 0.3s ease;
    margin-top: 10px;
    align-self: flex-start;
}

.contact-form-wrapper .btn-primary:hover {
    background: #219653;
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(39, 174, 96, 0.3);
}

/* Map styling */
.google-map {
    margin-top: 60px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    height: 450px;
}

.google-map iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Responsiveness overrides */
@media (max-width: 991px) {
    .contact-layout {
        grid-template-columns: 1fr;
        gap: 50px;
    }
    
    .contact-form-wrapper {
        padding: 35px;
    }
    
    .contact-info h3, .contact-form-wrapper h3 {
        text-align: center;
    }
    
    .contact-info p {
        text-align: center;
    }
    
    .contact-info .social-links {
        justify-content: center;
    }
    
    .contact-form-wrapper .btn-primary {
        align-self: center;
    }
}
</style>

<?php
// Flash messages
$success = $success ?? null;
$error = $error ?? null;
$csrfToken = csrfToken();
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Reach out to us with any questions, feedback, or collaboration ideas.</p>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-section" data-aos="fade-up">
    <div class="container">
        <div class="contact-layout">
            <!-- Contact Details -->
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>Feel free to contact us through any of the following channels.</p>
                <ul>
                    <li>
                        <i class="fas fa-map-marker-alt"></i> 
                        <?= nl2br(htmlspecialchars($address)) ?>
                        <br>
                        <a href="https://maps.app.goo.gl/UXYy1EmDBwb5mgKs9" target="_blank" style="color:var(--primary); font-weight:600; margin-top:8px; display:inline-block; font-size:0.9rem;">
                            <i class="fas fa-directions"></i> Get Directions on Google Maps
                        </a>
                    </li>
                    <li><i class="fas fa-phone"></i> <?= htmlspecialchars($phone) ?></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></li>
                </ul>
                <!-- Social Icons (if needed) -->
                <?php
                $social = [
                    'facebook' => $settingModel->get('social_facebook'),
                    'twitter' => $settingModel->get('social_twitter'),
                    'instagram' => $settingModel->get('social_instagram'),
                    'youtube' => $settingModel->get('social_youtube'),
                    'linkedin' => $settingModel->get('social_linkedin')
                ];
                $hasSocial = array_filter($social);
                ?>
                <?php if ($hasSocial): ?>
                <div class="social-links">
                    <?php foreach ($social as $platform => $url): ?>
                        <?php if ($url): ?>
                            <a href="<?= htmlspecialchars($url) ?>" target="_blank"><i class="fab fa-<?= $platform ?>"></i></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h3>Send a Message</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="<?= BASE_URL ?>contact/submit" method="post" class="contact-form">
                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $csrfToken ?>">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" id="phone">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="google-map" data-aos="fade-up">
            <iframe src="<?= htmlspecialchars($mapUrl) ?>" allowfullscreen="" loading="lazy"></iframe>
            <div style="text-align:center; margin-top:15px;">
                <a href="https://maps.app.goo.gl/UXYy1EmDBwb5mgKs9" target="_blank" class="btn btn-outline" style="border-radius:30px; font-size:0.95rem; padding:10px 24px;">
                    <i class="fas fa-map-marked-alt" style="margin-right:8px;"></i> Open in Google Maps App
                </a>
            </div>
        </div>
    </div>
</section>
