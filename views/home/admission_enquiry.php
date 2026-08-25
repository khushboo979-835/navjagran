<!-- views/home/admission_enquiry.php -->
<?php $pageTitle = $meta['title'] ?? 'Admission Enquiry'; ?>
<style>
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.assessment-card {
    background: #faf9f6;
    padding: 40px;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
}
@media (max-width: 768px) {
    .form-grid-2 {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}
@media (max-width: 576px) {
    .assessment-card {
        padding: 24px 20px !important;
    }
}
</style>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Admission Enquiry</h1>
        <p>Take the first step towards recovery. Fill out this form to inquire about admissions at our rehabilitation center.</p>
    </div>
</section>
<!-- Admission Enquiry Form Section -->
<section class="enquiry-section" style="padding: 80px 0; background: #ffffff;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
        
        <div class="assessment-card">
            
            <div style="margin-bottom: 25px; border-radius: 14px; overflow: hidden; height: 260px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <img src="<?= BASE_URL ?>uploads/gallary/img16.jpeg" alt="Admission & Inquiry Desk - Nav Jagran Foundation" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 2rem; color: var(--dark); margin-bottom: 10px;">Patient Intake Assessment</h2>
                <p style="color: #64748b; font-size: 1rem; line-height: 1.6;">Our admissions counseling team is available to assist you. All details submitted through this form are kept strictly confidential.</p>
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
            <form action="<?= BASE_URL ?>admission-enquiry/submit" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
                <!-- Grid Row 1 -->
                <div class="form-grid-2">
                    <div>
                        <label for="name" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Patient's Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter patient's name" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                    </div>
                    <div>
                        <label for="phone" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Contact Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter contact number" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                    </div>
                </div>
                <!-- Grid Row 2 -->
                <div class="form-grid-2">
                    <div>
                        <label for="email" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Email Address (Optional)</label>
                        <input type="email" id="email" name="email" placeholder="Enter email address" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                    </div>
                    <div>
                        <label for="addiction_type" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Type of Substance Dependency *</label>
                        <select id="addiction_type" name="addiction_type" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; background: #fff; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                            <option value="">Select substance type</option>
                            <option value="Alcohol Dependency">Alcohol Addiction</option>
                            <option value="Drug Addiction (Marijuana/Ganja)">Marijuana / Ganja</option>
                            <option value="Drug Addiction (Heroin/Brown Sugar)">Heroin / Brown Sugar</option>
                            <option value="Inhalation Dependency (Whitener/Glue)">Whitener / Inhalation</option>
                            <option value="Prescription Pill Abuse">Prescription Medication</option>
                            <option value="Depression & Mental Health Care">Depression / Psychiatric Care</option>
                            <option value="Dual Diagnosis (Addiction + Psychiatric)">Dual Diagnosis</option>
                            <option value="Other Substance Abuse">Other Addiction</option>
                        </select>
                    </div>
                </div>
                <!-- Grid Row 3 -->
                <div>
                    <label for="addiction_duration" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Duration of Addiction</label>
                    <select id="addiction_duration" name="addiction_duration" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; background: #fff; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'">
                        <option value="Not Specified">Select duration</option>
                        <option value="Less than 1 year">Less than 1 year</option>
                        <option value="1 to 3 years">1 to 3 years</option>
                        <option value="3 to 5 years">3 to 5 years</option>
                        <option value="More than 5 years">More than 5 years</option>
                    </select>
                </div>
                <!-- Message -->
                <div>
                    <label for="message" style="display: block; font-weight: 600; color: var(--dark); margin-bottom: 8px; font-family: 'Outfit', sans-serif;">Provide Any Relevant Case Details / Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Mention patient's symptoms, behavior, medical complications, or other specific queries..." style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Inter', sans-serif; font-size: 1rem; outline: none; resize: vertical; transition: border 0.3s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                </div>
                <div style="text-align: center; margin-top: 10px;">
                    <button type="submit" class="btn btn-primary" style="padding: 14px 40px; font-size: 1.1rem; border-radius: 30px; border: none; cursor: pointer; font-weight: 700; transition: all 0.3s;">Submit Admission Enquiry</button>
                </div>
            </form>
        </div>
    </div>
</section>
