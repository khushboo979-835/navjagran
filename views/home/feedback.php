<!-- views/home/feedback.php -->
<?php $pageTitle = $meta['title'] ?? 'Feedback & Suggestions'; ?>
<style>
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.feedback-card {
    background: #fff;
    padding: 40px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 40px rgba(0,0,0,0.02);
}
@media (max-width: 768px) {
    .form-grid-2 {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}
@media (max-width: 576px) {
    .feedback-card {
        padding: 24px 20px !important;
    }
}
</style>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Suggestion & Feedback</h1>
        <p>Your inputs help us improve our counseling and rehabilitation treatments. We value your feedback.</p>
    </div>
</section>
<!-- Feedback Form Section -->
<section class="feedback-section" style="padding: 80px 0; background: #faf9f6;">
    <div class="container" style="max-width: 700px; margin: 0 auto;">
        
        <div class="feedback-card">
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 2rem; color: var(--dark); margin-bottom: 10px;">Share Your Experience</h2>
                <p style="color: #64748b; font-size: 1rem; line-height: 1.6;">Whether you want to appreciate our staff, suggest an improvement, or register a complaint, we are here to listen.</p>
            </div>
            <!-- Flash messages -->
            <?php if ($success): ?>
                <div style="background-color: rgba(39, 174, 96, 0.1); border-left: 5px solid #27ae60; color: #27ae60; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-weight: 500;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div style="background-color: rgba(231, 76, 60, 0.1); border-left: 5px solid #e74c3c; color: #e74c3c; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-weight: 500;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form action="<?= BASE_URL ?>feedback/submit" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
                <div>
                    <label for="name" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Your Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your name" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <!-- Grid Row -->
                <div class="form-grid-2">
                    <div>
                        <label for="email" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Email Address (Optional)</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                    </div>
                    <div>
                        <label for="phone" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                    </div>
                </div>
                <div>
                    <label for="feedback_type" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Feedback Category *</label>
                    <select id="feedback_type" name="feedback_type" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; background: #fff; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                        <option value="">Select feedback type</option>
                        <option value="Suggestion">Suggestion for Improvement</option>
                        <option value="Appreciation">Appreciation / Thank You Notes</option>
                        <option value="Complaint">Complaint regarding Services</option>
                        <option value="General Query">General Feedback</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="message" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Your Message *</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Write your suggestion, appreciation, or details here..." style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; resize: vertical; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                </div>
                <div style="text-align: center; margin-top: 10px;">
                    <button type="submit" class="btn btn-primary" style="padding: 12px 35px; font-size: 1.05rem; border-radius: 30px; border: none; cursor: pointer; font-weight: 700; transition: all 0.3s;">Send Feedback</button>
                </div>
            </form>
        </div>
    </div>
</section>
