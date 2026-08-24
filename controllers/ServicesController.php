<?php
// controllers/ServicesController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_once __DIR__ . '/../models/SettingModel.php';

class ServicesController extends Controller {
    private function autoUpdateServices() {
        try {
            $db = Database::getInstance();
            $checkStmt = $db->prepare("SELECT content FROM services WHERE slug = :slug");
            $checkStmt->execute(['slug' => 'drug-addiction']);
            $currentContent = $checkStmt->fetchColumn();
            
            if (!$currentContent || strpos($currentContent, 'Full details about our drug') !== false) {
                $servicesToUpdate = [
                    [
                        'slug' => 'alcohol-addiction',
                        'title' => 'Alcohol Addiction Treatment',
                        'description' => 'Comprehensive recovery programs for alcohol dependency including detox, therapy, and counseling.',
                        'content' => '<h2>Alcohol Treatment in Ranchi at Nav Jagran Foundation</h2>
<p>Alcohol addiction is a serious health condition that can affect a person\'s physical health, mental well-being, relationships, and overall quality of life. Overcoming addiction requires professional care, emotional support, and a structured rehabilitation program. At Nav Jagran Foundation, we are committed to providing compassionate and evidence-based alcohol treatment in Ranchi, helping individuals regain control of their lives and achieve long-term recovery. We serve individuals looking for a trusted Nasha Mukti Kendra Ranchi, offering comprehensive rehabilitation services designed to support lasting sobriety.</p>

<h3>Personalized Alcohol Treatment Programs</h3>
<p>Every person\'s journey through addiction is different, which is why our team develops customized treatment plans based on individual needs. Our experienced doctors, psychologists, and counselors carefully evaluate each person\'s medical history, addiction severity, and recovery goals before creating a personalized rehabilitation program. This individualized approach helps improve treatment outcomes while supporting long-term recovery.</p>

<h3>Safe and Medically Supervised Detoxification</h3>
<p>The first step in successful recovery often begins with detoxification. At Nav Jagran Foundation, our medical professionals provide safe and supervised detox services, ensuring withdrawal symptoms are managed with proper medical care and continuous monitoring. Our goal is to make the detoxification process as safe and comfortable as possible, allowing individuals to begin their recovery with confidence.</p>

<h3>Counseling and Behavioral Therapy</h3>
<p>Professional counseling plays a vital role in overcoming alcohol addiction. Our rehabilitation programs include Cognitive Behavioral Therapy (CBT), one-on-one counseling, group therapy, motivational enhancement therapy, and family counseling. These therapies help individuals understand the root causes of addiction, manage stress effectively, develop healthier habits, and strengthen emotional resilience. Family counseling also helps rebuild trust and encourages a supportive home environment for long-term recovery.</p>

<h3>Holistic Healing for Complete Recovery</h3>
<p>Recovery is not only about quitting alcohol but also about improving overall well-being. At Nav Jagran Foundation, we integrate yoga, meditation, mindfulness practices, recreational activities, and wellness sessions into our rehabilitation programs. These holistic therapies promote emotional balance, reduce anxiety, improve physical health, and encourage positive lifestyle changes that support lifelong sobriety.</p>',
                        'image' => 'uploads/services/service1.jpg'
                    ],
                    [
                        'slug' => 'drug-addiction',
                        'title' => 'Drug Addiction Treatment',
                        'description' => 'Specialized rehabilitation programs for substance dependency, focus on sustainable recovery and emotional well-being.',
                        'content' => '<h2>Drug Addiction Treatment in Ranchi</h2>
<p>Nav Jagran Foundation is dedicated to helping individuals overcome drug addiction through compassionate care, professional guidance, and personalized rehabilitation programs. If you are searching for effective Drug Addiction Treatment in Ranchi, our experienced team is committed to supporting you or your loved one at every stage of recovery. As the Best Nasha Mukti Kendra Ranchi, we focus on treating addiction with a holistic approach that addresses both physical dependence and emotional well-being.</p>
<p>Drug addiction can affect every aspect of life, including health, family relationships, education, career, and mental wellness. At Nav Jagran Foundation, we believe recovery is possible when treatment is combined with the right support, counseling, and a structured rehabilitation program. Our goal is to help every individual regain confidence, rebuild relationships, and lead a healthy, drug-free life.</p>

<h3>Comprehensive Drug Addiction Treatment</h3>
<p>Our rehabilitation program is designed to provide complete support throughout the recovery journey. Every patient receives a personalized treatment plan based on their addiction history, medical condition, and recovery goals. We create a safe and positive environment where individuals can focus on healing without judgment.</p>
<p>Our treatment services include:</p>
<ul>
  <li>Individual assessment and personalized recovery plans</li>
  <li>Safe detoxification support</li>
  <li>One-on-one counseling sessions</li>
  <li>Group therapy and motivational programs</li>
  <li>Family counseling and education</li>
  <li>Behavioral and psychological therapy</li>
  <li>Relapse prevention strategies</li>
  <li>Aftercare and recovery support</li>
</ul>

<h3>Why Choose Nav Jagran Foundation?</h3>
<p>Choosing the right rehabilitation centre is one of the most important decisions for successful recovery. Nav Jagran Foundation has earned the trust of many families by providing professional treatment, compassionate care, and continuous support. As the Best Nasha Mukti Kendra Ranchi, we focus on treating the root causes of addiction while helping individuals build a healthier lifestyle.</p>
<p>Our experienced counselors and rehabilitation specialists work closely with patients to improve their physical, emotional, and mental well-being. We also encourage family participation because the support of loved ones plays a vital role in long-term recovery.</p>

<h3>Personalized Care for Lasting Recovery</h3>
<p>No two individuals experience addiction in the same way. That\'s why our treatment programs are tailored to meet each person\'s unique needs. We combine counseling, therapy, emotional support, and healthy lifestyle practices to help patients develop confidence and coping skills that reduce the risk of relapse.</p>
<p>At Nav Jagran Foundation, we are committed to providing Drug Addiction Treatment in Ranchi that focuses on sustainable recovery rather than temporary relief. Our structured rehabilitation programs help patients return to their families and communities with renewed purpose and confidence.</p>

<h3>Begin Your Recovery Today</h3>
<p>Taking the first step toward recovery can transform your future. If you or someone you care about is struggling with substance abuse, Nav Jagran Foundation is here to help. Recognized by many families as the Best Nasha Mukti Kendra Ranchi, we provide compassionate care, evidence-based treatment, and ongoing support for lasting recovery.</p>',
                        'image' => 'uploads/services/service2.jpg'
                    ],
                    [
                        'slug' => 'marijuana-ganja-addiction',
                        'title' => 'Marijuana Ganja Addiction',
                        'description' => 'Professional support and therapies to overcome cannabis dependency and restore mental clarity.',
                        'content' => '<h2>Marijuana (Ganja) Addiction Treatment in Ranchi</h2>
<p><strong>Regain Control of Your Life with Professional Support</strong></p>
<p>Marijuana, commonly known as Ganja, is one of the most widely used psychoactive substances. Although many people believe it is harmless, regular and long-term marijuana use can lead to addiction, affecting a person\'s physical health, mental well-being, relationships, education, and career. If marijuana use has started interfering with daily life, seeking professional help can make a significant difference.</p>
<p>Nav Jagran Foundation is committed to helping individuals overcome substance dependence through compassionate care, evidence-based treatment, and continuous recovery support. As a trusted Ranchi Nasha Mukti Kendra, we focus on treating the root causes of addiction while helping individuals build a healthier and drug-free future.</p>

<h3>What is Marijuana (Ganja) Addiction?</h3>
<p>Marijuana addiction occurs when an individual becomes dependent on cannabis and finds it difficult to stop using it despite experiencing negative consequences. Over time, the brain begins to rely on the substance, making it challenging to function normally without it. While occasional use may not lead to dependence, frequent consumption can impact memory, concentration, emotional stability, and motivation. Addiction may also increase the risk of anxiety, depression, and social isolation. Professional treatment helps individuals understand these challenges and develop healthier coping mechanisms.</p>

<h3>Common Symptoms of Marijuana Addiction</h3>
<p>Recognizing the warning signs early can improve recovery outcomes. Common symptoms include:</p>
<ul>
  <li>Strong cravings for marijuana</li>
  <li>Inability to reduce or stop consumption</li>
  <li>Poor concentration and memory</li>
  <li>Loss of interest in work, studies, or hobbies</li>
  <li>Mood swings, anxiety, or irritability</li>
  <li>Sleep disturbances and social withdrawal</li>
  <li>Declining academic or professional performance</li>
  <li>Continuing marijuana use despite personal or family problems</li>
</ul>

<h3>Causes and Risk Factors</h3>
<p>Marijuana addiction can develop due to several factors, including peer pressure, stress, depression, or lack of awareness about long-term effects. Understanding these underlying causes is essential for effective and lasting recovery.</p>

<h3>How Nav Jagran Foundation Helps</h3>
<p>At Nav Jagran Foundation, treatment goes beyond simply helping individuals stop using marijuana. Our rehabilitation programs are designed to support complete physical, emotional, and psychological recovery through personalized care.</p>
<p>Our treatment approach includes:</p>
<ul>
  <li>Individual counseling and psychological assessment</li>
  <li>Behavioral therapy (CBT)</li>
  <li>Group therapy and peer support</li>
  <li>Family counseling and stress management</li>
  <li>Relapse prevention planning and aftercare support</li>
</ul>

<h3>Why Choose Nav Jagran Foundation?</h3>
<p>Finding the right rehabilitation centre is an important step toward recovery. Nav Jagran Foundation provides a safe, supportive, and confidential environment where individuals receive professional guidance throughout their healing journey. With experienced addiction counselors, personalized plans, a holistic recovery approach, family involvement, and a focus on long-term sobriety, we are a trusted leading Ranchi Nasha Mukti Kendra.</p>',
                        'image' => 'uploads/services/service3.jpg'
                    ],
                    [
                        'slug' => 'heroin-addiction',
                        'title' => 'Heroin Addiction Treatment',
                        'description' => 'Comprehensive clinical detox, behavioral therapies, and post-rehab support for heroin recovery.',
                        'content' => '<h2>Heroin Addiction Treatment in Ranchi</h2>
<p>Heroin addiction is a serious substance use disorder that affects an individual\'s physical health, mental well-being, relationships, and quality of life. Without timely treatment, heroin dependence can lead to severe medical complications, emotional distress, and social isolation. At Nav Jagran Foundation, we provide professional and compassionate Heroin Addiction Treatment in Ranchi, helping individuals overcome addiction through personalized rehabilitation programs and continuous recovery support.</p>
<p>Recognized as a trusted Jharkhand Nasha Mukti Kendra, Nav Jagran Foundation offers a safe, confidential, and supportive environment where individuals receive comprehensive care from experienced medical professionals, psychologists, and addiction counselors. Our goal is not only to help patients stop using heroin but also to rebuild their confidence, improve their mental health, and prepare them for a healthy, addiction-free future.</p>

<h3>Professional Heroin Rehabilitation Services</h3>
<p>Heroin addiction affects every person differently, which is why our treatment approach is designed according to the individual\'s medical condition, addiction history, and recovery goals. Every rehabilitation program focuses on treating both the physical dependence and the psychological causes of addiction.</p>
<p>Our treatment services include medically supervised detoxification, psychological counseling, behavioral therapy, individual counseling, group therapy, family counseling, relapse prevention planning, and post-rehabilitation support. This integrated approach helps patients recover safely while developing the skills needed to maintain long-term sobriety.</p>

<h3>Personalized Recovery Programs</h3>
<p>At Nav Jagran Foundation, every patient receives an individualized treatment plan based on a detailed assessment conducted by our rehabilitation specialists. Our team closely monitors the patient\'s progress and makes necessary adjustments to ensure effective recovery. Our programs focus on physical health, emotional stability, self-discipline, stress management, and healthy lifestyle habits.</p>

<h3>Why Choose Nav Jagran Foundation?</h3>
<p>Choosing the right rehabilitation centre can significantly influence recovery outcomes. Nav Jagran Foundation has earned the trust of individuals and families by providing professional addiction treatment with compassion and dedication. We offer experienced rehabilitation specialists, personalized treatment plans, medically supervised care, qualified counselors, holistic therapy programs, family support, and continued aftercare assistance.</p>
<p>Our mission is to help every patient achieve lasting freedom from heroin addiction through structured treatment, emotional healing, and continuous professional support.</p>

<h3>Begin Your Recovery Journey Today</h3>
<p>Recovery from heroin addiction is possible with the right treatment and professional guidance. If you or someone you love is struggling with heroin dependence, early intervention can make a significant difference. Nav Jagran Foundation provides comprehensive rehabilitation services that address both the physical and psychological aspects of addiction, helping individuals build healthier and more fulfilling lives.</p>',
                        'image' => 'uploads/services/service5.jpg'
                    ],
                    [
                        'slug' => 'whitener-addiction',
                        'title' => 'Whitener Addiction Treatment',
                        'description' => 'Specialized programs for inhalant abuse, focusing on cognitive recovery and neurological wellness.',
                        'content' => '<h2>Whitener Addiction Treatment in Ranchi</h2>
<p><strong>Regain Control of Your Life with Nav Jagran Foundation</strong></p>
<p>Whitener addiction is a serious form of substance abuse that can affect a person\'s physical health, mental well-being, relationships, and overall quality of life. Many people underestimate the dangers of inhaling correction fluid, but regular use can lead to addiction, brain damage, emotional instability, and long-term health complications. At Nav Jagran Foundation, we provide compassionate and professional Whitener Addiction Treatment in Ranchi to help individuals recover safely and confidently.</p>
<p>As a trusted nasha chudao kendra Ranchi, our rehabilitation programs are designed to treat both the physical dependence and the psychological causes of addiction. We focus on complete recovery by combining medical support, counseling, behavioral therapies, and continuous motivation, helping every individual achieve a healthier and addiction-free future.</p>

<h3>Comprehensive Whitener Addiction Treatment</h3>
<p>At Nav Jagran Foundation, we understand that every person\'s recovery journey is unique. Our experienced team evaluates each patient\'s condition before creating a personalized treatment plan that addresses their specific needs. Our goal is to provide a safe, supportive, and structured environment where patients can recover with dignity and confidence.</p>
<p>Our treatment services include medically supervised detoxification, individual counseling, group therapy, behavioral therapy, family counseling, relapse prevention programs, stress management, and aftercare support. These evidence-based treatment methods help individuals overcome addiction while rebuilding their confidence, emotional stability, and social relationships.</p>

<h3>Personalized Care for Long-Term Recovery</h3>
<p>Whitener addiction affects every individual differently. Some may struggle with anxiety, depression, mood swings, memory loss, or aggressive behavior, while others experience social isolation and declining academic or professional performance. At Nav Jagran Foundation, we provide personalized rehabilitation programs that address these challenges through professional counseling, therapeutic activities, and emotional support.</p>
<p>Our rehabilitation approach includes yoga, meditation, motivational sessions, life skills training, recreational activities, and relapse prevention strategies. These therapies help patients develop healthy coping mechanisms and reduce the risk of returning to substance abuse after completing treatment. We encourage family involvement throughout the recovery process because emotional support from loved ones plays an important role in achieving lasting success.</p>',
                        'image' => 'uploads/services/service4.jpg'
                    ],
                    [
                        'slug' => 'cocaine-addiction',
                        'title' => 'Cocaine Addiction Treatment',
                        'description' => 'Intensive therapies and medically managed detox programs to overcome stimulant addiction.',
                        'content' => '<h2>Cocaine Addiction Treatment in Ranchi</h2>
<p>Cocaine is a powerful, highly addictive stimulant drug that directly affects the brain\'s reward pathways. Over overcoming cocaine dependency requires intensive psychological therapy, medical supervision, and continuous peer support. At Nav Jagran Foundation, we provide specialized Cocaine Addiction Treatment in Ranchi, guiding individuals through detox and behavioral therapy to reclaim their lives.</p>

<h3>Scientific and Behavioral Therapy</h3>
<p>Stimulant recovery relies heavily on behavioral therapy to rewire cognitive habits. Our counselors employ Cognitive Behavioral Therapy (CBT) and Motivational Interviewing to identify triggers, build coping skills, and cultivate healthy habits. We also conduct group therapies and family support sessions to create a robust circle of care for long-term sobriety.</p>

<h3>Medically Monitored Support</h3>
<p>While cocaine withdrawal is primarily psychological, patients often experience intense fatigue, anxiety, depression, and severe cravings. Our medical staff is available 24/7 to manage these symptoms and ensure the recovery environment is safe, encouraging, and supportive.</p>',
                        'image' => 'uploads/services/service6.jpg'
                    ],
                    [
                        'slug' => 'detoxification',
                        'title' => 'Detoxification Programs',
                        'description' => 'Safe, clinical detox programs under doctor supervision to manage substance withdrawal safely.',
                        'content' => '<h2>Clinical Detoxification Programs in Ranchi</h2>
<p>Detoxification is the crucial first step in any successful rehabilitation program. Cleansing the body of toxic substances under the supervision of experienced doctors and nurses ensures that withdrawal symptoms are managed safely and comfortably. At Nav Jagran Foundation, we provide specialized Detoxification Programs in Ranchi to prepare patients physically and mentally for long-term therapy.</p>

<h3>24/7 Medical Supervision</h3>
<p>Sudden cessation of drugs or alcohol can lead to severe withdrawal symptoms, some of which can be life-threatening. Our clinical team closely monitors vital signs, manages symptoms with safe medications, and ensures patients remain physically stable during this critical phase.</p>

<h3>Comfortable and Healing Environment</h3>
<p>We believe that physical comfort supports emotional healing. Our detox facility is equipped with clean residential amenities, balanced nutrition, and supportive staff to help patients transition smoothly from dependency to active therapy.</p>',
                        'image' => 'uploads/services/service7.jpg'
                    ],
                    [
                        'slug' => 'depression-treatment',
                        'title' => 'Depression Treatment',
                        'description' => 'Professional psychiatric support, cognitive therapies, and wellness routines to restore mental health.',
                        'content' => '<h2>Professional Depression & Mental Health Treatment in Ranchi</h2>
<p>Depression is a medical condition that affects how you feel, think, and handle daily activities. It is often closely linked to substance abuse, as individuals may use drugs or alcohol to self-medicate. At Nav Jagran Foundation, we offer compassionate and evidence-based Depression Treatment in Ranchi to help patients heal from both emotional distress and mental exhaustion.</p>

<h3>Psychiatric Consultation and Therapy</h3>
<p>Our treatment programs integrate regular psychiatric reviews, Cognitive Behavioral Therapy (CBT), and counseling sessions. We focus on identifying the root causes of depression, building emotional resilience, and developing healthy coping strategies to deal with life\'s challenges.</p>

<h3>Holistic Wellness and Rejuvenation</h3>
<p>Along with medical care, we emphasize structured wellness routines including daily yoga, meditation, physical exercise, and creative therapies. These practices naturally boost endorphins, reduce anxiety, and promote a peaceful state of mind essential for recovery.</p>',
                        'image' => 'uploads/services/service8.jpg'
                    ],
                    [
                        'slug' => 'mental-health',
                        'title' => 'Mental Health Counseling',
                        'description' => 'Individualized mental health counseling to build self-confidence, positivity, and long-term recovery.',
                        'content' => '<h2>Mental Health & Rehabilitation Counseling in Ranchi</h2>
<p>Mental wellness is the foundation of a healthy, fulfilling life. Counseling helps individuals process trauma, manage stress, improve relationships, and build self-esteem. At Nav Jagran Foundation, we provide professional Mental Health Counseling in Ranchi, supporting patients and families through recovery and personal growth.</p>

<h3>One-on-One & Group Therapy</h3>
<p>Our certified therapists conduct confidential individual sessions to explore personal challenges, as well as group sessions to encourage shared experiences and mutual support. This structured counseling builds self-awareness, confidence, and positive behavioral changes.</p>

<h3>Family Counseling and Support</h3>
<p>Family relationships are often deeply affected by mental health struggles or addiction. We host dedicated family counseling sessions to resolve conflicts, educate loved ones about recovery, and re-establish trust and support systems for the patient\'s return home.</p>',
                        'image' => 'uploads/services/service9.jpg'
                    ]
                ];

                $stmt = $db->prepare("UPDATE services SET title = :title, description = :description, content = :content, image = :image WHERE slug = :slug");
                foreach ($servicesToUpdate as $srv) {
                    $stmt->execute([
                        'title' => $srv['title'],
                        'description' => $srv['description'],
                        'content' => $srv['content'],
                        'image' => $srv['image'],
                        'slug' => $srv['slug']
                    ]);
                }
            }
        } catch (Exception $e) {
            // silent fail
        }
    }

    public function index() {
        $this->autoUpdateServices();
        $serviceModel = new ServiceModel();
        $settingModel = new SettingModel();

        $services = $serviceModel->getAllActiveServices();
        $meta = [
            'title' => $settingModel->get('services_meta_title') ?: 'Our Services – Nav Jagran Foundation',
            'description' => $settingModel->get('services_meta_description') ?: 'Explore the various services offered by Nav Jagran Foundation to uplift communities.',
        ];

        $this->render('services/index', compact('services', 'meta'));
    }

    public function detail($slug) {
        $this->autoUpdateServices();
        $serviceModel = new ServiceModel();
        $settingModel = new SettingModel();

        $service = $serviceModel->getServiceBySlug($slug);
        if (!$service) {
            http_response_code(404);
            echo "Service not found";
            exit;
        }

        $meta = [
            'title' => $service['meta_title'] ?? $service['title'] . ' – Nav Jagran Foundation',
            'description' => $service['meta_description'] ?? substr(strip_tags($service['description']), 0, 160),
        ];

        $this->render('services/detail', compact('service', 'meta'));
    }
}