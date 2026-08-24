<!-- views/about/index.php -->
<?php $pageTitle = $meta['title'] ?? 'About Us'; ?>

<style>
/* About Page Premium Enhancements */
.about-history {
    padding: 100px 0;
    background-color: #fafbfc;
}

.history-card {
    background-color: #ffffff;
    padding: 60px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
    border: 1px solid #f0f3f5;
    border-left: 5px solid #27ae60; /* Brand green */
    max-width: 960px;
    margin: 0 auto;
    position: relative;
}

.history-content .quote-icon {
    font-size: 4rem;
    color: rgba(39, 174, 96, 0.07);
    position: absolute;
    top: -35px;
    left: -20px;
    z-index: 1;
}

.history-content p {
    font-size: 1.18rem;
    line-height: 1.9;
    color: #475569;
    font-weight: 450;
    text-align: justify;
    position: relative;
    z-index: 2;
    margin: 0;
}

/* Mission & Vision */
.about-mission-vision {
    padding: 100px 0;
    background-color: #ffffff;
}

.mission-vision-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    max-width: 1100px;
    margin: 0 auto;
}

.mv-card {
    background-color: #ffffff;
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    border: 1px solid #f1f5f9;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.mv-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    border-color: #e2e8f0;
}

.mv-card .card-header {
    display: flex;
    align-items: center;
    margin-bottom: 25px;
    gap: 20px;
}

.mv-card .mv-icon {
    font-size: 2rem;
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}

.mission-card .mv-icon {
    color: #27ae60;
    background-color: rgba(39, 174, 96, 0.08);
}

.vision-card .mv-icon {
    color: #e67e22;
    background-color: rgba(230, 126, 34, 0.08);
}

.mv-card h3 {
    font-size: 1.65rem;
    color: #1e293b;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
}

.mv-card p {
    font-size: 1.08rem;
    line-height: 1.8;
    color: #64748b;
    text-align: justify;
}

/* Founder Section Custom Styling */
.founder-message-section {
    padding: 100px 0;
    background-color: #ffffff;
    position: relative;
    border-top: 1px solid #f1f5f9;
    border-bottom: 1px solid #f1f5f9;
}

.founder-grid {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 60px;
    align-items: start;
    max-width: 1140px;
    margin: 0 auto;
}

.founder-card {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
    border: 1px solid #f0f3f5;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.founder-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
}

.founder-img-wrapper {
    width: 100%;
    height: 340px; /* Square proportions to prevent cropping the top of the head shot */
    aspect-ratio: 1 / 1;
    background-color: #f8fafc;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.founder-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center; /* Align to the top of the image so the face is always clearly visible */
    position: relative;
    z-index: 2;
    transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.founder-card:hover .founder-img {
    transform: scale(1.04);
}

.founder-info {
    padding: 30px 24px;
    background: #ffffff;
    position: relative;
    z-index: 3;
}

.founder-info h3 {
    font-size: 1.6rem;
    color: #2c3e50;
    margin-bottom: 8px;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
}

.founder-title {
    font-size: 0.9rem;
    color: #27ae60; /* Brand Primary */
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 20px;
}

.founder-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
    border-top: 1px solid #f1f5f9;
    padding-top: 20px;
    text-align: left;
}

.founder-meta .meta-item {
    font-size: 0.9rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Inter', sans-serif;
}

.founder-meta .meta-item i {
    color: #e67e22; /* Brand Secondary */
    font-size: 1rem;
    width: 20px;
}

.founder-message-content {
    display: flex;
    flex-direction: column;
}

.founder-message-content .section-title {
    margin-bottom: 30px;
    text-align: left;
}

.founder-message-content .section-title .subtitle {
    display: block;
    font-size: 0.9rem;
    color: #e67e22; /* Brand Secondary */
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.founder-message-content .section-title h2 {
    font-size: 2.5rem;
    color: #2c3e50;
    font-weight: 800;
    margin: 0;
    line-height: 1.3;
    font-family: 'Outfit', sans-serif;
}

.title-line-left {
    width: 60px;
    height: 4px;
    background-color: #27ae60; /* Brand Primary */
    margin-top: 15px;
    border-radius: 2px;
}

.message-text p {
    font-size: 1.08rem;
    line-height: 1.85;
    color: #475569;
    margin-bottom: 20px;
    text-align: justify;
    font-family: 'Inter', sans-serif;
}

.message-text p.lead {
    font-size: 1.3rem;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.7;
    margin-bottom: 25px;
    text-align: left;
}

.founder-signature-block {
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #f1f5f9;
}

.founder-signature-block .regards {
    font-size: 1.05rem;
    color: #64748b;
    margin-bottom: 8px;
}

.founder-signature-block .sig-name {
    font-size: 1.5rem;
    font-family: 'Outfit', sans-serif;
    font-weight: 800;
    color: #27ae60; /* Brand Primary */
    margin-bottom: 4px;
}

.founder-signature-block .sig-title {
    font-size: 0.95rem;
    color: #64748b;
    font-weight: 500;
}

/* Core Values */
.about-core-values {
    padding: 100px 0;
    background-color: #fafbfc;
}

.values-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 35px;
    max-width: 1100px;
    margin: 0 auto;
}

.value-card {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    border-left: 5px solid #27ae60;
    gap: 20px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
}

.value-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
}

.value-card:nth-child(even) {
    border-left-color: #e67e22;
}

.value-card .check-icon {
    font-size: 1.6rem;
    margin-top: 3px;
}

.value-text h4 {
    font-size: 1.25rem;
    color: #1e293b;
    font-weight: 700;
    margin-bottom: 8px;
    font-family: 'Outfit', sans-serif;
}

.value-text p {
    font-size: 1rem;
    line-height: 1.65;
    color: #64748b;
}

/* Responsive Media Queries */
@media (max-width: 991px) {
    .mission-vision-grid, .values-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .founder-grid {
        grid-template-columns: 1fr;
        gap: 50px;
    }
    
    .founder-card {
        max-width: 380px;
        margin: 0 auto;
    }
    
    .founder-message-content .section-title {
        text-align: center;
    }
    
    .title-line-left {
        margin: 15px auto 0 auto;
    }
    
    .message-text p.lead {
        text-align: center;
    }
    
    .founder-signature-block {
        text-align: center;
    }
}

@media (max-width: 768px) {
    .history-card {
        padding: 40px 25px;
    }
    
    .mv-card {
        padding: 35px 25px;
    }
}

@media (max-width: 480px) {
    .about-history, .about-mission-vision, .about-core-values {
        padding: 70px 0;
    }
    
    .founder-message-section {
        padding: 60px 0;
    }
    
    .founder-message-content .section-title h2 {
        font-size: 2rem;
    }
    
    .founder-img-wrapper {
        height: auto;
    }
    
    .message-text p {
        font-size: 1rem;
        line-height: 1.75;
    }
}
</style>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>About Us</h1>
        <p>Know more about our journey, mission, and the people behind Nav Jagran Foundation.</p>
    </div>
</section>

<!-- History Section -->
<section class="about-history" id="who-we-are" data-aos="fade-up">
    <div class="container">
        <div class="section-title text-center">
            <h2>Our History</h2>
            <div class="title-line"></div>
        </div>
        <div class="history-card">
            <div class="history-content">
                <i class="fas fa-quote-left quote-icon"></i>
                <p><?= nl2br(htmlspecialchars($history)) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Founder's Message Section -->
<section class="founder-message-section" id="founder-message" data-aos="fade-up">
    <div class="container">
        <div class="founder-grid">
            <!-- Left: Founder Photo Card -->
            <div class="founder-card">
                <div class="founder-img-wrapper">
                    <img src="<?= BASE_URL ?>uploads/settings/Founder.png" alt="Rishi Kumar - Founder of Nav Jagran Foundation" class="founder-img">
                </div>
                <div class="founder-info">
                    <h3>Rishi Kumar</h3>
                    <p class="founder-title">Founder & Director</p>
                    <div class="founder-meta">
                        <span class="meta-item"><i class="fas fa-ship"></i> Ex-Merchant Navy (13 Years)</span>
                        <span class="meta-item"><i class="fas fa-users-cog"></i> 15+ Years Leadership</span>
                    </div>
                </div>
            </div>
            
            <!-- Right: Founder Message Content -->
            <div class="founder-message-content">
                <div class="section-title">
                    <span class="subtitle">MESSAGE FROM THE FOUNDER</span>
                    <h2>Healing, Dignity & Transformation</h2>
                    <div class="title-line-left"></div>
                </div>
                
                <div class="message-text">
                    <p class="lead">Welcome to Nav Jagran Foundation – De-Addiction & Rehabilitation Centre.</p>
                    
                    <p>I am Rishi Kumar, Founder of Nav Jagran Foundation. My professional journey began in the Merchant Navy, where I proudly served for 13 years. Over the years, I gained more than 15 years of overall leadership and team management experience, learning the values of discipline, accountability, resilience, and compassionate leadership.</p>
                    
                    <p>While professional success brought valuable experience, I realized that my true purpose was to serve people in a more meaningful way. This inspired me to establish Nav Jagran Foundation—a place where individuals struggling with addiction can find hope, healing, and a fresh start.</p>
                    
                    <p>At Nav Jagran Foundation, we believe that addiction is not the end of a person's story. With proper treatment, counselling, family support, and a structured recovery program, every individual has the potential to rebuild a healthy and fulfilling life.</p>
                    
                    <p>Our commitment is to provide a safe, respectful, and supportive environment where every resident is treated with dignity, compassion, and confidentiality. We work not only to help individuals recover from addiction but also to restore their confidence, strengthen family relationships, and prepare them for a successful return to society.</p>
                    
                    <p>My vision is to build an institution that becomes a symbol of trust, excellence, and hope for individuals and families seeking freedom from addiction.</p>
                    
                    <p>Thank you for believing in us and allowing us to be a part of your recovery journey. Together, let us create a future of health, dignity, and lasting transformation.</p>
                </div>
                
                <div class="founder-signature-block">
                    <p class="regards">With warm regards,</p>
                    <p class="sig-name">Rishi Kumar</p>
                    <p class="sig-title">Founder, Nav Jagran Foundation</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="about-mission-vision" id="mission-vision" data-aos="fade-up">
    <div class="container">
        <div class="mission-vision-grid">
            <div class="mv-card mission-card">
                <div class="card-header">
                    <i class="fas fa-bullseye mv-icon"></i>
                    <h3>Our Mission</h3>
                </div>
                <p><?= nl2br(htmlspecialchars($mission)) ?></p>
            </div>
            <div class="mv-card vision-card">
                <div class="card-header">
                    <i class="fas fa-eye mv-icon"></i>
                    <h3>Our Vision</h3>
                </div>
                <p><?= nl2br(htmlspecialchars($vision)) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="about-core-values" id="core-values" data-aos="fade-up">
    <div class="container">
        <div class="section-title text-center">
            <h2>Our Core Values</h2>
            <div class="title-line"></div>
        </div>
        <div class="values-grid">
            <?php foreach ($coreValues as $value): ?>
            <?php 
                // Separate value title and text if formatted as "Title: Description"
                $parts = explode(':', $value, 2);
                $valTitle = count($parts) > 1 ? trim($parts[0]) : 'Value';
                $valDesc = count($parts) > 1 ? trim($parts[1]) : trim($value);
            ?>
            <div class="value-card">
                <i class="fas fa-check-circle check-icon"></i>
                <div class="value-text">
                    <h4><?= htmlspecialchars($valTitle) ?></h4>
                    <p><?= htmlspecialchars($valDesc) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Team Section (if members exist) -->
<?php if (!empty($teamMembers)): ?>
<section class="about-team" id="team" data-aos="fade-up">
    <div class="container">
        <h2>Our Team</h2>
        <div class="team-grid">
            <?php foreach ($teamMembers as $member): ?>
            <div class="team-card">
                <img src="<?= BASE_URL . $member['image'] ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                <h3><?= htmlspecialchars($member['name']) ?></h3>
                <p class="role"><?= htmlspecialchars($member['role']) ?></p>
                <p class="bio"><?= htmlspecialchars($member['bio'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Our Approach Section -->
<section class="about-approach" id="approach" style="padding: 100px 0; background-color: #ffffff; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;" data-aos="fade-up">
    <div class="container">
        <div class="section-title text-center" style="margin-bottom: 50px;">
            <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 15px;">Our Treatment Approach</h2>
            <div class="title-line"></div>
            <p style="color: #64748b; font-size: 1.1rem; max-width: 700px; margin: 20px auto 0 auto; line-height: 1.7;">We combine medical, psychological, and holistic therapies to ensure comprehensive recovery from chemical dependency.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px; max-width: 1100px; margin: 0 auto;">
            <!-- Step 1 -->
            <div style="background: #faf9f6; padding: 35px 25px; border-radius: 16px; border: 1px solid #f0f3f5; text-align: center; position: relative;">
                <div style="width: 50px; height: 50px; background: var(--primary); color: #fff; font-size: 1.25rem; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">1</div>
                <h3 style="font-size: 1.25rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Medical Detox</h3>
                <p style="color: #64748b; font-size: 0.92rem; line-height: 1.6; margin: 0;">24/7 medically supervised detoxification to manage physical withdrawal symptoms safely and comfortably under clinical care.</p>
            </div>
            
            <!-- Step 2 -->
            <div style="background: #faf9f6; padding: 35px 25px; border-radius: 16px; border: 1px solid #f0f3f5; text-align: center; position: relative;">
                <div style="width: 50px; height: 50px; background: #e67e22; color: #fff; font-size: 1.25rem; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">2</div>
                <h3 style="font-size: 1.25rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Counseling</h3>
                <p style="color: #64748b; font-size: 0.92rem; line-height: 1.6; margin: 0;">Individual therapies (CBT, MET), family counseling, and daily group support to identify and heal the psychological triggers of addiction.</p>
            </div>
            
            <!-- Step 3 -->
            <div style="background: #faf9f6; padding: 35px 25px; border-radius: 16px; border: 1px solid #f0f3f5; text-align: center; position: relative;">
                <div style="width: 50px; height: 50px; background: var(--primary); color: #fff; font-size: 1.25rem; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">3</div>
                <h3 style="font-size: 1.25rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Holistic Health</h3>
                <p style="color: #64748b; font-size: 0.92rem; line-height: 1.6; margin: 0;">Daily yoga, meditation, physical exercise, and spiritual therapy to rebuild physical strength, reduce stress, and restore focus.</p>
            </div>
            
            <!-- Step 4 -->
            <div style="background: #faf9f6; padding: 35px 25px; border-radius: 16px; border: 1px solid #f0f3f5; text-align: center; position: relative;">
                <div style="width: 50px; height: 50px; background: #e67e22; color: #fff; font-size: 1.25rem; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">4</div>
                <h3 style="font-size: 1.25rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Aftercare</h3>
                <p style="color: #64748b; font-size: 0.92rem; line-height: 1.6; margin: 0;">Relapse prevention plans, follow-up counselors updates, and alumni support groups to support long-term, stable sobriety.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics (reuse from home) -->
<section class="stats-home" data-aos="fade-up">
    <div class="container">
        <?php if (!empty($statistics)): ?>
            <?php foreach ($statistics as $key => $value): ?>
            <div class="stat-item">
                <span class="stat-number" data-count="<?= $value ?>">0</span>
                <p><?= ucwords(str_replace('_', ' ', $key)) ?></p>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-home" data-aos="fade-up">
    <div class="container">
        <h2>Join Our Mission</h2>
        <p>Get in touch to learn more about our work or to partner with us.</p>
        <a href="<?= BASE_URL ?>contact" class="btn btn-primary">Contact Us</a>
    </div>
</section>