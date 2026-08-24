<!-- views/home/events.php -->
<?php $pageTitle = $meta['title'] ?? 'Our Programs & Celebrations'; ?>

<style>
/* Page-specific premium styling */
.events-tabs-container {
    padding: 40px 0 20px 0;
    background-color: var(--bg-white);
    border-bottom: 1px solid #eaeef6;
    position: sticky;
    top: 80px; /* Adjust based on header height */
    z-index: 100;
}

.events-tabs-wrapper {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 12px 28px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    color: #475569;
    background-color: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    outline: none;
}

.tab-btn:hover {
    color: var(--primary);
    background-color: #f8fafc;
    border-color: rgba(39, 174, 96, 0.3);
    transform: translateY(-2px);
}

.tab-btn.active {
    color: #ffffff;
    background-color: var(--primary);
    border-color: var(--primary);
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.25);
}

.event-sections {
    padding: 60px 0 90px 0;
    background-color: var(--bg-creme);
}

.event-content-section {
    display: none;
    animation: fadeIn 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
}

.event-content-section.active {
    display: block;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.section-header-block {
    max-width: 800px;
    margin: 0 auto 50px auto;
    text-align: center;
}

.section-header-block h2 {
    font-size: 2.4rem;
    color: var(--dark);
    margin-bottom: 18px;
    position: relative;
    display: inline-block;
}

.section-header-block h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background-color: var(--primary);
    border-radius: 2px;
}

.section-header-block p {
    color: #475569;
    font-size: 1.1rem;
    line-height: 1.7;
    margin-top: 10px;
}

/* Event Gallery Styling */
.event-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.event-photo-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
    aspect-ratio: 4/3;
    background-color: #f1f5f9;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.event-photo-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.event-photo-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(39, 174, 96, 0.15);
    border-color: rgba(39, 174, 96, 0.3);
}

.event-photo-card:hover img {
    transform: scale(1.08);
}

.photo-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15, 23, 42, 0.7) 10%, rgba(15, 23, 42, 0.1) 80%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.event-photo-card:hover .photo-overlay {
    opacity: 1;
}

.photo-title {
    color: #ffffff;
    font-family: 'Outfit', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 5px;
    transform: translateY(10px);
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.event-photo-card:hover .photo-title {
    transform: translateY(0);
}

.zoom-indicator {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    font-size: 1.05rem;
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.3s ease;
}

.event-photo-card:hover .zoom-indicator {
    opacity: 1;
    transform: scale(1);
}

/* Upcoming Events Cards */
.upcoming-grid {
    display: flex;
    flex-direction: column;
    gap: 30px;
    max-width: 900px;
    margin: 0 auto;
}

.upcoming-card {
    background-color: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
    display: flex;
    transition: all 0.4s ease;
}

.upcoming-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 45px rgba(0,0,0,0.06);
    border-color: rgba(39, 174, 96, 0.2);
}

.upcoming-date-box {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
    color: #ffffff;
    padding: 30px 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    text-align: center;
}

.upcoming-date-day {
    font-size: 2.8rem;
    font-weight: 800;
    font-family: 'Outfit', sans-serif;
    line-height: 1;
}

.upcoming-date-month {
    font-size: 1.05rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-top: 5px;
    opacity: 0.9;
}

.upcoming-date-year {
    font-size: 0.85rem;
    font-weight: 500;
    opacity: 0.75;
    margin-top: 2px;
}

.upcoming-details {
    padding: 35px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.upcoming-meta {
    display: flex;
    gap: 20px;
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.upcoming-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.upcoming-meta span i {
    color: var(--primary);
}

.upcoming-title {
    font-size: 1.6rem;
    color: var(--dark);
    margin-bottom: 12px;
    font-weight: 700;
}

.upcoming-desc {
    color: #475569;
    line-height: 1.65;
    font-size: 0.98rem;
    margin-bottom: 25px;
}

.upcoming-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.upcoming-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #27ae60;
    background-color: rgba(39, 174, 96, 0.08);
    padding: 6px 14px;
    border-radius: 20px;
}

.upcoming-status-badge.highlight {
    color: var(--secondary);
    background-color: rgba(230, 126, 34, 0.08);
}

.upcoming-btn {
    padding: 10px 24px;
    font-size: 0.95rem;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 700;
    display: inline-block;
    transition: all 0.3s;
}

/* Responsive Overrides */
@media (max-width: 768px) {
    .events-tabs-container {
        top: 60px;
    }
    
    .section-header-block h2 {
        font-size: 1.95rem;
    }
    
    .upcoming-card {
        flex-direction: column;
    }
    
    .upcoming-date-box {
        padding: 20px;
        min-width: 100%;
        flex-direction: row;
        gap: 15px;
    }
    
    .upcoming-date-day {
        font-size: 2.2rem;
    }
    
    .upcoming-date-month {
        margin-top: 0;
        font-size: 1.1rem;
    }
    
    .upcoming-date-year {
        margin-top: 0;
        font-size: 1.1rem;
    }
    
    .upcoming-details {
        padding: 25px;
    }
    
    .upcoming-title {
        font-size: 1.35rem;
    }
}

/* Video grid inside programs/events tab */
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
</style>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Programs & Events</h1>
        <p>Celebrating milestones of recovery, organizing awareness drives, and fostering community support.</p>
    </div>
</section>

<!-- Stick Tabs Filter -->
<div class="events-tabs-container">
    <div class="container">
        <div class="events-tabs-wrapper">
            <button class="tab-btn active" onclick="switchTab('all', this)">All Programs</button>
            <button class="tab-btn" onclick="switchTab('birthday', this)">Birthday Celebrations</button>
            <button class="tab-btn" onclick="switchTab('foundation', this)">Foundation Day</button>
            <button class="tab-btn" onclick="switchTab('upcoming', this)">Upcoming Events</button>
            <button class="tab-btn" onclick="switchTab('videos', this)">Program Videos</button>
        </div>
    </div>
</div>

<!-- Event Content Section -->
<section class="event-sections">
    <div class="container">

        <!-- ==================== BIRTHDAY CELEBRATIONS SECTION ==================== -->
        <div id="birthday-section" class="event-content-section active" style="margin-bottom: 80px;">
            <div class="section-header-block">
                <h2>Birthday Celebrations</h2>
                <p>A birthday celebrated inside our center is not just an addition of a year; it represents a milestone of sobriety, a day of self-reflection, and a joyous celebration of starting a new life chapter surrounded by supportive peers and mentors.</p>
            </div>

            <?php if (!empty($birthdayImages)): ?>
                <div class="gallery-grid">
                    <?php foreach ($birthdayImages as $bImg): ?>
                        <a href="<?= BASE_URL . $bImg ?>" data-lightbox="gallery" data-title="Birthday Celebration at Nav Jagran Foundation">
                            <img src="<?= BASE_URL . $bImg ?>" alt="Birthday Celebration at Nav Jagran Foundation">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
                    <i class="fas fa-birthday-cake" style="font-size: 3rem; color: var(--light-grey); margin-bottom: 15px;"></i>
                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Celebration images will appear here shortly.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ==================== FOUNDATION DAY SECTION ==================== -->
        <div id="foundation-section" class="event-content-section active" style="margin-bottom: 80px; padding-top: 40px; border-top: 1px solid #e2e8f0;">
            <div class="section-header-block">
                <h2>Foundation Day Celebrations</h2>
                <p>Marking our journey of social service and de-addiction therapy. We celebrate our Foundation Day with formal gatherings, lighting ceremonies, motivational presentations, and by honoring the remarkable achievements of our staff and successfully rehabilitated residents.</p>
            </div>

            <?php if (!empty($foundationImages)): ?>
                <div class="gallery-grid">
                    <?php foreach ($foundationImages as $fImg): ?>
                        <a href="<?= BASE_URL . $fImg ?>" data-lightbox="gallery" data-title="Foundation Day Celebration at Nav Jagran Foundation">
                            <img src="<?= BASE_URL . $fImg ?>" alt="Foundation Day Celebration at Nav Jagran Foundation">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
                    <i class="fas fa-flag" style="font-size: 3rem; color: var(--light-grey); margin-bottom: 15px;"></i>
                    <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Foundation Day celebration images will appear here shortly.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ==================== UPCOMING EVENTS SECTION ==================== -->
        <div id="upcoming-section" class="event-content-section active" style="padding-top: 40px; border-top: 1px solid #e2e8f0;">
            <div class="section-header-block">
                <h2>Upcoming Events</h2>
                <p>Stay informed about our upcoming de-addiction awareness drives, free counseling workshops, and community rehabilitation meets. Join hands with us to promote healthier, addiction-free lives.</p>
            </div>

            <div class="upcoming-grid">
                
                <!-- Event 1 -->
                <div class="upcoming-card">
                    <div class="upcoming-date-box">
                        <span class="upcoming-date-day">26</span>
                        <span class="upcoming-date-month">Jun</span>
                        <span class="upcoming-date-year">2026</span>
                    </div>
                    <div class="upcoming-details">
                        <div>
                            <div class="upcoming-meta">
                                <span><i class="fas fa-clock"></i> 09:30 AM - 01:30 PM</span>
                                <span><i class="fas fa-map-marker-alt"></i> Nav Jagran Center, Ranchi</span>
                            </div>
                            <h3 class="upcoming-title">Anti-Drug Abuse Awareness Rally & Meet</h3>
                            <p class="upcoming-desc">Commemorating the International Day Against Drug Abuse. We are organizing a community awareness rally, expert psychiatrist talks, and open interactive panels to address early signs of chemical dependency and how families can seek support.</p>
                        </div>
                        <div class="upcoming-action">
                            <span class="upcoming-status-badge"><i class="fas fa-check-circle"></i> Public Invite</span>
                            <a href="<?= BASE_URL ?>contact" class="btn btn-primary upcoming-btn">Register / Contact</a>
                        </div>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="upcoming-card">
                    <div class="upcoming-date-box" style="background: linear-gradient(135deg, var(--secondary) 0%, #d35400 100%);">
                        <span class="upcoming-date-day">15</span>
                        <span class="upcoming-date-month">Aug</span>
                        <span class="upcoming-date-year">2026</span>
                    </div>
                    <div class="upcoming-details">
                        <div>
                            <div class="upcoming-meta">
                                <span><i class="fas fa-clock"></i> 10:00 AM - 04:00 PM</span>
                                <span><i class="fas fa-map-marker-alt"></i> Boreya Community Hall, Ranchi</span>
                            </div>
                            <h3 class="upcoming-title">Free Counseling & Mental Health Health-Camp</h3>
                            <p class="upcoming-desc">In celebration of Independence Day, our medical panel of experienced counselors and psychiatrists will offer free consultations, mental health screenings, and de-addiction advice to members of underprivileged families.</p>
                        </div>
                        <div class="upcoming-action">
                            <span class="upcoming-status-badge highlight"><i class="fas fa-star"></i> Free Medical Camp</span>
                            <a href="<?= BASE_URL ?>contact" class="btn btn-primary upcoming-btn" style="background: var(--secondary); box-shadow: 0 4px 15px rgba(230, 126, 34, 0.2);">Inquire Details</a>
                        </div>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="upcoming-card">
                    <div class="upcoming-date-box">
                        <span class="upcoming-date-day">02</span>
                        <span class="upcoming-date-month">Oct</span>
                        <span class="upcoming-date-year">2026</span>
                    </div>
                    <div class="upcoming-details">
                        <div>
                            <div class="upcoming-meta">
                                <span><i class="fas fa-clock"></i> 11:00 AM - 03:00 PM</span>
                                <span><i class="fas fa-map-marker-alt"></i> Nav Jagran Assembly Hall</span>
                            </div>
                            <h3 class="upcoming-title">Annual Recovery Reunion (Milan Samaroh)</h3>
                            <p class="upcoming-desc">Welcoming back our successfully rehabilitated alumni and their families for a day of sharing, mutual support, and inspiration. Alumni will share their post-rehab journeys and inspire current residents undergoing therapy.</p>
                        </div>
                        <div class="upcoming-action">
                            <span class="upcoming-status-badge"><i class="fas fa-users"></i> Alumni Special</span>
                            <a href="<?= BASE_URL ?>contact" class="btn btn-primary upcoming-btn">Request Invitation</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ==================== PROGRAM VIDEOS SECTION ==================== -->
        <div id="video-section" class="event-content-section active" style="padding-top: 40px; border-top: 1px solid #e2e8f0; margin-top: 60px;">
            <div class="section-header-block">
                <h2>Program Video Highlights</h2>
                <p>Watch video records of our therapy exercises, patient care discussions, and counseling activities designed to support complete rehabilitation.</p>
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
        </div>

    </div>
</section>

<script>
/**
 * Tab switcher function for event sections
 */
function switchTab(tabName, buttonEl) {
    // 1. Update active class on tab buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    buttonEl.classList.add('active');

    // 2. Show/hide sections
    const birthdaySec = document.getElementById('birthday-section');
    const foundationSec = document.getElementById('foundation-section');
    const upcomingSec = document.getElementById('upcoming-section');
    const videoSec = document.getElementById('video-section');

    if (tabName === 'all') {
        birthdaySec.style.display = 'block';
        foundationSec.style.display = 'block';
        upcomingSec.style.display = 'block';
        videoSec.style.display = 'block';
        
        // Remove individual line breaks/margins for unified look
        birthdaySec.style.borderBottom = '1px solid #e2e8f0';
        birthdaySec.style.paddingBottom = '60px';
        foundationSec.style.borderTop = 'none';
        foundationSec.style.paddingTop = '0';
        upcomingSec.style.borderTop = 'none';
        upcomingSec.style.paddingTop = '0';
        videoSec.style.borderTop = 'none';
        videoSec.style.paddingTop = '0';
    } else {
        // Reset section styling overrides
        birthdaySec.style.borderBottom = 'none';
        birthdaySec.style.paddingBottom = '0';
        foundationSec.style.borderTop = '1px solid #e2e8f0';
        foundationSec.style.paddingTop = '40px';
        upcomingSec.style.borderTop = '1px solid #e2e8f0';
        upcomingSec.style.paddingTop = '40px';
        videoSec.style.borderTop = '1px solid #e2e8f0';
        videoSec.style.paddingTop = '40px';

        // Hide all
        birthdaySec.style.display = 'none';
        foundationSec.style.display = 'none';
        upcomingSec.style.display = 'none';
        videoSec.style.display = 'none';

        // Show matching
        if (tabName === 'birthday') {
            birthdaySec.style.display = 'block';
        } else if (tabName === 'foundation') {
            foundationSec.style.display = 'block';
            foundationSec.style.borderTop = 'none';
            foundationSec.style.paddingTop = '0';
        } else if (tabName === 'upcoming') {
            upcomingSec.style.display = 'block';
            upcomingSec.style.borderTop = 'none';
            upcomingSec.style.paddingTop = '0';
        } else if (tabName === 'videos') {
            videoSec.style.display = 'block';
            videoSec.style.borderTop = 'none';
            videoSec.style.paddingTop = '0';
        }
    }
}

// Support deep linking to anchors (e.g. #birthday, #foundation-day, #upcoming, #videos) on page load
document.addEventListener('DOMContentLoaded', function() {
    const rawHash = window.location.hash;
    if (!rawHash) return;
    
    // Decode URI component (e.g. %20 -> space) and normalize: replace spaces/underscores with hyphens, lowercase it
    const hash = decodeURIComponent(rawHash).toLowerCase().trim().replace(/[\s_]+/g, '-');
    const tabButtons = document.querySelectorAll('.tab-btn');
    
    if (hash === '#birthday') {
        if (tabButtons[1]) tabButtons[1].click();
    } else if (hash === '#foundation-day' || hash === '#foundation') {
        if (tabButtons[2]) tabButtons[2].click();
    } else if (hash === '#upcoming') {
        if (tabButtons[3]) tabButtons[3].click();
    } else if (hash === '#videos' || hash === '#program-videos') {
        if (tabButtons[4]) tabButtons[4].click();
    }
});
</script>
