<!-- views/home/faqs.php -->
<?php $pageTitle = $meta['title'] ?? 'Frequently Asked Questions'; ?>
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to common queries regarding our admission process, rehab duration, fees, and recovery care.</p>
    </div>
</section>
<!-- FAQs Section -->
<section class="faqs-section" style="padding: 80px 0; background: #faf9f6;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 15px;">Have Any Questions?</h2>
            <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6;">Click on any question below to see the detailed answer. If you have other queries, feel free to contact us directly.</p>
        </div>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            
            <style>
                details {
                    background: #fff;
                    border-radius: 12px;
                    border: 1px solid #e2e8f0;
                    overflow: hidden;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.01);
                    transition: border-color 0.3s;
                }
                details[open] {
                    border-color: var(--primary);
                }
                summary {
                    padding: 20px 24px;
                    font-size: 1.15rem;
                    font-weight: 700;
                    color: var(--dark);
                    cursor: pointer;
                    list-style: none;
                    position: relative;
                    font-family: 'Outfit', sans-serif;
                    outline: none;
                    user-select: none;
                }
                summary::-webkit-details-marker {
                    display: none;
                }
                summary::after {
                    content: '➔';
                    position: absolute;
                    right: 24px;
                    top: 50%;
                    transform: translateY(-50%) rotate(90deg);
                    font-size: 0.95rem;
                    color: #94a3b8;
                    transition: transform 0.3s, color 0.3s;
                }
                details[open] summary::after {
                    transform: translateY(-50%) rotate(270deg);
                    color: var(--primary);
                }
                .faq-content {
                    padding: 0 24px 24px 24px;
                    color: #475569;
                    line-height: 1.75;
                    font-size: 1.02rem;
                    text-align: justify;
                    border-top: 1px solid #f1f5f9;
                    margin-top: 0;
                    padding-top: 20px;
                }
            </style>
            <!-- FAQ 1 -->
            <details open>
                <summary>What is Nav Jagran Foundation and what services does it offer?</summary>
                <div class="faq-content">
                    Nav Jagran Foundation is a leading, medically supervised rehabilitation and de-addiction center located in Ranchi, Jharkhand. We are dedicated to helping individuals overcome dependency on alcohol, drugs (like opioids, stimulants, and prescription medications), tobacco, and other harmful substances. Our facility offers a supportive and therapeutic environment focused on holistic recovery through detoxification, psychiatric evaluation, individual and group counseling, and wellness activities.
                </div>
            </details>
            <!-- FAQ 2 -->
            <details>
                <summary>Which types of substance abuse and addictions are treated at your center?</summary>
                <div class="faq-content">
                    We specialize in treating a wide range of dependencies, including:
                    <ul style="margin-left: 20px; margin-top: 10px; display: flex; flex-direction: column; gap: 6px;">
                        <li>Alcohol dependency (alcoholism)</li>
                        <li>Drug addiction (cannabis, prescription medications, brown sugar, opioids, etc.)</li>
                        <li>Tobacco, nicotine, and smoking dependency</li>
                        <li>Behavioral disorders and related mental health concerns</li>
                    </ul>
                    Every recovery plan is customized to suit the distinct medical, physical, and psychological needs of the resident.
                </div>
            </details>
            <!-- FAQ 3 -->
            <details>
                <summary>How long does the recovery and rehabilitation program typically last?</summary>
                <div class="faq-content">
                    Our residential rehabilitation program standardly ranges from <strong>90 to 180 days (3 to 6 months)</strong>. The exact duration of stay is determined based on the severity of the addiction, the patient's physical and mental health assessment upon intake, and their individual progress during therapy. Completing a minimum of 90 days is highly recommended to reinforce healthy habits and prevent relapses.
                </div>
            </details>
            <!-- FAQ 4 -->
            <details>
                <summary>Is the treatment process kept confidential?</summary>
                <div class="faq-content">
                    Yes, absolutely. We maintain <strong>100% confidentiality</strong> for all our residents. All medical records, therapy notes, progress details, and personal histories are kept secure and are never disclosed to third parties without the explicit, written consent of the patient or their primary family members.
                </div>
            </details>
            <!-- FAQ 5 -->
            <details>
                <summary>What types of therapeutic approaches are used in the treatment?</summary>
                <div class="faq-content">
                    We employ a multi-dimensional and evidence-based therapeutic approach to ensure long-term recovery:
                    <ul style="margin-left: 20px; margin-top: 10px; display: flex; flex-direction: column; gap: 6px;">
                        <li>Clinical detoxification to safely manage physical withdrawal symptoms</li>
                        <li>Cognitive Behavioral Therapy (CBT) and Motivational Enhancement Therapy (MET)</li>
                        <li>Daily group therapy sessions and peer support discussions</li>
                        <li>Family counseling to repair relationships and build a strong post-rehab support system</li>
                        <li>Holistic wellness practices, including daily yoga, mindfulness, and meditation</li>
                    </ul>
                </div>
            </details>
            <!-- FAQ 6 -->
            <details>
                <summary>Are family members allowed to visit or communicate with the resident during treatment?</summary>
                <div class="faq-content">
                    Yes, family support is a key component of recovery. However, to help the resident adjust to the therapeutic routine and focus on detoxification, we observe a brief contact-free period during the initial 90 days of admission. Following this phase, family visits are permitted on designated days (typically Sundays) with prior approval from the management. Our counselors also provide regular weekly phone updates to the family regarding the patient's progress.
                </div>
            </details>
            <!-- FAQ 7 -->
            <details>
                <summary>How is the detoxification process monitored and is it safe?</summary>
                <div class="faq-content">
                    Detoxification is critical and is conducted under <strong>24/7 medical supervision</strong>. Our team of qualified nurses, on-call doctors, and visiting psychiatrists closely monitor the resident's physical parameters. We use clinically approved tapering medications to safely manage withdrawal symptoms and ensure that the process is comfortable, painless, and secure.
                </div>
            </details>
            <!-- FAQ 8 -->
            <details>
                <summary>What facilities and amenities are provided to the residents at Nav Jagran Foundation?</summary>
                <div class="faq-content">
                    We offer a clean, secure, and positive environment designed for healing, featuring:
                    <ul style="margin-left: 20px; margin-top: 10px; display: flex; flex-direction: column; gap: 6px;">
                        <li>Hygienic and comfortable accommodation options (sharing and premium double occupancy rooms)</li>
                        <li>Fresh, nutritious, and balanced meals planned by nutritionists and prepared in a clean kitchen</li>
                        <li>Dedicated spaces for indoor games, recreation, and physical fitness</li>
                        <li>Spacious halls for yoga, meditation, and group assembly</li>
                        <li>Round-the-clock security and clinical observation services</li>
                    </ul>
                </div>
            </details>
            <!-- FAQ 9 -->
            <details>
                <summary>What is the procedure for admission at your rehabilitation center?</summary>
                <div class="faq-content">
                    Admissions can be initiated by contacting our helpline desk at <strong>+91 99397 16915</strong> or by filling out the Admission Enquiry form on our website. Our counseling team will perform a preliminary assessment, outline the necessary steps, discuss appropriate package options, and coordinate the admission date and transportation (if required).
                </div>
            </details>
            <!-- FAQ 10 -->
            <details>
                <summary>Why should we choose Nav Jagran Foundation for our recovery journey?</summary>
                <div class="faq-content">
                    Nav Jagran Foundation combines professional clinical expertise with a compassionate, non-judgmental approach to recovery. We stand out because of our personalized treatment plans, experienced counseling staff, high-quality residential care, and comprehensive aftercare support. We focus not only on sobriety but also on helping our residents regain their confidence, learn vocational skills, and successfully reintegrate into society.
                </div>
            </details>
        </div>
        <div style="background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; margin-top: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.01);">
            <h3 style="font-size: 1.3rem; color: var(--dark); margin-bottom: 10px;">Still have questions?</h3>
            <p style="color: #64748b; margin-bottom: 20px;">If your queries are not listed above, please feel free to call our counseling helpdesk.</p>
            <a href="<?= BASE_URL ?>contact" class="btn btn-primary" style="padding: 10px 25px; border-radius: 30px;">Contact Helpdesk</a>
        </div>
    </div>
</section>
