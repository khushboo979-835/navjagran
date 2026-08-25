<!-- views/home/faqs.php -->
<?php $pageTitle = $meta['title'] ?? 'Frequently Asked Questions (FAQs)'; ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Frequently Asked Questions (FAQs)</h1>
        <p>Find answers to common queries regarding our admission process, rehab duration, fees, and recovery care.</p>
    </div>
</section>

<!-- FAQs Section -->
<section class="faqs-section" style="padding: 60px 0 80px 0; background: #faf9f6;">
    <div class="container" style="max-width: 860px; margin: 0 auto; padding: 0 20px;">
        
        <div style="text-align: center; margin-bottom: 35px;">
            <span style="display: inline-block; padding: 5px 16px; background: rgba(39, 174, 96, 0.1); color: var(--primary, #27ae60); font-weight: 600; font-size: 0.85rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">Help & Support</span>
            <h2 style="font-size: 2.1rem; color: var(--dark, #1e293b); margin-bottom: 12px; font-weight: 700;">Have Any Questions?</h2>
            <p style="color: #64748b; font-size: 1rem; line-height: 1.6; max-width: 620px; margin: 0 auto;">Select a language category or search below to find instant answers about Nav Jagran Foundation's rehabilitation process.</p>
        </div>

        <!-- Filter Tabs & Search Bar -->
        <div class="faq-controls" style="margin-bottom: 30px;">
            <!-- Category Tabs -->
            <div class="faq-tabs" style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                <button type="button" class="faq-tab-btn active" data-filter="all" onclick="filterFaqCategory('all', this)">
                    All Questions <span class="tab-badge">32</span>
                </button>
                <button type="button" class="faq-tab-btn" data-filter="english" onclick="filterFaqCategory('english', this)">
                    English FAQs <span class="tab-badge">10</span>
                </button>
                <button type="button" class="faq-tab-btn" data-filter="hindi" onclick="filterFaqCategory('hindi', this)">
                    Hindi FAQs (हिंदी) <span class="tab-badge">22</span>
                </button>
            </div>

            <!-- Instant Search Input -->
            <div style="position: relative; max-width: 540px; margin: 0 auto;">
                <i class="fas fa-search" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.95rem;"></i>
                <input type="text" id="faqSearchInput" onkeyup="searchFaqs()" placeholder="Search questions / प्रश्न खोजें..." style="width: 100%; padding: 12px 18px 12px 42px; font-size: 0.95rem; border: 1px solid #e2e8f0; border-radius: 30px; background: #fff; outline: none; box-shadow: 0 2px 8px rgba(0,0,0,0.03); transition: all 0.2s;" onfocus="this.style.borderColor='var(--primary, #27ae60)'; this.style.boxShadow='0 0 0 3px rgba(39, 174, 96, 0.15)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.03)';">
            </div>
        </div>

        <style>
            .faq-tab-btn {
                background: #fff;
                border: 1px solid #e2e8f0;
                color: #475569;
                padding: 8px 18px;
                border-radius: 25px;
                font-size: 0.9rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.25s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                outline: none;
            }
            .faq-tab-btn .tab-badge {
                background: #f1f5f9;
                color: #64748b;
                font-size: 0.78rem;
                padding: 2px 7px;
                border-radius: 12px;
                transition: all 0.25s ease;
            }
            .faq-tab-btn:hover {
                border-color: var(--primary, #27ae60);
                color: var(--primary, #27ae60);
            }
            .faq-tab-btn.active {
                background: var(--primary, #27ae60);
                border-color: var(--primary, #27ae60);
                color: #fff;
                box-shadow: 0 4px 12px rgba(39, 174, 96, 0.25);
            }
            .faq-tab-btn.active .tab-badge {
                background: rgba(255, 255, 255, 0.25);
                color: #fff;
            }

            .faq-group-heading {
                display: flex;
                align-items: center;
                gap: 12px;
                margin: 35px 0 18px 0;
                padding-bottom: 10px;
                border-bottom: 2px solid #e2e8f0;
            }
            .faq-group-heading h3 {
                font-size: 1.25rem;
                font-weight: 700;
                color: var(--dark, #1e293b);
                margin: 0;
            }
            .faq-group-heading .lang-tag {
                font-size: 0.75rem;
                font-weight: 600;
                padding: 3px 10px;
                border-radius: 6px;
                background: #e0f2fe;
                color: #0369a1;
            }
            .faq-group-heading .lang-tag.hindi-tag {
                background: #fef3c7;
                color: #b45309;
            }

            .faq-list {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            details.faq-item {
                background: #ffffff;
                border-radius: 10px;
                border: 1px solid #e2e8f0;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
                transition: all 0.25s ease;
            }
            details.faq-item:hover {
                border-color: #cbd5e1;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            }
            details.faq-item[open] {
                border-color: var(--primary, #27ae60);
                box-shadow: 0 4px 14px rgba(39, 174, 96, 0.08);
            }
            
            summary.faq-question {
                padding: 16px 20px;
                font-size: 1rem;
                font-weight: 600;
                color: #1e293b;
                cursor: pointer;
                list-style: none;
                position: relative;
                font-family: inherit;
                outline: none;
                user-select: none;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                transition: color 0.2s;
            }
            summary.faq-question::-webkit-details-marker {
                display: none;
            }
            summary.faq-question:hover {
                color: var(--primary, #27ae60);
            }
            .faq-q-text {
                flex: 1;
                line-height: 1.5;
            }
            .faq-icon-arrow {
                font-size: 0.85rem;
                color: #94a3b8;
                transition: transform 0.3s ease, color 0.3s ease;
                flex-shrink: 0;
            }
            details[open] .faq-icon-arrow {
                transform: rotate(180deg);
                color: var(--primary, #27ae60);
            }

            .faq-content {
                padding: 0 20px 18px 20px;
                color: #475569;
                line-height: 1.7;
                font-size: 0.95rem;
                text-align: left;
                border-top: 1px solid #f1f5f9;
                margin-top: 0;
                padding-top: 14px;
            }
            .faq-content p {
                margin: 0 0 10px 0;
            }
            .faq-content p:last-child {
                margin-bottom: 0;
            }
            .faq-content ul {
                margin-left: 20px;
                margin-top: 8px;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .no-faq-results {
                display: none;
                text-align: center;
                padding: 40px 20px;
                background: #fff;
                border-radius: 10px;
                border: 1px dashed #cbd5e1;
                color: #64748b;
            }
        </style>

        <!-- No search results message -->
        <div id="noFaqResults" class="no-faq-results">
            <i class="fas fa-search" style="font-size: 2rem; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
            <h4 style="font-size: 1.1rem; color: #334155; margin-bottom: 5px;">No matching questions found</h4>
            <p style="font-size: 0.9rem; margin: 0;">Try searching with different keywords or browse through the categories.</p>
        </div>

        <!-- ============================================== -->
        <!-- ENGLISH FAQS SECTION (10 FAQs)                 -->
        <!-- ============================================== -->
        <div class="faq-group-wrapper" id="group-english" data-section="english">
            <div class="faq-group-heading">
                <h3>English FAQs</h3>
                <span class="lang-tag">English (10)</span>
            </div>

            <div class="faq-list">
                <!-- FAQ 1 -->
                <details class="faq-item" open>
                    <summary class="faq-question">
                        <span class="faq-q-text">1. What is Nav Jagran Foundation and what services does it offer?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Nav Jagran Foundation is a leading, medically supervised rehabilitation and de-addiction center located in Ranchi, Jharkhand. We are dedicated to helping individuals overcome dependency on alcohol, drugs (like opioids, stimulants, and prescription medications), tobacco, and other harmful substances. Our facility offers a supportive and therapeutic environment focused on holistic recovery through detoxification, psychiatric evaluation, individual and group counseling, and wellness activities.
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">2. Which types of substance abuse and addictions are treated at your center?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        We specialize in treating a wide range of dependencies, including:
                        <ul>
                            <li>Alcohol dependency (alcoholism)</li>
                            <li>Drug addiction (cannabis, prescription medications, brown sugar, opioids, etc.)</li>
                            <li>Tobacco, nicotine, and smoking dependency</li>
                            <li>Behavioral disorders and related mental health concerns</li>
                        </ul>
                        Every recovery plan is customized to suit the distinct medical, physical, and psychological needs of the resident.
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">3. How long does the recovery and rehabilitation program typically last?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Our residential rehabilitation program standardly ranges from <strong>90 to 180 days (3 to 6 months)</strong>. The exact duration of stay is determined based on the severity of the addiction, the patient's physical and mental health assessment upon intake, and their individual progress during therapy. Completing a minimum of 90 days is highly recommended to reinforce healthy habits and prevent relapses.
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">4. Is the treatment process kept confidential?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Yes, absolutely. We maintain <strong>100% confidentiality</strong> for all our residents. All medical records, therapy notes, progress details, and personal histories are kept secure and are never disclosed to third parties without the explicit, written consent of the patient or their primary family members.
                    </div>
                </details>

                <!-- FAQ 5 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">5. What types of therapeutic approaches are used in the treatment?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        We employ a multi-dimensional and evidence-based therapeutic approach to ensure long-term recovery:
                        <ul>
                            <li>Clinical detoxification to safely manage physical withdrawal symptoms</li>
                            <li>Cognitive Behavioral Therapy (CBT) and Motivational Enhancement Therapy (MET)</li>
                            <li>Daily group therapy sessions and peer support discussions</li>
                            <li>Family counseling to repair relationships and build a strong post-rehab support system</li>
                            <li>Holistic wellness practices, including daily yoga, mindfulness, and meditation</li>
                        </ul>
                    </div>
                </details>

                <!-- FAQ 6 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">6. Are family members allowed to visit or communicate with the resident during treatment?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Yes, family support is a key component of recovery. However, to help the resident adjust to the therapeutic routine and focus on detoxification, we observe a brief contact-free period during the initial 90 days of admission. Following this phase, family visits are permitted on designated days (typically Sundays) with prior approval from the management. Our counselors also provide regular weekly phone updates to the family regarding the patient's progress.
                    </div>
                </details>

                <!-- FAQ 7 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">7. How is the detoxification process monitored and is it safe?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Detoxification is critical and is conducted under <strong>24/7 medical supervision</strong>. Our team of qualified nurses, on-call doctors, and visiting psychiatrists closely monitor the resident's physical parameters. We use clinically approved tapering medications to safely manage withdrawal symptoms and ensure that the process is comfortable, painless, and secure.
                    </div>
                </details>

                <!-- FAQ 8 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">8. What facilities and amenities are provided to the residents at Nav Jagran Foundation?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        We offer a clean, secure, and positive environment designed for healing, featuring:
                        <ul>
                            <li>Hygienic and comfortable accommodation options (sharing and premium double occupancy rooms)</li>
                            <li>Fresh, nutritious, and balanced meals planned by nutritionists and prepared in a clean kitchen</li>
                            <li>Dedicated spaces for indoor games, recreation, and physical fitness</li>
                            <li>Spacious halls for yoga, meditation, and group assembly</li>
                            <li>Round-the-clock security and clinical observation services</li>
                        </ul>
                    </div>
                </details>

                <!-- FAQ 9 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">9. What is the procedure for admission at your rehabilitation center?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Admissions can be initiated by contacting our helpline desk at <strong>+91 99397 16915</strong> or by filling out the Admission Enquiry form on our website. Our counseling team will perform a preliminary assessment, outline the necessary steps, discuss appropriate package options, and coordinate the admission date and transportation (if required).
                    </div>
                </details>

                <!-- FAQ 10 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">10. Why should we choose Nav Jagran Foundation for our recovery journey?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Nav Jagran Foundation combines professional clinical expertise with a compassionate, non-judgmental approach to recovery. We stand out because of our personalized treatment plans, experienced counseling staff, high-quality residential care, and comprehensive aftercare support. We focus not only on sobriety but also on helping our residents regain their confidence, learn vocational skills, and successfully reintegrate into society.
                    </div>
                </details>
            </div>
        </div>

        <!-- ============================================== -->
        <!-- HINDI FAQS SECTION (22 FAQs)                   -->
        <!-- ============================================== -->
        <div class="faq-group-wrapper" id="group-hindi" data-section="hindi">
            <div class="faq-group-heading">
                <h3>Hindi FAQs (हिंदी प्रश्नोत्तर)</h3>
                <span class="lang-tag hindi-tag">हिंदी (22)</span>
            </div>

            <div class="faq-list">
                <!-- Hindi FAQ 1 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">1. Nasha Mukti Kendra mein kin logon ko admission diya jata hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        NAV JAGRAN FOUNDATION mein un purushon ko rehabilitation support diya jata hai jo alcohol, drugs ya kisi anya nasha sambandhi problem se recovery ki taraf badhna chahte hain. Admission se pehle vyakti ki situation ko samajhna zaroori hota hai.
                    </div>
                </details>

                <!-- Hindi FAQ 2 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">2. Kya family member khud se admission kara sakta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family pehle centre se baat karke poori information le sakti hai. Admission ka decision vyakti ki condition, requirement aur centre ki assessment ke according kiya jata hai.
                    </div>
                </details>

                <!-- Hindi FAQ 3 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">3. Nasha chhodne ke liye rehabilitation centre mein kitna samay rehna padta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Har person ke liye duration same nahi hota. Recovery ki progress, addiction ki severity aur individual needs ke according stay period decide kiya jata hai. Isliye bina assessment ke fixed duration batana sahi nahi hoga.
                    </div>
                </details>

                <!-- Hindi FAQ 4 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">4. Centre mein recovery ke dauran kya activities hoti hain?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Daily routine mein counselling, recovery-related discussions, reading sessions, group activities, self-reflection aur 12-Step based recovery work jaise activities shamil ho sakti hain. Routine ka purpose discipline aur recovery par focus banana hai.
                    </div>
                </details>

                <!-- Hindi FAQ 5 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">5. Kya yahan counselling bhi hoti hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Haan. Counselling recovery process ka important part hai. Individual situation ko samajhne, family-related concerns, behaviour aur recovery ke challenges par discussion kiya jata hai.
                    </div>
                </details>

                <!-- Hindi FAQ 6 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">6. Kya centre mein 12-Step programme follow kiya jata hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Haan, centre mein 12-Step based recovery approach ko programme ka ek important hissa maana jata hai. Iske through resident ko apne addiction, behaviour aur recovery journey ko samajhne mein support diya jata hai.
                    </div>
                </details>

                <!-- Hindi FAQ 7 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">7. Alcohol ki problem aur drug addiction dono ke liye admission ho sakta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Centre mein alcohol aur drug-related addiction ke cases ke liye rehabilitation support available hai. Lekin har case alag hota hai, isliye admission se pehle proper discussion aur assessment zaroori hai.
                    </div>
                </details>

                <!-- Hindi FAQ 8 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">8. Kya nasha chhodne ke baad dobara relapse ho sakta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Recovery ek ongoing process hai. Relapse ka risk person ki situation aur recovery support par depend kar sakta hai. Isi wajah se counselling, routine, support system aur follow-up ko important maana jata hai.
                    </div>
                </details>

                <!-- Hindi FAQ 9 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">9. Family recovery mein kaise help kar sakti hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family ka supportive aur patient attitude bahut important hota hai. Recovery ke dauran unnecessary pressure ya baar-baar purani baaton ko lekar discussion karne ke bajay positive communication aur professional guidance follow karna helpful hota hai.
                    </div>
                </details>

                <!-- Hindi FAQ 10 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">10. Kya admission se pehle centre visit kiya ja sakta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Haan, family centre par visit karke facilities, routine aur programme ke baare mein information le sakti hai. Visit se pehle centre se timing confirm karna better rahega.
                    </div>
                </details>

                <!-- Hindi FAQ 11 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">11. Kya medicines bhi di jati hain?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Medicine ki requirement person ki medical condition par depend karti hai. Medical treatment ke matter mein qualified medical professional ki advice ko priority di jati hai. Centre bina medical assessment ke medicine ko recovery ka substitute nahi maanta.
                    </div>
                </details>

                <!-- Hindi FAQ 12 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">12. Alcohol withdrawal ke samay kya karna chahiye?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Alcohol withdrawal kuch logon mein serious medical complications ka risk rakh sakta hai. Severe symptoms hone par ghar par khud se treatment karne ke bajay qualified doctor ya emergency medical service se turant help leni chahiye.
                    </div>
                </details>

                <!-- Hindi FAQ 13 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">13. Kya patient ko centre mein daily routine follow karna hota hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Haan. Structured daily routine recovery environment ka important part hai. Ismein waking time, meals, sessions, reading, group activities, counselling aur rest ka proper schedule rakha ja sakta hai.
                    </div>
                </details>

                <!-- Hindi FAQ 14 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">14. Kya family resident se mil sakti hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family meeting ke rules centre ke current schedule aur resident ki recovery requirements ke according hote hain. Visit se pehle centre se current visiting guidelines confirm karna best rahega.
                    </div>
                </details>

                <!-- Hindi FAQ 15 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">15. Kya recovery programme complete hone ke baad bhi support milta hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Recovery centre se discharge hone ke baad bhi support aur follow-up useful ho sakta hai. Individual requirement ke according aftercare aur follow-up guidance par discussion kiya ja sakta hai.
                    </div>
                </details>

                <!-- Hindi FAQ 16 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">16. Kya har person ke liye same recovery programme hota hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Nahi. Addiction history, behaviour, family situation aur recovery needs person-to-person different ho sakti hain. Isi liye practical recovery plan individual situation ko dhyan mein rakhkar samajhna chahiye.
                    </div>
                </details>

                <!-- Hindi FAQ 17 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">17. Kya NAV JAGRAN FOUNDATION sirf male residents ke liye hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Haan. NAV JAGRAN FOUNDATION ka residential rehabilitation programme male residents ke liye hai.
                    </div>
                </details>

                <!-- Hindi FAQ 18 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">18. Ranchi mein Nasha Mukti Kendra choose karte samay family ko kya dekhna chahiye?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family ko sirf promises ya advertisements par depend nahi karna chahiye. Centre ka actual environment, staff, counselling process, medical support, daily routine, documentation aur aftercare arrangements ke baare mein pehle proper information lena important hai.
                    </div>
                </details>

                <!-- Hindi FAQ 19 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">19. Admission ke liye family ko kya information deni chahiye?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family ko addiction history, alcohol/drug use ki information, current medicines, previous treatment, medical problems aur emergency contact jaise relevant details honestly share karni chahiye. Accurate information se centre ko resident ki needs samajhne mein help milti hai.
                    </div>
                </details>

                <!-- Hindi FAQ 20 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">20. NAV JAGRAN FOUNDATION ka main objective kya hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Hamari koshish ek structured aur supportive environment provide karna hai jahan resident apni addiction ko samajhne, recovery routine develop karne aur sober life ki taraf badhne par focus kar sake.
                    </div>
                </details>

                <!-- Hindi FAQ 21 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">21. Kya nasha mukti ka result har person mein same hota hai?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Nahi. Recovery ka result person ki commitment, addiction history, family support, treatment participation aur kai other factors par depend karta hai. Isliye koi bhi genuine centre guaranteed recovery ka promise nahi kar sakta.
                    </div>
                </details>

                <!-- Hindi FAQ 22 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">22. Nasha Mukti Kendra mein admission lene se pehle family ko kya karna chahiye?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        Family ko centre se directly baat karke programme, charges, facilities, medical arrangements, visiting rules, admission process aur discharge/aftercare policy ke baare mein clear information leni chahiye. Kisi bhi important decision se pehle details samajhna zaroori hai.
                    </div>
                </details>
            </div>
        </div>

        <!-- Call to Action Box -->
        <div style="background: #fff; padding: 32px 24px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; margin-top: 45px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
            <div style="width: 50px; height: 50px; background: rgba(39, 174, 96, 0.1); color: var(--primary, #27ae60); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 12px;">
                <i class="fas fa-headset"></i>
            </div>
            <h3 style="font-size: 1.3rem; color: var(--dark, #1e293b); margin-bottom: 8px; font-weight: 700;">Still have questions?</h3>
            <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 20px; max-width: 500px; margin-left: auto; margin-right: auto;">If your queries are not listed above, please feel free to call our 24/7 confidential counseling helpline.</p>
            <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                <a href="tel:+919939716915" class="btn btn-primary" style="padding: 10px 24px; border-radius: 30px; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-phone-alt"></i> +91 99397 16915
                </a>
                <a href="<?= BASE_URL ?>contact" class="btn btn-outline" style="padding: 10px 24px; border-radius: 30px; font-size: 0.95rem; border: 1px solid #cbd5e1; color: #475569; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> Contact Helpdesk
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Interactive Filter & Search Script -->
<script>
function filterFaqCategory(category, btn) {
    // Update active button state
    document.querySelectorAll('.faq-tab-btn').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');

    // Reset search input
    var searchInput = document.getElementById('faqSearchInput');
    if (searchInput) searchInput.value = '';

    var englishGroup = document.getElementById('group-english');
    var hindiGroup = document.getElementById('group-hindi');
    var noResults = document.getElementById('noFaqResults');
    if (noResults) noResults.style.display = 'none';

    // Show/hide groups based on category
    if (category === 'all') {
        if (englishGroup) englishGroup.style.display = 'block';
        if (hindiGroup) hindiGroup.style.display = 'block';
    } else if (category === 'english') {
        if (englishGroup) englishGroup.style.display = 'block';
        if (hindiGroup) hindiGroup.style.display = 'none';
    } else if (category === 'hindi') {
        if (englishGroup) englishGroup.style.display = 'none';
        if (hindiGroup) hindiGroup.style.display = 'block';
    }

    // Reset all items display
    document.querySelectorAll('.faq-item').forEach(function(item) {
        item.style.display = '';
    });
}

function searchFaqs() {
    var query = document.getElementById('faqSearchInput').value.toLowerCase().trim();
    var allItems = document.querySelectorAll('.faq-item');
    var englishGroup = document.getElementById('group-english');
    var hindiGroup = document.getElementById('group-hindi');
    var noResults = document.getElementById('noFaqResults');

    var activeTab = document.querySelector('.faq-tab-btn.active');
    var activeCategory = activeTab ? activeTab.getAttribute('data-filter') : 'all';

    var totalVisible = 0;
    var englishVisible = 0;
    var hindiVisible = 0;

    allItems.forEach(function(item) {
        var question = item.querySelector('.faq-q-text') ? item.querySelector('.faq-q-text').innerText.toLowerCase() : '';
        var answer = item.querySelector('.faq-content') ? item.querySelector('.faq-content').innerText.toLowerCase() : '';
        var parentGroup = item.closest('.faq-group-wrapper');
        var groupType = parentGroup ? parentGroup.getAttribute('data-section') : '';

        var matchesCategory = (activeCategory === 'all' || activeCategory === groupType);
        var matchesSearch = (query === '' || question.indexOf(query) !== -1 || answer.indexOf(query) !== -1);

        if (matchesCategory && matchesSearch) {
            item.style.display = '';
            totalVisible++;
            if (groupType === 'english') englishVisible++;
            if (groupType === 'hindi') hindiVisible++;
            // Auto open matching items when searching
            if (query !== '') {
                item.setAttribute('open', 'true');
            }
        } else {
            item.style.display = 'none';
        }
    });

    // Handle section headers visibility
    if (englishGroup) {
        englishGroup.style.display = (englishVisible > 0) ? 'block' : 'none';
    }
    if (hindiGroup) {
        hindiGroup.style.display = (hindiVisible > 0) ? 'block' : 'none';
    }

    // Show/hide no results message
    if (noResults) {
        noResults.style.display = (totalVisible === 0) ? 'block' : 'none';
    }
}
</script>

<!-- FAQ Schema JSON-LD for Search Engines -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is Nav Jagran Foundation and what services does it offer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Nav Jagran Foundation is a leading, medically supervised rehabilitation and de-addiction center located in Ranchi, Jharkhand. We are dedicated to helping individuals overcome dependency on alcohol, drugs, tobacco, and other harmful substances through detoxification, counseling, and holistic care."
      }
    },
    {
      "@type": "Question",
      "name": "Which types of substance abuse and addictions are treated at your center?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We specialize in treating alcohol dependency, drug addiction (cannabis, prescription medications, brown sugar, opioids, etc.), tobacco and nicotine dependency, and behavioral disorders."
      }
    },
    {
      "@type": "Question",
      "name": "How long does the recovery and rehabilitation program typically last?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our residential rehabilitation program standardly ranges from 90 to 180 days (3 to 6 months), customized to the individual's needs."
      }
    },
    {
      "@type": "Question",
      "name": "Nasha Mukti Kendra mein kin logon ko admission diya jata hai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "NAV JAGRAN FOUNDATION mein un purushon ko rehabilitation support diya jata hai jo alcohol, drugs ya kisi anya nasha sambandhi problem se recovery ki taraf badhna chahte hain. Admission se pehle vyakti ki situation ko samajhna zaroori hota hai."
      }
    },
    {
      "@type": "Question",
      "name": "Kya family member khud se admission kara sakta hai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Family pehle centre se baat karke poori information le sakti hai. Admission ka decision vyakti ki condition, requirement aur centre ki assessment ke according kiya jata hai."
      }
    },
    {
      "@type": "Question",
      "name": "Nasha chhodne ke liye rehabilitation centre mein kitna samay rehna padta hai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Har person ke liye duration same nahi hota. Recovery ki progress, addiction ki severity aur individual needs ke according stay period decide kiya jata hai. Isliye bina assessment ke fixed duration batana sahi nahi hoga."
      }
    },
    {
      "@type": "Question",
      "name": "Kya NAV JAGRAN FOUNDATION sirf male residents ke liye hai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Haan. NAV JAGRAN FOUNDATION ka residential rehabilitation programme male residents ke liye hai."
      }
    }
  ]
}
</script>

