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
            <h2 style="font-size: 2rem; color: var(--dark, #1e293b); margin-bottom: 12px; font-weight: 700;">Have Any Questions? / अक्सर पूछे जाने वाले प्रश्न</h2>
            <p style="color: #64748b; font-size: 0.98rem; line-height: 1.6; max-width: 620px; margin: 0 auto;">Select a category or search below to find instant answers about Nav Jagran Foundation's rehabilitation process.</p>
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
                    हिंदी प्रश्नोत्तर (Hindi FAQs) <span class="tab-badge">22</span>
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
                font-size: 1.2rem;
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
                padding: 15px 20px;
                font-size: 0.98rem;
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
                line-height: 1.55;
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
                font-size: 0.94rem;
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
            <h4 style="font-size: 1.1rem; color: #334155; margin-bottom: 5px;">No matching questions found / कोई प्रश्न नहीं मिला</h4>
            <p style="font-size: 0.9rem; margin: 0;">Try searching with different keywords or select a category above.</p>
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
                <h3>हिंदी में पूछे जाने वाले प्रश्न (Hindi FAQs)</h3>
                <span class="lang-tag hindi-tag">हिंदी (22)</span>
            </div>

            <div class="faq-list">
                <!-- Hindi FAQ 1 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">1. नशा मुक्ति केंद्र में किन लोगों को प्रवेश (एडमिशन) दिया जाता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        नव जागरण फाउंडेशन (NAV JAGRAN FOUNDATION) में उन पुरुषों को पुनर्वास (Rehabilitation) सहायता दी जाती है जो शराब (अल्कोहल), ड्रग्स या किसी अन्य नशा संबंधी समस्या से उबरकर रिकवरी की ओर बढ़ना चाहते हैं। प्रवेश से पहले व्यक्ति की शारीरिक व मानसिक स्थिति का मूल्यांकन करना आवश्यक होता है।
                    </div>
                </details>

                <!-- Hindi FAQ 2 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">2. क्या परिवार के सदस्य खुद से मरीज का एडमिशन करा सकते हैं?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, परिवार के सदस्य पहले केंद्र से संपर्क करके पूरी जानकारी प्राप्त कर सकते हैं। एडमिशन का निर्णय व्यक्ति की वर्तमान स्थिति, आवश्यकताओं और केंद्र के मूल्यांकन (Assessment) के आधार पर लिया जाता है।
                    </div>
                </details>

                <!-- Hindi FAQ 3 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">3. नशा मुक्ति और पुनर्वास के लिए केंद्र में कितना समय रहना पड़ता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हर व्यक्ति के लिए रहने की अवधि समान नहीं होती है। रिकवरी की प्रगति, लत की गंभीरता और व्यक्तिगत आवश्यकताओं के आधार पर रहने का समय तय किया जाता है। इसलिए बिना प्रारंभिक मूल्यांकन के कोई निश्चित समय-सीमा तय करना उचित नहीं होगा।
                    </div>
                </details>

                <!-- Hindi FAQ 4 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">4. केंद्र में रिकवरी और उपचार के दौरान क्या-क्या गतिविधियां होती हैं?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        दैनिक दिनचर्या में व्यक्तिगत व ग्रुप काउंसलिंग, रिकवरी से संबंधित चर्चाएं, पठन सत्र (Reading sessions), सामूहिक गतिविधियां, आत्म-चिंतन और 12-स्टेप आधारित रिकवरी कार्यक्रम शामिल होते हैं। इस दिनचर्या का मुख्य उद्देश्य अनुशासन और रिकवरी पर ध्यान केंद्रित करना है।
                    </div>
                </details>

                <!-- Hindi FAQ 5 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">5. क्या केंद्र में काउंसलिंग (परामर्श) की सुविधा भी होती है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, काउंसलिंग इस रिकवरी प्रक्रिया का सबसे महत्वपूर्ण हिस्सा है। इसके अंतर्गत व्यक्ति की मानसिक स्थिति को समझने, पारिवारिक चिंताओं, व्यवहार परिवर्तन और रिकवरी में आने वाली चुनौतियों पर विस्तार से चर्चा की जाती है।
                    </div>
                </details>

                <!-- Hindi FAQ 6 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">6. क्या केंद्र में 12-स्टेप (12-Step) रिकवरी प्रोग्राम का पालन किया जाता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, हमारे केंद्र में 12-स्टेप आधारित रिकवरी पद्धति को कार्यक्रम का एक अनिवार्य हिस्सा माना जाता है। इसके माध्यम से मरीज को अपनी लत, व्यवहार और जीवनशैली में सकारात्मक सुधार लाने में पूरी सहायता मिलती है।
                    </div>
                </details>

                <!-- Hindi FAQ 7 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">7. क्या शराब (अल्कोहल) और ड्रग्स दोनों प्रकार की लत के लिए एडमिशन हो सकता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, हमारे केंद्र में शराब और नशीली दवाओं (ड्रग्स) दोनों प्रकार की लत से पीड़ित व्यक्तियों के लिए पुनर्वास सहायता उपलब्ध है। चूंकि प्रत्येक मामला अलग होता है, इसलिए प्रवेश से पहले उचित चर्चा और मूल्यांकन जरूरी होता है।
                    </div>
                </details>

                <!-- Hindi FAQ 8 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">8. क्या नशा छोड़ने के बाद दोबारा लत लगने (रिलैप्स) की संभावना होती है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        रिकवरी एक सतत और निरंतर चलने वाली प्रक्रिया है। रिलैप्स (Relapse) का जोखिम व्यक्ति की मानसिक स्थिति और मिलने वाले सपोर्ट पर निर्भर करता है। इसी कारण काउंसलिंग, अनुशासित दिनचर्या, मजबूत सपोर्ट सिस्टम और नियमित फॉलो-अप को अत्यंत महत्वपूर्ण माना जाता है।
                    </div>
                </details>

                <!-- Hindi FAQ 9 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">9. रिकवरी प्रक्रिया में परिवार कैसे मदद कर सकता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        परिवार का सकारात्मक और धैर्यपूर्ण दृष्टिकोण बहुत आवश्यक होता है। रिकवरी के दौरान अनावश्यक दबाव बनाने या पुरानी बातों को बार-बार दोहराने के बजाय सकारात्मक बातचीत करना और विशेषज्ञों के मार्गदर्शन का पालन करना सबसे अधिक मददगार होता है।
                    </div>
                </details>

                <!-- Hindi FAQ 10 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">10. क्या एडमिशन से पहले केंद्र का दौरा (Visit) किया जा सकता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, परिवार के सदस्य केंद्र पर आकर उपलब्ध सुविधाओं, दैनिक दिनचर्या और उपचार कार्यक्रम के बारे में प्रत्यक्ष जानकारी प्राप्त कर सकते हैं। विजिट करने से पहले फोन पर समय की पुष्टि (Confirm) करना बेहतर रहेगा।
                    </div>
                </details>

                <!-- Hindi FAQ 11 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">11. क्या उपचार के दौरान दवाइयां भी दी जाती हैं?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        दवाइयों की आवश्यकता व्यक्ति की चिकित्सकीय स्थिति (Medical condition) पर निर्भर करती है। दवाओं के मामले में योग्य चिकित्सकों (Doctors) की सलाह को ही प्राथमिकता दी जाती है। केंद्र चिकित्सकीय परामर्श के बिना किसी भी दवा को रिकवरी का विकल्प नहीं मानता।
                    </div>
                </details>

                <!-- Hindi FAQ 12 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">12. अल्कोहल विड्रॉल (शराब छोड़ने पर होने वाले लक्षणों) के समय क्या करना चाहिए?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        अल्कोहल विड्रॉल के समय कुछ लोगों में गंभीर स्वास्थ्य संबंधी जटिलताएं हो सकती हैं। गंभीर लक्षण दिखने पर घर पर खुद से इलाज करने के बजाय योग्य डॉक्टर, आपातकालीन चिकित्सा सेवा या पुनर्वास केंद्र से तुरंत चिकित्सीय सहायता लेनी चाहिए।
                    </div>
                </details>

                <!-- Hindi FAQ 13 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">13. क्या मरीज को केंद्र में दैनिक दिनचर्या का सख्ती से पालन करना होता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, एक संरचित और अनुशासित दिनचर्या रिकवरी के माहौल का एक महत्वपूर्ण अंग है। इसमें सुबह जागने, भोजन, सत्र, पठन, सामूहिक गतिविधियां, काउंसलिंग और आराम का एक निश्चित व संतुलित समय निर्धारित होता है।
                    </div>
                </details>

                <!-- Hindi FAQ 14 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">14. क्या परिवार के सदस्य केंद्र में भर्ती मरीज से मिल सकते हैं?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        परिवार से मिलने के नियम केंद्र के निर्धारित शेड्यूल और मरीज की रिकवरी स्थिति के अनुसार तय होते हैं। मुलाकात के लिए आने से पहले केंद्र से वर्तमान विजिटिंग गाइडलाइन्स की पुष्टि करना सबसे उचित रहता है।
                    </div>
                </details>

                <!-- Hindi FAQ 15 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">15. क्या रिकवरी प्रोग्राम पूरा होने के बाद भी सहायता (आफ्टरकेयर सपोर्ट) मिलती है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, केंद्र से डिस्चार्ज होने के बाद भी निरंतर रिकवरी के लिए फॉलो-अप बहुत लाभकारी होता है। व्यक्ति की आवश्यकतानुसार आफ्टरकेयर (Aftercare) और नियमित मार्गदर्शन प्रदान किया जाता है ताकि वह दोबारा लत में न पड़े।
                    </div>
                </details>

                <!-- Hindi FAQ 16 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">16. क्या प्रत्येक व्यक्ति के लिए एक जैसा ही रिकवरी प्रोग्राम होता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        नहीं, नशे का इतिहास, व्यवहार, पारिवारिक पृष्ठभूमि और रिकवरी की आवश्यकताएं हर व्यक्ति की अलग-अलग होती हैं। इसीलिए प्रत्येक व्यक्ति की स्थिति को ध्यान में रखकर व्यक्तिगत रिकवरी योजना तैयार की जाती है।
                    </div>
                </details>

                <!-- Hindi FAQ 17 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">17. क्या नव जागरण फाउंडेशन केवल पुरुष मरीजों के लिए है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हाँ, नव जागरण फाउंडेशन (NAV JAGRAN FOUNDATION) का आवासीय पुनर्वास कार्यक्रम (Residential Rehabilitation Programme) केवल पुरुष मरीजों के लिए समर्पित है।
                    </div>
                </details>

                <!-- Hindi FAQ 18 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">18. रांची में नशा मुक्ति केंद्र चुनते समय परिवार को किन बातों का ध्यान रखना चाहिए?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        परिवार को केवल विज्ञापनों या वादों पर निर्भर नहीं रहना चाहिए। केंद्र का वास्तविक माहौल, अनुभवी स्टाफ, काउंसलिंग प्रक्रिया, डॉक्टरी सहायता, दैनिक दिनचर्या, उचित डॉक्यूमेंटेशन और आफ्टरकेयर व्यवस्था के बारे में पहले पूरी जानकारी लेना अत्यंत आवश्यक है।
                    </div>
                </details>

                <!-- Hindi FAQ 19 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">19. एडमिशन के समय परिवार को मरीज के बारे में क्या-क्या जानकारी देनी चाहिए?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        परिवार को नशे का इतिहास, वर्तमान दवाएं, पूर्व में किए गए इलाज, अन्य स्वास्थ्य समस्याएं और आपातकालीन संपर्क विवरण ईमानदारी से साझा करना चाहिए। सही जानकारी से केंद्र को मरीज की आवश्यकताओं के अनुसार सही देखभाल योजना बनाने में मदद मिलती है।
                    </div>
                </details>

                <!-- Hindi FAQ 20 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">20. नव जागरण फाउंडेशन का मुख्य उद्देश्य क्या है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        हमारा मुख्य उद्देश्य एक अनुशासित, सुरक्षित और सहयोगात्मक वातावरण प्रदान करना है, जहाँ मरीज अपनी लत को समझ सके, स्वस्थ दिनचर्या विकसित कर सके और एक नशामुक्त व सम्मानजनक जीवन की ओर अग्रसर हो सके।
                    </div>
                </details>

                <!-- Hindi FAQ 21 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">21. क्या नशा मुक्ति का परिणाम हर व्यक्ति में एक समान होता है?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        नहीं, रिकवरी का परिणाम व्यक्ति के संकल्प, नशे के इतिहास, पारिवारिक सहयोग और उपचार में भागीदारी जैसे कई कारकों पर निर्भर करता है। इसीलिए कोई भी प्रामाणिक केंद्र 100% गारंटीकृत परिणाम का दावा नहीं कर सकता।
                    </div>
                </details>

                <!-- Hindi FAQ 22 -->
                <details class="faq-item">
                    <summary class="faq-question">
                        <span class="faq-q-text">22. नशा मुक्ति केंद्र में एडमिशन लेने से पहले परिवार को क्या करना चाहिए?</span>
                        <i class="fas fa-chevron-down faq-icon-arrow"></i>
                    </summary>
                    <div class="faq-content">
                        परिवार को केंद्र से सीधे संपर्क करके उपचार कार्यक्रम, शुल्क (Charges), सुविधाएं, मेडिकल व्यवस्था, मिलने के नियम (Visiting rules), एडमिशन प्रक्रिया और डिस्चार्ज/आफ्टरकेयर नीतियों के बारे में स्पष्ट जानकारी प्राप्त करनी चाहिए।
                    </div>
                </details>
            </div>
        </div>

        <!-- Call to Action Box -->
        <div style="background: #fff; padding: 32px 24px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; margin-top: 45px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
            <div style="width: 50px; height: 50px; background: rgba(39, 174, 96, 0.1); color: var(--primary, #27ae60); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 12px;">
                <i class="fas fa-headset"></i>
            </div>
            <h3 style="font-size: 1.3rem; color: var(--dark, #1e293b); margin-bottom: 8px; font-weight: 700;">क्या आपके पास अन्य प्रश्न हैं?</h3>
            <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 20px; max-width: 500px; margin-left: auto; margin-right: auto;">यदि आपका प्रश्न ऊपर सूचीबद्ध नहीं है, तो कृपया हमारे 24/7 निःशुल्क और गोपनीय परामर्श हेल्पलाइन पर संपर्क करें।</p>
            <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                <a href="tel:+919939716915" class="btn btn-primary" style="padding: 10px 24px; border-radius: 30px; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-phone-alt"></i> +91 99397 16915
                </a>
                <a href="<?= BASE_URL ?>contact" class="btn btn-outline" style="padding: 10px 24px; border-radius: 30px; font-size: 0.95rem; border: 1px solid #cbd5e1; color: #475569; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> संपर्क करें (Contact Us)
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
      "name": "नशा मुक्ति केंद्र में किन लोगों को प्रवेश (एडमिशन) दिया जाता है?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "नव जागरण फाउंडेशन (NAV JAGRAN FOUNDATION) में उन पुरुषों को पुनर्वास (Rehabilitation) सहायता दी जाती है जो शराब (अल्कोहल), ड्रग्स या किसी अन्य नशा संबंधी समस्या से उबरकर रिकवरी की ओर बढ़ना चाहते हैं।"
      }
    },
    {
      "@type": "Question",
      "name": "क्या परिवार के सदस्य खुद से मरीज का एडमिशन करा सकते हैं?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "हाँ, परिवार के सदस्य पहले केंद्र से संपर्क करके पूरी जानकारी प्राप्त कर सकते हैं। एडमिशन का निर्णय व्यक्ति की वर्तमान स्थिति, आवश्यकताओं और केंद्र के मूल्यांकन (Assessment) के आधार पर लिया जाता है।"
      }
    },
    {
      "@type": "Question",
      "name": "नशा मुक्ति और पुनर्वास के लिए केंद्र में कितना समय रहना पड़ता है?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "हर व्यक्ति के लिए रहने की अवधि समान नहीं होती है। रिकवरी की प्रगति, लत की गंभीरता और व्यक्तिगत आवश्यकताओं के आधार पर रहने का समय तय किया जाता है।"
      }
    },
    {
      "@type": "Question",
      "name": "क्या नव जागरण फाउंडेशन केवल पुरुष मरीजों के लिए है?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "हाँ, नव जागरण फाउंडेशन (NAV JAGRAN FOUNDATION) का आवासीय पुनर्वास कार्यक्रम (Residential Rehabilitation Programme) केवल पुरुष मरीजों के लिए समर्पित है।"
      }
    }
  ]
}
</script>

