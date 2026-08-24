<!-- views/home/success_stories.php -->
<?php $pageTitle = $meta['title'] ?? 'Success Stories'; ?>
<style>
.story-card {
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
    align-items: center;
}
@media (max-width: 768px) {
    .story-card {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 30px 20px !important;
        text-align: center;
    }
}
</style>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Success Stories</h1>
        <p>Real-life recovery journeys of individuals who reclaimed their lives from addiction at Nav Jagran Foundation.</p>
    </div>
</section>
<!-- Success Stories Grid -->
<section class="success-stories-section" style="padding: 80px 0; background: #faf9f6;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto 50px auto; text-align: center;">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px; color: var(--dark);">Journeys of Transformation</h2>
            <p style="color: #64748b; font-size: 1.1rem; line-height: 1.7;">Recovering from substance abuse is a challenging path, but it is entirely possible. Read the inspiring journeys of our alumni who have successfully integrated back into their families and societies.</p>
        </div>
        <div style="display: flex; flex-direction: column; gap: 40px; max-width: 1000px; margin: 0 auto;">
            
            <!-- Story 1 -->
            <div class="story-card">
                <div style="text-align: center;">
                    <div style="width: 180px; height: 180px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px auto; border: 4px solid #27ae60; background: #f8fafc;">
                        <img src="<?= BASE_URL ?>uploads/gallery/album2_2.jpg" alt="Amit Kumar" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="font-size: 1.3rem; color: var(--dark); margin-bottom: 5px;">Amit Kumar</h3>
                    <span style="color: #27ae60; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Sober for 2+ Years</span>
                </div>
                <div>
                    <h4 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 15px; font-weight: 700;">Overcoming 10 Years of Severe Alcoholism</h4>
                    <p style="color: #475569; line-height: 1.8; margin-bottom: 15px; text-align: justify;">"My dependency on alcohol cost me my job and almost broke my family. I had tried quitting multiple times on my own, but the withdrawals were too intense. When I arrived at Nav Jagran Foundation, the medical detox program was a lifesaver. The doctors monitored me constantly. The daily group therapies, personal counseling, and structured routines helped me understand the triggers behind my drinking. Today, I am happily re-employed, back with my family, and enjoying every day of my sobriety."</p>
                    <strong style="color: var(--dark); font-size: 0.95rem;">Treatment: Alcohol Detoxification & CBT Counseling</strong>
                </div>
            </div>
            <!-- Story 2 -->
            <div class="story-card">
                <div style="text-align: center;">
                    <div style="width: 180px; height: 180px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px auto; border: 4px solid #e67e22; background: #f8fafc;">
                        <img src="<?= BASE_URL ?>uploads/gallery/album2_3.jpg" alt="Rahul Sharma" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="font-size: 1.3rem; color: var(--dark); margin-bottom: 5px;">Rahul Sharma</h3>
                    <span style="color: #e67e22; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Sober for 18 Months</span>
                </div>
                <div>
                    <h4 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 15px; font-weight: 700;">Breaking Free from Severe Drug Dependency</h4>
                    <p style="color: #475569; line-height: 1.8; margin-bottom: 15px; text-align: justify;">"I fell into drug abuse during college. It started with prescription pills and escalated quickly. My physical and mental health deteriorated rapidly. My parents took me to Nav Jagran Centre in Ranchi. The counseling sessions helped me deal with my underlying anxiety and stress. Yoga and meditation helped me calm my racing thoughts. The staff was incredibly supportive, never judging me, always encouraging. I've finished my degree now and am helping create de-addiction awareness among college youth."</p>
                    <strong style="color: var(--dark); font-size: 0.95rem;">Treatment: Holistic Drug Rehab, Yoga & Mindfulness Therapy</strong>
                </div>
            </div>
            <!-- Story 3 -->
            <div class="story-card">
                <div style="text-align: center;">
                    <div style="width: 180px; height: 180px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px auto; border: 4px solid #27ae60; background: #f8fafc;">
                        <img src="<?= BASE_URL ?>uploads/gallery/album2_1.jpg" alt="Sanjay Singh" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="font-size: 1.3rem; color: var(--dark); margin-bottom: 5px;">Sanjay Singh</h3>
                    <span style="color: #27ae60; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Sober for 3 Years</span>
                </div>
                <div>
                    <h4 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 15px; font-weight: 700;">Rebuilding a Family and Restoring Mental Health</h4>
                    <p style="color: #475569; line-height: 1.8; margin-bottom: 15px; text-align: justify;">"Addiction is a disease that affects the entire family, not just the addict. My severe dependency on multiple substances made me aggressive and depressed. At Nav Jagran Foundation, the psychiatric care and cognitive therapies helped me manage my depression without reverting to drugs. The family counseling sessions also helped my wife and children understand my condition, rebuild broken trust, and prepare a supportive home environment for me. Today, my household is filled with happiness."</p>
                    <strong style="color: var(--dark); font-size: 0.95rem;">Treatment: Dual-Diagnosis Care & Family Counseling</strong>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 50px;">
            <p style="font-size: 1.25rem; font-weight: 600; color: var(--dark); margin-bottom: 20px;">Start your own success story today.</p>
            <a href="<?= BASE_URL ?>admission-enquiry" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.05rem; border-radius: 30px;">Get Help Now</a>
        </div>
    </div>
</section>
