<!-- views/home/career.php -->
<?php $pageTitle = $meta['title'] ?? 'Careers'; ?>
<style>
.career-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: start;
}
.career-form-card {
    background: #faf9f6;
    padding: 35px;
    border-radius: 20px;
    border: 1px solid #f0f3f5;
    box-shadow: 0 8px 30px rgba(0,0,0,0.02);
}
@media (max-width: 991px) {
    .career-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
}
@media (max-width: 576px) {
    .career-form-card {
        padding: 24px 20px !important;
    }
}
</style>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Work With Us</h1>
        <p>Join our dedicated team of medical staff, counselors, and support workers at Nav Jagran Foundation and help transform lives.</p>
    </div>
</section>
<!-- Careers Section -->
<section class="career-section" style="padding: 80px 0; background: #ffffff;">
    <div class="container" style="max-width: 950px; margin: 0 auto;">
        
        <div class="career-grid">
            
            <!-- Left: Job Openings -->
            <div>
                <h2 style="font-size: 2rem; color: var(--dark); margin-bottom: 20px; text-align: left;">Current Opportunities</h2>
                <div style="width: 50px; height: 4px; background-color: var(--primary); margin-bottom: 25px; border-radius: 2px;"></div>
                
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <!-- Job 1 -->
                    <div style="background: #faf9f6; padding: 20px; border-radius: 12px; border: 1px solid #f0f3f5;">
                        <h3 style="font-size: 1.15rem; color: var(--dark); margin-bottom: 5px; font-weight: 700;">Rehabilitation Counselor / Psychologist</h3>
                        <span style="font-size: 0.8rem; background: rgba(39,174,96,0.1); color: var(--primary); padding: 3px 8px; border-radius: 4px; font-weight: 700;">Full-Time</span>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-top: 10px; margin-bottom: 0;"><strong>Requirements:</strong> Master's in Psychology / Counseling. Experience in de-addiction or cognitive therapy (CBT) setups preferred. Responsible for individual therapy sessions.</p>
                    </div>
                    <!-- Job 2 -->
                    <div style="background: #faf9f6; padding: 20px; border-radius: 12px; border: 1px solid #f0f3f5;">
                        <h3 style="font-size: 1.15rem; color: var(--dark); margin-bottom: 5px; font-weight: 700;">Resident Staff Nurse (GNM / ANM)</h3>
                        <span style="font-size: 0.8rem; background: rgba(39,174,96,0.1); color: var(--primary); padding: 3px 8px; border-radius: 4px; font-weight: 700;">Rotational Shifts</span>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-top: 10px; margin-bottom: 0;"><strong>Requirements:</strong> GNM or ANM qualification. Experience in hospital settings, tracing vitals, and dispensing medication securely. Compassionate attitude towards recovering patients.</p>
                    </div>
                    <!-- Job 3 -->
                    <div style="background: #faf9f6; padding: 20px; border-radius: 12px; border: 1px solid #f0f3f5;">
                        <h3 style="font-size: 1.15rem; color: var(--dark); margin-bottom: 5px; font-weight: 700;">Security Warden / Ward Boy</h3>
                        <span style="font-size: 0.8rem; background: rgba(39,174,96,0.1); color: var(--primary); padding: 3px 8px; border-radius: 4px; font-weight: 700;">Full-Time</span>
                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-top: 10px; margin-bottom: 0;"><strong>Requirements:</strong> Intermediate/Matriculate. Disciplined background (ex-security or physical education preferred). Responsible for center rules monitoring and safety gates.</p>
                    </div>
                </div>
            </div>
            <!-- Right: Application Form -->
            <div class="career-form-card">
                <h3 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 20px; font-weight: 700; text-align: center;">Apply Online</h3>
                
                <!-- Flash messages -->
                <?php if ($success): ?>
                    <div style="background-color: rgba(39, 174, 96, 0.1); border-left: 5px solid #27ae60; color: #27ae60; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.92rem; font-weight: 500;">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background-color: rgba(231, 76, 60, 0.1); border-left: 5px solid #e74c3c; color: #e74c3c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.92rem; font-weight: 500;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <form action="<?= BASE_URL ?>career/submit" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
                    <div>
                        <label for="name" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Your Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your name" style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none;">
                    </div>
                    <div>
                        <label for="email" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email" style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none;">
                    </div>
                    <div>
                        <label for="phone" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter phone number" style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none;">
                    </div>
                    <div>
                        <label for="position" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Position Applied For *</label>
                        <select id="position" name="position" required style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none; background: #fff;">
                            <option value="">Select a position</option>
                            <option value="Rehabilitation Counselor">Rehabilitation Counselor</option>
                            <option value="Resident Staff Nurse">Resident Staff Nurse</option>
                            <option value="Security Warden">Security Warden / Ward Boy</option>
                            <option value="Center Administrator">Center Administrator</option>
                            <option value="Hygienic Cook / Kitchen Staff">Cook / Kitchen Staff</option>
                        </select>
                    </div>
                    <div>
                        <label for="experience" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Total Relevant Experience</label>
                        <input type="text" id="experience" name="experience" placeholder="e.g. 2 Years, 5+ Years" style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none;">
                    </div>
                    <div>
                        <label for="message" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 6px; font-size: 0.9rem;">Cover Letter / Qualifications Summary</label>
                        <textarea id="message" name="message" rows="4" placeholder="Briefly write about your qualifications, past work experience, and why you want to join our center..." style="width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 0.95rem; outline: none; resize: vertical;"></textarea>
                    </div>
                    <div style="text-align: center; margin-top: 10px;">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 700;">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
