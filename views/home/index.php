<!-- views/home/index.php -->
<style>
/* About Home Section Overhaul */
.about-home {
    padding: 90px 0;
    background-color: #ffffff;
    overflow: hidden;
}

.about-home-flex {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 60px;
    align-items: center;
}

/* Left Column: Image Collage */
.about-image-column {
    position: relative;
    display: flex;
    justify-content: center;
}

.about-image-single {
    position: relative;
    width: 100%;
    max-width: 480px;
    height: 380px;
}

.about-single-img {
    width: 100%;
    height: 100%;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    object-fit: cover;
    transition: all 0.4s ease;
}

.about-single-img:hover {
    transform: translateY(-5px);
}

.collage-badge {
    position: absolute;
    bottom: 30px;
    left: -20px;
    background: var(--primary);
    color: #ffffff;
    padding: 15px 22px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(39, 174, 96, 0.3);
    z-index: 4;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: bounceSlow 3s infinite ease-in-out;
}

.collage-badge i {
    font-size: 1.8rem;
    color: #ffffff;
}

.collage-badge span {
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    line-height: 1.2;
}

/* Right Column: Text & Features */
.about-text-column {
    text-align: left;
}

.about-tag {
    font-family: 'Outfit', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--primary);
    letter-spacing: 2px;
    text-transform: uppercase;
    display: inline-block;
    margin-bottom: 12px;
}

.about-text-column h2 {
    font-size: 2.3rem;
    color: var(--dark);
    line-height: 1.3;
    margin-bottom: 20px;
}

.about-divider {
    width: 50px;
    height: 4px;
    background-color: var(--primary);
    margin-bottom: 25px;
    border-radius: 2px;
}

.about-desc {
    color: #475569;
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 30px;
    text-align: justify;
    font-weight: 400 !important;
}

.about-features {
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-bottom: 35px;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.feature-icon {
    font-size: 1.35rem;
    color: var(--primary);
    margin-top: 2px;
}

.feature-text strong {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    color: var(--dark);
    display: block;
    margin-bottom: 2px;
}

.feature-text p {
    color: #64748b;
    font-size: 0.92rem;
    line-height: 1.4;
    margin: 0 !important;
    font-weight: 400 !important;
}

.about-actions {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

.btn-phone-cta {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-phone-cta:hover {
    transform: translateY(-2px);
}

.btn-phone-cta i {
    font-size: 1.5rem;
    color: var(--primary);
    background: rgba(39, 174, 96, 0.08);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-phone-cta div {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.btn-phone-cta div span {
    font-size: 0.8rem;
    color: #7f8c8d;
    font-weight: 500;
}

.btn-phone-cta div strong {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    color: var(--dark);
}

/* Animations */
@keyframes bounceSlow {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-8px);
    }
}

/* Responsive adjustments */
@media (max-width: 991px) {
    .about-home {
        padding: 60px 0;
    }
    
    .about-home-flex {
        grid-template-columns: 1fr;
        gap: 50px;
    }
    
    .about-image-column {
        order: 2; /* Image below text on mobile for better flow */
    }
    
    .about-text-column h2 {
        font-size: 1.95rem;
    }
}

@media (max-width: 576px) {
    .about-image-collage {
        height: 320px;
    }
    
    .collage-badge {
        bottom: 20px;
        left: -10px;
        padding: 10px 16px;
    }
    
    .collage-badge i {
        font-size: 1.5rem;
    }
    
    .about-actions {
        gap: 20px;
    }
    
    .btn-phone-cta div strong {
        font-size: 1.05rem;
    }
}

/* Video Gallery Styles */
.gallery-videos-home {
    padding: 90px 0;
    background: #ffffff;
    border-top: 1px solid #eaeef6;
}

.video-section-header {
    text-align: center;
    margin-bottom: 55px;
}

.video-section-header h2 {
    font-size: 2.4rem;
    color: var(--dark);
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    margin-bottom: 15px;
}

.video-section-header .divider {
    width: 60px;
    height: 4px;
    background-color: var(--primary);
    margin: 0 auto 20px;
    border-radius: 2px;
}

.video-section-header p {
    color: var(--light-grey);
    font-size: 1.05rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.video-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
    gap: 40px;
    max-width: 1100px;
    margin: 0 auto;
}

.video-card {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    border: 1px solid #f0f2f7;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.video-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(39, 174, 96, 0.1);
    border-color: rgba(39, 174, 96, 0.2);
}

.video-player-wrapper {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    background-color: #0b0f19;
}

.video-player-wrapper video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.video-card-info {
    padding: 25px;
}

.video-card-info h3 {
    font-size: 1.35rem;
    color: var(--dark);
    margin-bottom: 12px;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
    display: flex;
    align-items: center;
    gap: 10px;
}

.video-card-info h3 i {
    color: var(--primary);
    font-size: 1.1rem;
}

.video-card-info p {
    color: var(--light-grey);
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0;
}

@media (max-width: 768px) {
    .gallery-videos-home {
        padding: 60px 0;
    }
    
    .video-section-header h2 {
        font-size: 1.95rem;
    }
    
    .video-grid {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 0 15px;
    }
}
</style>

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container">
        <?php foreach ($heroSlides as $slide): 
            $slideImg = BASE_URL . str_replace('.jpg', '.jpeg', $slide['image']);
        ?>
        <div class="slide" style="background-image: url('<?= $slideImg ?>'), url('<?= BASE_URL ?>uploads/gallary/img2.jpeg');">
            <div class="slide-content">
                <h1><?= htmlspecialchars($slide['title']) ?></h1>
                <p><?= htmlspecialchars($slide['subtitle']) ?></p>
                <a href="<?= htmlspecialchars($slide['cta_link']) ?>" class="btn btn-primary"><?= htmlspecialchars($slide['cta_text']) ?></a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="slider-controls">
        <button class="prev">❮</button>
        <button class="next">❯</button>
    </div>
</section>

<!-- About Section -->
<?php
$settingModelForPhone = new SettingModel();
$sitePhoneForAbout = $settingModelForPhone->get('site_phone') ?: '9939716915';
?>
<section class="about-home">
    <div class="container about-home-flex">
        <!-- Left Column: Single Image -->
        <div class="about-image-column">
            <div class="about-image-single">
                <img src="<?= BASE_URL ?>uploads/gallary/img15.jpeg" alt="Nav Jagran Center" class="about-single-img" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/gallary/img2.jpeg';">
                <div class="collage-badge">
                    <i class="fas fa-heartbeat"></i>
                    <span><strong>15+</strong> Years of Care</span>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Text & Features -->
        <div class="about-text-column">
            <span class="about-tag">WHO WE ARE</span>
            <h2>Leading De-Addiction & Rehabilitation Center</h2>
            <div class="about-divider"></div>
            
            <p class="about-desc"><?= nl2br(htmlspecialchars($aboutText)) ?></p>
            
            <div class="about-features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="feature-text">
                        <strong>Medically Supervised Detox</strong>
                        <p>Safe withdrawal management under clinical supervision.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="feature-text">
                        <strong>Psychiatric & CBT Therapy</strong>
                        <p>Cognitive Behavioral Therapy and regular psychiatric check-ups.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="feature-text">
                        <strong>Holistic Healing Programs</strong>
                        <p>Yoga, meditation, and fitness activities to heal the mind and body.</p>
                    </div>
                </div>
            </div>
            
            <div class="about-actions">
                <a href="<?= BASE_URL ?>about" class="btn btn-primary" style="border-radius: 30px;">Learn More About Us</a>
                <a href="tel:<?= $sitePhoneForAbout ?>" class="btn-phone-cta">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <span>Emergency Helpline</span>
                        <strong>+91 <?= htmlspecialchars(substr($sitePhoneForAbout, 0, 5) . ' ' . substr($sitePhoneForAbout, 5)) ?></strong>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="services-home" data-aos="fade-up">
    <div class="container">
        <h2>Our Services</h2>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <?php if ($service['image']): ?>
                    <img src="<?= BASE_URL . $service['image'] ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="service-image">
                <?php endif; ?>
                <div class="service-content">
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars(substr($service['description'], 0, 100)) ?>...</p>
                    <a href="<?= BASE_URL ?>services/<?= $service['slug'] ?>">Learn More →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="gallery-home" data-aos="fade-up">
    <div class="container">
        <h2>Our Gallery</h2>
        <div class="gallery-grid">
            <?php foreach ($latestImages as $image): 
                $imgPath = str_replace('.jpg', '.jpeg', $image['image_path']);
            ?>
            <a href="<?= BASE_URL . $imgPath ?>" data-lightbox="home-gallery">
                <img src="<?= BASE_URL . $imgPath ?>" alt="<?= htmlspecialchars($image['title'] ?? '') ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/gallary/img2.jpeg';">
            </a>
            <?php endforeach; ?>
        </div>
        <a href="<?= BASE_URL ?>gallery" class="btn btn-outline">View All</a>
    </div>
</section>

<!-- Video Highlights Section -->
<section class="gallery-videos-home" data-aos="fade-up">
    <div class="container">
        <div class="video-section-header">
            <h2>Video Highlights</h2>
            <div class="divider"></div>
            <p>Watch glimpses of our wellness exercises, group counseling, and patient progress sessions.</p>
        </div>
        
        <div class="video-grid">
            <!-- Video 6 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img11.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video6.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Therapeutic Counseling & Care</h3>
                    <p>Watch our counselors working individually with residents to support their psychological healing and emotional recovery.</p>
                </div>
            </div>

            <!-- Video 7 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img12.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video7.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Wellness & Meditation Progress</h3>
                    <p>A summary of patient progress sessions focusing on physical health, meditation, and holistic recovery routines.</p>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 45px;">
            <a href="<?= BASE_URL ?>gallery" class="btn btn-outline">View All Videos</a>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="stats-home" data-aos="fade-up">
    <div class="container">
        <?php foreach ($statistics as $key => $value): ?>
        <div class="stat-item">
            <span class="stat-number" data-count="<?= $value ?>">0</span>
            <p><?= ucwords(str_replace('_', ' ', $key)) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-home" data-aos="fade-up">
    <div class="container">
        <h2>What People Say</h2>
        <div class="testimonial-slider">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="testimonial-item">
                <img src="<?= BASE_URL . $testimonial['image'] ?>" alt="<?= htmlspecialchars($testimonial['name']) ?>">
                <blockquote>“<?= htmlspecialchars($testimonial['text']) ?>”</blockquote>
                <cite><?= htmlspecialchars($testimonial['name']) ?> – <?= htmlspecialchars($testimonial['role']) ?></cite>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- Latest Blogs -->
<section class="blog-home" data-aos="fade-up">
    <div class="container">
        <h2>Latest News</h2>
        <div class="blog-grid">
            <?php foreach ($latestBlogs as $blog): ?>
            <div class="blog-card">
                <img src="<?= BASE_URL . $blog['featured_image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
                <div class="blog-content">
                    <h3><a href="<?= BASE_URL ?>blog/<?= $blog['slug'] ?>"><?= htmlspecialchars($blog['title']) ?></a></h3>
                    <p><?= htmlspecialchars(substr($blog['excerpt'] ?? '', 0, 120)) ?>...</p>
                    <span class="blog-date"><?= date('M d, Y', strtotime($blog['created_at'])) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="<?= BASE_URL ?>blog" class="btn btn-outline">View All</a>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-home" data-aos="fade-up">
    <div class="container">
        <h2>Join Our Mission</h2>
        <p>Get involved and make a difference in the community.</p>
        <a href="<?= BASE_URL ?>contact" class="btn btn-primary">Contact Us</a>
    </div>
</section>