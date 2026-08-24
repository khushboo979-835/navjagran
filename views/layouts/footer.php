<?php
// views/layouts/footer.php
require_once __DIR__ . '/../../models/SettingModel.php';
$settingModel = new SettingModel();

// Get settings
$siteName = $settingModel->get('site_name') ?: 'Nav Jagran Foundation';
$siteLogo = $settingModel->get('site_logo') ?: 'assets/images/logo.png';
$sitePhone = $settingModel->get('site_phone') ?: '9939716915';
$siteEmail = $settingModel->get('site_email') ?: 'navjagranfoundationsoical@gmail.com';
$siteAddress = $settingModel->get('site_address') ?: 'Flat -221, Near Nidan Seva Sadan, 8th Milestone, Kanke - Ormanjhi Road, Boreya, Ranchi, Jharkhand, 834006';
$footerCopyright = $settingModel->get('footer_copyright') ?: '© ' . date('Y') . ' Nav Jagran Foundation. All Rights Reserved.';
$footerAbout = $settingModel->get('footer_about') ?: 'Nav Jagran Foundation is a non-profit organization dedicated to social welfare, education, and community development.';
$socialFb = $settingModel->get('social_facebook') ?: 'https://www.facebook.com/profile.php?id=61587472048448';
$socialTw = $settingModel->get('social_twitter') ?: '#';
$socialInsta = $settingModel->get('social_instagram') ?: 'https://www.instagram.com/navjagranfoundation/';
$socialYt = $settingModel->get('social_youtube') ?: '#';
$socialLinkedin = $settingModel->get('social_linkedin') ?: '#';
?>
<footer class="main-footer">
    <div class="container footer-grid">
        <!-- Col 1: About -->
        <div class="footer-widget footer-about">
            <img src="<?= BASE_URL . $siteLogo ?>" alt="<?= htmlspecialchars($siteName) ?>" class="footer-logo">
            <p><?= htmlspecialchars($footerAbout) ?></p>
            <div class="footer-social">
                <a href="<?= htmlspecialchars($socialFb) ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="<?= htmlspecialchars($socialTw) ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="<?= htmlspecialchars($socialInsta) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="<?= htmlspecialchars($socialLinkedin) ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                <a href="<?= htmlspecialchars($socialYt) ?>" target="_blank"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Col 2: Our Center -->
        <div class="footer-widget footer-links">
            <h3>Our Center</h3>
            <ul>
                <li><a href="<?= BASE_URL ?>about#who-we-are"><i class="fas fa-chevron-right"></i> Who We Are</a></li>
                <li><a href="<?= BASE_URL ?>about#founder-message"><i class="fas fa-chevron-right"></i> Founder's Message</a></li>
                <li><a href="<?= BASE_URL ?>about#mission-vision"><i class="fas fa-chevron-right"></i> Mission & Vision</a></li>
                <li><a href="<?= BASE_URL ?>about#team"><i class="fas fa-chevron-right"></i> Our Team</a></li>
            </ul>
        </div>

        <!-- Col 3: Treatment & Care -->
        <div class="footer-widget footer-links">
            <h3>Treatment & Care</h3>
            <ul>
                <li><a href="<?= BASE_URL ?>services"><i class="fas fa-chevron-right"></i> Our Services</a></li>
                <li><a href="<?= BASE_URL ?>about#approach"><i class="fas fa-chevron-right"></i> Our Approach</a></li>
                <li><a href="<?= BASE_URL ?>facilities"><i class="fas fa-chevron-right"></i> Our Facilities</a></li>
                <li><a href="<?= BASE_URL ?>admission-enquiry"><i class="fas fa-chevron-right"></i> Admission Enquiry</a></li>
            </ul>
        </div>

        <!-- Col 4: Resources -->
        <div class="footer-widget footer-links">
            <h3>Resources</h3>
            <ul>
                <li><a href="<?= BASE_URL ?>success-stories"><i class="fas fa-chevron-right"></i> Success Stories</a></li>
                <li><a href="<?= BASE_URL ?>blog"><i class="fas fa-chevron-right"></i> Blog & News</a></li>
                <li><a href="<?= BASE_URL ?>gallery"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                <li><a href="<?= BASE_URL ?>our-program"><i class="fas fa-chevron-right"></i> Our Program</a></li>
                <li><a href="<?= BASE_URL ?>faqs"><i class="fas fa-chevron-right"></i> FAQs</a></li>
            </ul>
        </div>

        <!-- Col 5: Contact Info -->
        <div class="footer-widget footer-contact">
            <h3>Contact Us</h3>
            <ul>
                <li>
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= htmlspecialchars($siteAddress) ?></span>
                </li>
                <li>
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel:<?= $sitePhone ?>"><?= htmlspecialchars($sitePhone) ?></a>
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:<?= $siteEmail ?>"><?= htmlspecialchars($siteEmail) ?></a>
                </li>
            </ul>
            <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px;">
                <a href="<?= BASE_URL ?>donate" class="btn btn-primary btn-sm" style="display: inline-block; width: fit-content; border-radius: 20px; font-weight: 600; padding: 6px 16px; font-size: 0.88rem;">Donate Us</a>
                <a href="<?= BASE_URL ?>career" style="color: #bbb; text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: color 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#bbb'"><i class="fas fa-briefcase" style="margin-right: 6px; color: var(--primary);"></i> Career Opportunities</a>
            </div>
        </div>
    </div>
    
    <!-- Copyright bar -->
    <div class="footer-bottom">
        <div class="container bottom-flex">
            <p><?= htmlspecialchars($footerCopyright) ?></p>
            <div class="bottom-links">
                <a href="<?= BASE_URL ?>about">Privacy Policy</a>
                <a href="<?= BASE_URL ?>terms">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Contact Buttons (WhatsApp & Call) -->
<div class="floating-contact-wrapper">
    <a href="tel:<?= $sitePhone ?>" class="floating-btn call-btn" data-tooltip="Call Us">
        <i class="fas fa-phone-alt"></i>
    </a>
    <a href="https://wa.me/91<?= $sitePhone ?>" class="floating-btn whatsapp-btn" target="_blank" rel="noopener noreferrer" data-tooltip="WhatsApp Us">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>

<!-- Lightbox Modal container -->
<div id="simple-lightbox" class="lightbox-modal">
    <span class="lightbox-close">&times;</span>
    <img class="lightbox-content" id="lightbox-img">
    <div id="lightbox-caption"></div>
    <a class="lightbox-prev">&#10094;</a>
    <a class="lightbox-next">&#10095;</a>
</div>

<!-- Scripts -->
<script src="<?= BASE_URL ?>assets/js/main.js?v=1.3"></script>
</body>
</html>
