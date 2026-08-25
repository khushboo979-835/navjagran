<!-- views/home/facilities.php -->
<?php $pageTitle = $meta['title'] ?? 'Our Facilities'; ?>
<style>
.video-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}
.video-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.06);
    border-color: rgba(39, 174, 96, 0.2);
}
.video-wrapper {
    position: relative;
    aspect-ratio: 16/9;
    background: #000;
    overflow: hidden;
}
.video-wrapper video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
</style>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Our Facilities</h1>
        <p>A safe, clean, and highly secure environment designed to promote healing and self-transformation.</p>
    </div>
</section>
<!-- Facilities Section -->
<section class="facilities-section" style="padding: 80px 0; background: #faf9f6;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto 60px auto; text-align: center;">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px; color: var(--dark);">Designed for Healing & Comfort</h2>
            <p style="color: #64748b; font-size: 1.15rem; line-height: 1.7;">A structured recovery requires a peaceful environment away from daily distractions and substance triggers. Nav Jagran Rehabilitation Centre is equipped with premium facilities, ensuring clean living spaces and high safety protocols.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            
            <!-- Facility 1: Residential Setup -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img1.jpeg" alt="Residential Wards" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Hygienic Residential Setup</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Well-ventilated dormitories and rooms designed to meet patients' boarding needs. Both AC and non-AC options are available, ensuring clean beds, personal storage lockers, and daily laundry facilities.</p>
                </div>
            </div>

            <!-- Facility 2: Counseling Hall (img13) -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img13.jpeg" alt="Counselling Hall" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Individual Counseling Cabins</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Private, noise-free counseling spaces where residents attend one-on-one sessions, psychological assessments, cognitive behavioral therapy (CBT), and motivational counseling.</p>
                </div>
            </div>

            <!-- Facility 3: Class Room (img14) -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img14.jpeg" alt="Class Room & 12-Step Session" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">12-Step Recovery Classroom</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Dedicated classroom environment where residents study the 12 Traditions & 12 Steps of recovery, share daily reflections, and participate in guided peer-group discussions.</p>
                </div>
            </div>

            <!-- Facility 4: Doctor Checkup Station (img15) -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img15.jpeg" alt="Doctor Checkup & Consultation Desk" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Doctor & Psychiatric Check-up Desk</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Professional medical examination desk equipped with 24/7 CCTV surveillance where visiting doctors and psychiatrists conduct clinical evaluations, check-ups, and health monitoring.</p>
                </div>
            </div>

            <!-- Facility 5: Admission & Inquiry Desk (img16) -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img16.jpeg" alt="Admission & Inquiry Desk" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Admission & Inquiry Consultation</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Welcoming inquiry desk where parents, guardians, and incoming patients receive clear guidance regarding treatment packages, admission terms, and progress reports.</p>
                </div>
            </div>

            <!-- Facility 6: Input Class (img17) -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img17.jpeg" alt="Input Class Session" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Psychoeducation & Input Classes</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Interactive whiteboard lecture sessions focusing on relapse prevention triggers, emotional management, cognitive restructuring, and life skills training.</p>
                </div>
            </div>

            <!-- Facility 7: Yoga Lawn -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img4.jpeg" alt="Yoga Lawn" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Outdoor Fitness & Yoga Lawn</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Spacious, open-air grassy fields where residents practice guided yoga, meditation, deep-breathing exercises, and light morning physical workouts to restore physical health.</p>
                </div>
            </div>

            <!-- Facility 8: Hygienic Dining -->
            <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;">
                <div style="height: 220px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL ?>uploads/gallary/img6.jpeg" alt="Hygienic Dining Area" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 10px; font-weight: 700;">Hygienic Dining & Nutrition</h3>
                    <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem;">Clean dining area serving fresh, nutritious vegetarian and non-vegetarian meals prepared inside our hygienic kitchen. Our menus are planned to aid complete physical recovery.</p>
                </div>
            </div>
        </div>
        <!-- Video Tour Section -->
        <div style="margin-top: 70px; border-top: 1px solid #e2e8f0; padding-top: 60px;">
            <div style="max-width: 800px; margin: 0 auto 45px auto; text-align: center;">
                <h2 style="font-size: 2.3rem; margin-bottom: 20px; color: var(--dark); font-family: 'Outfit', sans-serif; font-weight: 700;">Video Walkthrough of Our Centre</h2>
                <p style="color: #64748b; font-size: 1.1rem; line-height: 1.7; font-family: 'Inter', sans-serif;">Take a virtual tour of Nav Jagran Foundation. Watch the videos below to explore our clean residential setups, dining areas, recreational halls, and therapeutic spaces.</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; margin-bottom: 30px;">
                <!-- Video 1 -->
                <div class="video-card">
                    <div class="video-wrapper">
                        <video controls poster="<?= BASE_URL ?>uploads/gallary/img8.jpeg">
                            <source src="<?= BASE_URL ?>uploads/gallary/video.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div style="padding: 25px;">
                        <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 12px; font-weight: 700; font-family: 'Outfit', sans-serif;">Campus Facility Tour</h3>
                        <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem; font-family: 'Inter', sans-serif; margin: 0;">Explore the residential quarters, common assembly areas, and the tranquil environment we maintain to ensure patient comfort and focus during rehabilitation.</p>
                    </div>
                </div>
                <!-- Video 2 -->
                <div class="video-card">
                    <div class="video-wrapper">
                        <video controls poster="<?= BASE_URL ?>uploads/gallary/img2.jpeg">
                            <source src="<?= BASE_URL ?>uploads/gallary/video2.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div style="padding: 25px;">
                        <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 12px; font-weight: 700; font-family: 'Outfit', sans-serif;">Inside Daily Activities & Care</h3>
                        <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem; font-family: 'Inter', sans-serif; margin: 0;">See a preview of our recreational activities, clinical observation process, counseling spaces, and the hygienic food prep stations.</p>
                    </div>
                </div>
                <!-- Video 3 -->
                <div class="video-card">
                    <div class="video-wrapper">
                        <video controls poster="<?= BASE_URL ?>uploads/gallary/img5.jpeg">
                            <source src="<?= BASE_URL ?>uploads/gallary/video3.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div style="padding: 25px;">
                        <h3 style="font-size: 1.35rem; color: var(--dark); margin-bottom: 12px; font-weight: 700; font-family: 'Outfit', sans-serif;">Recovery & Celebration Highlights</h3>
                        <p style="color: #64748b; line-height: 1.6; font-size: 0.95rem; font-family: 'Inter', sans-serif; margin: 0;">Watch moments of recovery milestones, birthday celebrations, and group wellness routines at our center.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Security Badge -->
        <div style="background: #fff; padding: 30px; border-radius: 16px; border: 1px solid #f1f5f9; display: flex; align-items: center; gap: 30px; margin-top: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.01);">
            <div style="font-size: 3rem; color: #27ae60;">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div>
                <h4 style="font-size: 1.25rem; color: var(--dark); margin-bottom: 5px; font-weight: 700;">High Security & Confidentiality Protocols</h4>
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin: 0;">Our center is equipped with 24/7 CCTV surveillance cameras, secured entry gates, and round-the-clock security ward boys. We maintain absolute confidentiality concerning all admitted residents and patient medical folders.</p>
            </div>
        </div>
    </div>
</section>
