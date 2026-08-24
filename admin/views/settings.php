<?php
// admin/views/settings.php
$pageTitle = 'Global Site Settings';
include __DIR__ . '/../includes/header.php';
// Prepare variables
$siteName = $settings['site_name'] ?? '';
$siteTagline = $settings['site_tagline'] ?? '';
$siteEmail = $settings['site_email'] ?? '';
$sitePhone = $settings['site_phone'] ?? '';
$siteAddress = $settings['site_address'] ?? '';
$footerCopyright = $settings['footer_copyright'] ?? '';
$footerAbout = $settings['footer_about'] ?? '';
$socialFb = $settings['social_facebook'] ?? '';
$socialTw = $settings['social_twitter'] ?? '';
$socialInsta = $settings['social_instagram'] ?? '';
$socialLinkedin = $settings['social_linkedin'] ?? '';
$socialYt = $settings['social_youtube'] ?? '';
$heroSlides = $settings['hero_slides'] ?? '[]';
$testimonials = $settings['testimonials'] ?? '[]';
$partners = $settings['partners'] ?? '[]';
$statistics = $settings['statistics'] ?? '{}';
$seoTitle = $settings['default_meta_title'] ?? '';
$seoDescription = $settings['default_meta_description'] ?? '';
$seoKeywords = $settings['default_meta_keywords'] ?? '';
$mapUrl = $settings['google_map_url'] ?? '';
?>
<div class="admin-content-header" style="margin-bottom: 30px;">
    <h1>Global Website Settings</h1>
</div>
<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>
<!-- Tabs navigation -->
<div class="settings-tabs" style="display: flex; gap: 10px; margin-bottom: 25px; border-bottom: 2px solid #ddd; padding-bottom: 5px;">
    <button class="tab-btn active" onclick="openSettingTab(event, 'general-tab')" style="background:none; border:none; padding:10px 20px; font-weight:600; font-family:'Outfit', sans-serif; cursor:pointer; color:#555; border-bottom: 3px solid transparent;">General Info</button>
    <button class="tab-btn" onclick="openSettingTab(event, 'social-tab')" style="background:none; border:none; padding:10px 20px; font-weight:600; font-family:'Outfit', sans-serif; cursor:pointer; color:#555; border-bottom: 3px solid transparent;">Social Links</button>
    <button class="tab-btn" onclick="openSettingTab(event, 'stats-tab')" style="background:none; border:none; padding:10px 20px; font-weight:600; font-family:'Outfit', sans-serif; cursor:pointer; color:#555; border-bottom: 3px solid transparent;">Statistics</button>
    <button class="tab-btn" onclick="openSettingTab(event, 'seo-tab')" style="background:none; border:none; padding:10px 20px; font-weight:600; font-family:'Outfit', sans-serif; cursor:pointer; color:#555; border-bottom: 3px solid transparent;">SEO & Map</button>
    <button class="tab-btn" onclick="openSettingTab(event, 'advanced-tab')" style="background:none; border:none; padding:10px 20px; font-weight:600; font-family:'Outfit', sans-serif; cursor:pointer; color:#555; border-bottom: 3px solid transparent;">Sliders (JSON)</button>
</div>
<form action="<?= ADMIN_URL ?>settings" method="post" enctype="multipart/form-data">
    
    <!-- Tab 1: General Settings -->
    <div id="general-tab" class="tab-content settings-card" style="display:block; background:var(--bg-white); padding:30px; border-radius:8px; box-shadow:var(--shadow-sm); max-width:900px;">
        <h3 style="margin-bottom:20px; color:var(--dark);"><i class="fas fa-info-circle" style="color:var(--primary);"></i> General NGO Information</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom:20px;">
            <div class="form-group">
                <label style="display:block; font-weight:600; margin-bottom:8px;">Site Name</label>
                <input type="text" name="setting_site_name" value="<?= htmlspecialchars($siteName) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
            </div>
            <div class="form-group">
                <label style="display:block; font-weight:600; margin-bottom:8px;">Site Tagline</label>
                <input type="text" name="setting_site_tagline" value="<?= htmlspecialchars($siteTagline) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
            </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom:20px;">
            <div class="form-group">
                <label style="display:block; font-weight:600; margin-bottom:8px;">Contact Email</label>
                <input type="email" name="setting_site_email" value="<?= htmlspecialchars($siteEmail) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
            </div>
            <div class="form-group">
                <label style="display:block; font-weight:600; margin-bottom:8px;">Contact Phone</label>
                <input type="text" name="setting_site_phone" value="<?= htmlspecialchars($sitePhone) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
            </div>
        </div>
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">NGO Physical Address</label>
            <input type="text" name="setting_site_address" value="<?= htmlspecialchars($siteAddress) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
        </div>
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Footer Brief (About Us summary)</label>
            <textarea name="setting_footer_about" rows="3" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"><?= htmlspecialchars($footerAbout) ?></textarea>
        </div>
        <div class="form-group">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Footer Copyright Label</label>
            <input type="text" name="setting_footer_copyright" value="<?= htmlspecialchars($footerCopyright) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
        </div>
    </div>
    <!-- Tab 2: Social Links -->
    <div id="social-tab" class="tab-content settings-card" style="display:none; background:var(--bg-white); padding:30px; border-radius:8px; box-shadow:var(--shadow-sm); max-width:900px;">
        <h3 style="margin-bottom:20px; color:var(--dark);"><i class="fas fa-share-alt" style="color:var(--primary);"></i> Social Connect Linkages</h3>
        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:8px;"><i class="fab fa-facebook-f" style="color:#3b5998;"></i> Facebook Link</label>
                <input type="url" name="setting_social_facebook" value="<?= htmlspecialchars($socialFb) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="https://facebook.com/...">
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:8px;"><i class="fab fa-twitter" style="color:#1da1f2;"></i> Twitter Link</label>
                <input type="url" name="setting_social_twitter" value="<?= htmlspecialchars($socialTw) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="https://twitter.com/...">
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:8px;"><i class="fab fa-instagram" style="color:#e1306c;"></i> Instagram Link</label>
                <input type="url" name="setting_social_instagram" value="<?= htmlspecialchars($socialInsta) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="https://instagram.com/...">
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:8px;"><i class="fab fa-linkedin-in" style="color:#0077b5;"></i> LinkedIn Link</label>
                <input type="url" name="setting_social_linkedin" value="<?= htmlspecialchars($socialLinkedin) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="https://linkedin.com/company/.../">
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; margin-bottom:8px;"><i class="fab fa-youtube" style="color:#ff0000;"></i> YouTube Channel Link</label>
                <input type="url" name="setting_social_youtube" value="<?= htmlspecialchars($socialYt) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="https://youtube.com/...">
            </div>
        </div>
    </div>
    <!-- Tab 3: Statistics Settings -->
    <div id="stats-tab" class="tab-content settings-card" style="display:none; background:var(--bg-white); padding:30px; border-radius:8px; box-shadow:var(--shadow-sm); max-width:900px;">
        <h3 style="margin-bottom:20px; color:var(--dark);"><i class="fas fa-chart-line" style="color:var(--primary);"></i> Impact Statistics Indicators (Counters)</h3>
        
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Counters Data (JSON format)</label>
            <textarea name="setting_statistics" rows="6" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:monospace;"><?= htmlspecialchars($statistics) ?></textarea>
            <small style="color:#666; display:block; margin-top:4px;">Structure: <code>{"years_of_service": "12", "beneficiaries": "15000", "schools_built": "8", "health_camps": "45"}</code></small>
        </div>
    </div>
    <!-- Tab 4: SEO & Maps Settings -->
    <div id="seo-tab" class="tab-content settings-card" style="display:none; background:var(--bg-white); padding:30px; border-radius:8px; box-shadow:var(--shadow-sm); max-width:900px;">
        <h3 style="margin-bottom:20px; color:var(--dark);"><i class="fas fa-search" style="color:var(--primary);"></i> Default SEO Metadata & Map Integrations</h3>
        
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Default Browser Meta Title</label>
            <input type="text" name="setting_default_meta_title" value="<?= htmlspecialchars($seoTitle) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
        </div>
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Default Meta Keywords (Comma separated)</label>
            <input type="text" name="setting_default_meta_keywords" value="<?= htmlspecialchars($seoKeywords) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
        </div>
        <div class="form-group" style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Default Meta Description</label>
            <textarea name="setting_default_meta_description" rows="3" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"><?= htmlspecialchars($seoDescription) ?></textarea>
        </div>
        <div class="form-group">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Google Maps Embed URL</label>
            <textarea name="setting_google_map_url" rows="3" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"><?= htmlspecialchars($mapUrl) ?></textarea>
            <small style="color:#666; display:block; margin-top:4px;">Provide the link from the <code>src</code> attribute of Google Maps share iframe.</small>
        </div>
    </div>
    <!-- Tab 5: Advanced (JSON Slider and Testimonials) -->
    <div id="advanced-tab" class="tab-content settings-card" style="display:none; background:var(--bg-white); padding:30px; border-radius:8px; box-shadow:var(--shadow-sm); max-width:900px;">
        <h3 style="margin-bottom:20px; color:var(--dark);"><i class="fas fa-database" style="color:var(--primary);"></i> Slider & Testimonials JSON Config</h3>
        
        <div class="form-group" style="margin-bottom:25px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Homepage Hero Slides (JSON Array)</label>
            <textarea name="setting_hero_slides" rows="8" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:monospace;"><?= htmlspecialchars($heroSlides) ?></textarea>
        </div>
        <div class="form-group" style="margin-bottom:25px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Testimonial Item Decks (JSON Array)</label>
            <textarea name="setting_testimonials" rows="8" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:monospace;"><?= htmlspecialchars($testimonials) ?></textarea>
        </div>
        <div class="form-group">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Partner Logos (JSON Array)</label>
            <textarea name="setting_partners" rows="6" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:monospace;"><?= htmlspecialchars($partners) ?></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary" style="padding:12px 40px; border-radius:6px; font-size:1.05rem; margin-top:25px;"><i class="fas fa-save"></i> Save All Settings</button>
</form>
<script>
function openSettingTab(evt, tabName) {
    // Hide all tab contents
    const tabContents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < tabContents.length; i++) {
        tabContents[i].style.display = "none";
    }
    // Deactivate all tab buttons
    const tabBtns = document.getElementsByClassName("tab-btn");
    for (let i = 0; i < tabBtns.length; i++) {
        tabBtns[i].classList.remove("active");
        tabBtns[i].style.borderBottomColor = "transparent";
        tabBtns[i].style.color = "#555";
    }
    // Show the current tab and activate the button
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.classList.add("active");
    evt.currentTarget.style.borderBottomColor = "var(--primary)";
    evt.currentTarget.style.color = "var(--primary)";
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
