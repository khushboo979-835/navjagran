<!-- views/gallery/index.php -->
<?php $pageTitle = $meta['title'] ?? 'Gallery'; ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Our Gallery</h1>
        <p>See our work in action through photos from our events and programs.</p>
    </div>
</section>

<!-- Albums Grid -->
<section class="gallery-albums" data-aos="fade-up">
    <div class="container">
        <?php if (!empty($albums)): ?>
            <div class="albums-grid">
                <?php foreach ($albums as $album): ?>
                <div class="album-card">
                    <a href="<?= BASE_URL ?>gallery/<?= $album['slug'] ?>">
                        <?php if ($album['cover_image']): 
                            $coverImg = str_replace('.jpg', '.jpeg', $album['cover_image']);
                        ?>
                            <img src="<?= BASE_URL . $coverImg ?>" alt="<?= htmlspecialchars($album['name']) ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/gallary/img2.jpeg';">
                        <?php else: ?>
                            <div class="album-placeholder">
                                <i class="fas fa-images"></i>
                            </div>
                        <?php endif; ?>
                        <div class="album-info">
                            <h3><?= htmlspecialchars($album['name']) ?></h3>
                            <p><?= htmlspecialchars($album['description'] ?? '') ?></p>
                            <span class="view-link">View Album →</span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No albums available.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Custom Video Gallery Styles -->
<style>
.gallery-videos {
    padding: 90px 0;
    background: linear-gradient(to bottom, #ffffff, #fafbfe);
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
    .gallery-videos {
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

<!-- Video Gallery Section -->
<section class="gallery-videos" data-aos="fade-up">
    <div class="container">
        <div class="video-section-header">
            <h2>Video Gallery</h2>
            <div class="divider"></div>
            <p>Watch glimpses of our center's facilities, therapy sessions, and daily recovery routines.</p>
        </div>
        
        <div class="video-grid">
            <!-- Video 1 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img8.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Nav Jagran Foundation Tour</h3>
                    <p>A video tour showcasing our residential rehabilitation facilities, healing environment, and treatment programs.</p>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img2.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video2.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Inside Daily Activities & Care</h3>
                    <p>See a preview of our recreational activities, clinical observation process, counseling spaces, and patient care.</p>
                </div>
            </div>

            <!-- Video 3 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img5.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video3.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Recovery & Event Highlights</h3>
                    <p>Glimpses of patient recovery milestones, birthday celebrations, and group wellness sessions at our centre.</p>
                </div>
            </div>

            <!-- Video 4 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img9.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video4.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Therapy & Healing Sessions</h3>
                    <p>Therapeutic care sessions and counseling highlights guiding patients on their path to recovery.</p>
                </div>
            </div>

            <!-- Video 5 -->
            <div class="video-card">
                <div class="video-player-wrapper">
                    <video controls poster="<?= BASE_URL ?>uploads/gallary/img10.jpeg" preload="metadata">
                        <source src="<?= BASE_URL ?>uploads/gallary/video5.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-card-info">
                    <h3><i class="fas fa-play-circle"></i> Health & Counseling Activities</h3>
                    <p>Glimpses of health monitoring, fitness activities, and professional counseling sessions at our rehabilitation center.</p>
                </div>
            </div>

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
</section>