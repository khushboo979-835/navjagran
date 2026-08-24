<?php
// controllers/HomeController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/SettingModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_once __DIR__ . '/../models/GalleryModel.php';
require_once __DIR__ . '/../models/BlogModel.php';
require_once __DIR__ . '/../models/ContactModel.php';

class HomeController extends Controller {
    private function autoFixGalleryAndHeroData() {
        try {
            $db = Database::getInstance();
            // 1. Convert all legacy .jpg paths in database to .jpeg
            $db->exec("UPDATE gallery SET image_path = REPLACE(image_path, '.jpg', '.jpeg') WHERE image_path LIKE '%.jpg'");
            $db->exec("UPDATE gallery_albums SET cover_image = REPLACE(cover_image, '.jpg', '.jpeg') WHERE cover_image LIKE '%.jpg'");

            // 2. Ensure hero slides settings start with img5.jpeg as slide 1
            $heroSlidesJson = '[{"image":"uploads/gallary/img5.jpeg","title":"\u0928\u0908 \u0938\u094b\u091a \u0928\u0908 \u0906\u0936\u093e, \u090f\u0939\u0938\u093e\u0938 \u0915\u093e \u0935\u093e\u0926\u093e !","subtitle":"Affordable and trusted Nasha Mukti Kendra in Ranchi. Join our recovery programs.","cta_text":"Get Help Now","cta_link":"/contact"},{"image":"uploads/gallary/img2.jpeg","title":"Empowering Lives, Free from Addiction","subtitle":"Comprehensive medical detox, group therapies, and individual rehabilitation programs.","cta_text":"Our Treatments","cta_link":"/services"},{"image":"uploads/gallary/img3.jpeg","title":"Restore Mental Health & Well-being","subtitle":"Professional psychiatrists, counselors, and supportive de-addiction environment.","cta_text":"Contact Centre","cta_link":"/contact"}]';
            $stmt = $db->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = 'hero_slides'");
            $stmt->execute(['value' => $heroSlidesJson]);

            // 3. Fix duplicate images in gallery table to ensure 6 distinct images: img2, img7, img8, img6, img5, img4
            $countStmt = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path = 'uploads/gallary/img5.jpeg'");
            if (!$countStmt || $countStmt->fetchColumn() != 1) {
                // Clean re-seed gallery table to ensure no duplicates
                try {
                    $db->exec("SET FOREIGN_KEY_CHECKS = 0; TRUNCATE TABLE gallery; TRUNCATE TABLE gallery_albums; SET FOREIGN_KEY_CHECKS = 1;");
                } catch(Exception $e) {
                    $db->exec("DELETE FROM gallery; DELETE FROM gallery_albums;");
                }
                
                $albums = [
                    ['id' => 1, 'name' => 'Rehabilitation Centre & Facilities', 'slug' => 'rehab-facilities', 'description' => 'Explore our clean residential de-addiction spaces, therapy halls, and common recreation facility setups.', 'cover_image' => 'uploads/gallary/img2.jpeg', 'sort_order' => 1],
                    ['id' => 2, 'name' => 'Yoga & Wellness Sessions', 'slug' => 'yoga-wellness-sessions', 'description' => 'Glimpses of daily yoga, meditation, and active physical exercises aiding spiritual and emotional recovery.', 'cover_image' => 'uploads/gallary/img4.jpeg', 'sort_order' => 2],
                    ['id' => 3, 'name' => 'Counseling & Therapy Cabins', 'slug' => 'counseling-therapy', 'description' => 'Safe, supportive, and confidential spaces where patients receive psychiatric care and behavioral counseling.', 'cover_image' => 'uploads/gallary/img7.jpeg', 'sort_order' => 3],
                    ['id' => 4, 'name' => 'Medical Detox & Assessment Rooms', 'slug' => 'medical-detox', 'description' => 'Medically supervised rooms for safe withdrawal, regular health monitoring, and physical check-ups.', 'cover_image' => 'uploads/gallary/img3.jpeg', 'sort_order' => 4],
                    ['id' => 5, 'name' => 'Morning Workouts & Fitness', 'slug' => 'morning-workouts', 'description' => 'Physical training, morning runs, and active sports to rebuild stamina, health, and clean habits.', 'cover_image' => 'uploads/gallary/img5.jpeg', 'sort_order' => 5],
                    ['id' => 6, 'name' => 'Silent Meditation & Focus', 'slug' => 'silent-meditation', 'description' => 'Daily quiet hours, deep meditation, and mindfulness practices to calm the mind and restore focus.', 'cover_image' => 'uploads/gallary/img6.jpeg', 'sort_order' => 6]
                ];
                $albumStmt = $db->prepare("INSERT INTO gallery_albums (id, name, slug, description, cover_image, sort_order) VALUES (:id, :name, :slug, :description, :cover_image, :sort_order)");
                foreach ($albums as $alb) { $albumStmt->execute($alb); }

                $images = [
                    ['id' => 1, 'album_id' => 3, 'title' => 'Psychological Counselling Room', 'description' => 'Comfortable counselling cabins for emotional support.', 'image_path' => 'uploads/gallary/img2.jpeg', 'sort_order' => 1],
                    ['id' => 2, 'album_id' => 1, 'title' => 'Group Therapy Session', 'description' => 'Interactive group counseling and discussion.', 'image_path' => 'uploads/gallary/img7.jpeg', 'sort_order' => 2],
                    ['id' => 3, 'album_id' => 1, 'title' => 'Celebration & Event Setup', 'description' => 'Common recreation lounge and event area.', 'image_path' => 'uploads/gallary/img8.jpeg', 'sort_order' => 3],
                    ['id' => 4, 'album_id' => 6, 'title' => 'Birthday Event Celebration', 'description' => 'Special recovery milestones and cake cutting.', 'image_path' => 'uploads/gallary/img6.jpeg', 'sort_order' => 4],
                    ['id' => 5, 'album_id' => 5, 'title' => 'Community Recovery Group', 'description' => 'Group gathering celebrating patient recovery.', 'image_path' => 'uploads/gallary/img5.jpeg', 'sort_order' => 5],
                    ['id' => 6, 'album_id' => 2, 'title' => 'Rehabilitation & Wellness Program', 'description' => 'Daily open-air activities and physical recovery.', 'image_path' => 'uploads/gallary/img4.jpeg', 'sort_order' => 6],
                    ['id' => 7, 'album_id' => 4, 'title' => 'Clinical Observation & Detox', 'description' => 'Medically supervised rooms for safe recovery.', 'image_path' => 'uploads/gallary/img3.jpeg', 'sort_order' => 7],
                    ['id' => 8, 'album_id' => 1, 'title' => 'Clean Residential Facility', 'description' => 'Neat and well-maintained patient quarters.', 'image_path' => 'uploads/gallary/img1.jpeg', 'sort_order' => 8],
                    ['id' => 9, 'album_id' => 1, 'title' => 'Rehabilitation Activity Hall', 'description' => 'Spacious hall for group therapy and recreation.', 'image_path' => 'uploads/gallary/img9.jpeg', 'sort_order' => 9],
                    ['id' => 10, 'album_id' => 2, 'title' => 'Outdoor Fitness Training', 'description' => 'Active morning workouts to restore physical health.', 'image_path' => 'uploads/gallary/img10.jpeg', 'sort_order' => 10],
                    ['id' => 11, 'album_id' => 1, 'title' => 'Patient Care & Wellness', 'description' => 'Dedicated spaces for patient care and daily wellness activities.', 'image_path' => 'uploads/gallary/img11.jpeg', 'sort_order' => 11],
                    ['id' => 12, 'album_id' => 2, 'title' => 'Yoga and Mindfulness Session', 'description' => 'Quiet meditation and active breathing exercises in progress.', 'image_path' => 'uploads/gallary/img12.jpeg', 'sort_order' => 12]
                ];
                $imgStmt = $db->prepare("INSERT INTO gallery (id, album_id, title, description, image_path, sort_order) VALUES (:id, :album_id, :title, :description, :image_path, :sort_order)");
                foreach ($images as $img) { $imgStmt->execute($img); }
            }

            // Check if img9.jpeg is in database
            $checkImg9 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img9.jpeg%'");
            if ($checkImg9 && $checkImg9->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (1, 'Rehabilitation Activity Hall', 'Spacious hall for group therapy and recreation.', 'uploads/gallary/img9.jpeg', 9)");
            }

            // Check if img10.jpeg is in database
            $checkImg10 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img10.jpeg%'");
            if ($checkImg10 && $checkImg10->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (2, 'Outdoor Fitness Training', 'Active morning workouts to restore physical health.', 'uploads/gallary/img10.jpeg', 10)");
            }

            // Check if img11.jpeg is in database
            $checkImg11 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img11.jpeg%'");
            if ($checkImg11 && $checkImg11->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (1, 'Patient Care & Wellness', 'Dedicated spaces for patient care and daily wellness activities.', 'uploads/gallary/img11.jpeg', 11)");
            }

            // Check if img12.jpeg is in database
            $checkImg12 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img12.jpeg%'");
            if ($checkImg12 && $checkImg12->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (2, 'Yoga and Mindfulness Session', 'Quiet meditation and active breathing exercises in progress.', 'uploads/gallary/img12.jpeg', 12)");
            }
        } catch (Exception $e) {
            // silent fail
        }
    }

    public function index() {
        $this->autoFixGalleryAndHeroData();
        $settingModel = new SettingModel();
        $serviceModel = new ServiceModel();
        $galleryModel = new GalleryModel();
        $blogModel = new BlogModel();

        // Fetch all dynamic data
        $siteName = $settingModel->get('site_name') ?? 'Nav Jagran Foundation';
        $siteTagline = $settingModel->get('site_tagline') ?? '';
        $aboutText = $settingModel->get('about_home_text') ?? 'We are a non-profit organization dedicated to empowering communities through education, healthcare, and social welfare.';
        $heroSlides = $settingModel->getJson('hero_slides') ?? [];
        foreach ($heroSlides as &$slide) {
            if (isset($slide['title']) && (strpos($slide['title'], 'u0928') !== false || strpos($slide['title'], 'u0938') !== false || strpos($slide['title'], '\\u0928') !== false)) {
                $slide['title'] = "नई सोच नई आशा, एहसास का वादा !";
            }
        }
        unset($slide);
        $testimonials = $settingModel->getJson('testimonials') ?? [];
        $partners = $settingModel->getJson('partners') ?? [];
        $statistics = $settingModel->getJson('statistics') ?? [];

        $services = $serviceModel->getActiveServices(6);
        $latestImages = $galleryModel->getLatestImages(8);
        $latestBlogs = $blogModel->getLatestPosts(3);

        // Prepare meta data for SEO
        $meta = [
            'title' => $settingModel->get('default_meta_title') ?: 'Nav Jagran Foundation – Empowering Communities',
            'description' => $settingModel->get('default_meta_description') ?: 'Nav Jagran Foundation is a non-profit NGO working for education, health, and social welfare in India.',
            'keywords' => $settingModel->get('default_meta_keywords') ?? '',
        ];

        // Render the home view
        $this->render('home/index', compact(
            'siteName', 'siteTagline', 'aboutText', 'heroSlides', 'testimonials',
            'partners', 'statistics', 'services', 'latestImages', 'latestBlogs', 'meta'
        ));
    }

    public function successStories() {
        $settingModel = new SettingModel();
        $meta = [
            'title' => 'Success Stories – Nav Jagran Foundation',
            'description' => 'Real-life recovery success stories of patients cured from drug and alcohol dependency at our center.'
        ];
        $this->render('home/success_stories', compact('meta'));
    }

    public function terms() {
        $settingModel = new SettingModel();
        $meta = [
            'title' => 'Terms & Conditions | Rules & Regulations',
            'description' => 'Rules, admission guidelines, visitor policies, and code of conduct at Nav Jagran Rehabilitation Centre.'
        ];
        $this->render('home/terms', compact('meta'));
    }

    public function facilities() {
        $settingModel = new SettingModel();
        $meta = [
            'title' => 'Our Facilities – Nav Jagran Foundation',
            'description' => 'Take a look inside our clean residential amenities, detox rooms, counseling cabins, and therapy halls.'
        ];
        $this->render('home/facilities', compact('meta'));
    }

    public function admissionEnquiry() {
        $settingModel = new SettingModel();
        $success = $_SESSION['enquiry_success'] ?? null;
        $error = $_SESSION['enquiry_error'] ?? null;
        unset($_SESSION['enquiry_success'], $_SESSION['enquiry_error']);

        $meta = [
            'title' => 'Admission Enquiry | Online Patient Intake',
            'description' => 'Submit an admission enquiry to enroll a patient in our rehabilitation and recovery programs.'
        ];
        $this->render('home/admission_enquiry', compact('success', 'error', 'meta'));
    }

    public function submitAdmissionEnquiry() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . 'admission-enquiry');
        }

        if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['enquiry_error'] = 'Security token invalid.';
            redirect(BASE_URL . 'admission-enquiry');
        }

        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $addiction_type = sanitize($_POST['addiction_type'] ?? '');
        $addiction_duration = sanitize($_POST['addiction_duration'] ?? '');
        $message_text = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($phone) || empty($addiction_type)) {
            $_SESSION['enquiry_error'] = 'Name, Phone, and Addiction Type are required.';
            redirect(BASE_URL . 'admission-enquiry');
        }

        $contactModel = new ContactModel();
        $subject = "[Admission Enquiry] " . $name;
        $message = "Addiction Type: " . $addiction_type . "\n" .
                   "Addiction Duration: " . $addiction_duration . "\n" .
                   "Intake Details:\n" . $message_text;

        $saved = $contactModel->saveMessage([
            'name' => $name,
            'email' => $email ?: 'none@navjagran.org',
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ]);

        if ($saved) {
            $_SESSION['enquiry_success'] = 'Enquiry submitted successfully. Our admission team will contact you shortly.';
            
            $settingModel = new SettingModel();
            $adminPhone = $settingModel->get('site_phone') ?: '9939716915';
            $waPhone = preg_replace('/[^0-9]/', '', $adminPhone);
            if (strlen($waPhone) === 10) {
                $waPhone = '91' . $waPhone;
            }
            
            $text = "*New Admission Enquiry*\n\n"
                  . "*Patient Name:* " . html_entity_decode($name, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Contact Phone:* " . html_entity_decode($phone, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Email:* " . html_entity_decode($email, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Substance Dependency:* " . html_entity_decode($addiction_type, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Addiction Duration:* " . html_entity_decode($addiction_duration, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Details/Message:* " . html_entity_decode($message_text, ENT_QUOTES, 'UTF-8');
                  
            $waUrl = "https://api.whatsapp.com/send?phone=" . $waPhone . "&text=" . urlencode($text);
            redirect($waUrl);
        } else {
            $_SESSION['enquiry_error'] = 'Failed to submit enquiry due to database error.';
            redirect(BASE_URL . 'admission-enquiry');
        }
    }

    public function donate() {
        $settingModel = new SettingModel();
        $meta = [
            'title' => 'Donate & Support Our Mission',
            'description' => 'Support Nav Jagran Foundation. Help us fund de-addiction treatments for poor families in Jharkhand.'
        ];
        $this->render('home/donate', compact('meta'));
    }

    public function faqs() {
        $settingModel = new SettingModel();
        $meta = [
            'title' => 'Frequently Asked Questions (FAQs)',
            'description' => 'Answers to your queries regarding de-addiction process, fees, admissions, duration, and patient care.'
        ];
        $this->render('home/faqs', compact('meta'));
    }

    public function career() {
        $settingModel = new SettingModel();
        $success = $_SESSION['career_success'] ?? null;
        $error = $_SESSION['career_error'] ?? null;
        unset($_SESSION['career_success'], $_SESSION['career_error']);

        $meta = [
            'title' => 'Careers | Work with Us',
            'description' => 'Apply for open job positions at our de-addiction and rehabilitation center in Ranchi.'
        ];
        $this->render('home/career', compact('success', 'error', 'meta'));
    }

    public function submitCareer() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . 'career');
        }

        if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['career_error'] = 'Security token invalid.';
            redirect(BASE_URL . 'career');
        }

        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $position = sanitize($_POST['position'] ?? '');
        $experience = sanitize($_POST['experience'] ?? '');
        $message_text = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($phone) || empty($position)) {
            $_SESSION['career_error'] = 'Name, Email, Phone, and Position are required.';
            redirect(BASE_URL . 'career');
        }

        $contactModel = new ContactModel();
        $subject = "[Job Application] " . $position . " - " . $name;
        $message = "Position Applied: " . $position . "\n" .
                   "Experience: " . $experience . "\n" .
                   "Application Notes:\n" . $message_text;

        $saved = $contactModel->saveMessage([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ]);

        if ($saved) {
            $_SESSION['career_success'] = 'Your application has been received. We will contact you if shortlisted.';
            
            $settingModel = new SettingModel();
            $adminPhone = $settingModel->get('site_phone') ?: '9939716915';
            $waPhone = preg_replace('/[^0-9]/', '', $adminPhone);
            if (strlen($waPhone) === 10) {
                $waPhone = '91' . $waPhone;
            }
            
            $text = "*New Job Application*\n\n"
                  . "*Name:* " . html_entity_decode($name, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Email:* " . html_entity_decode($email, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Phone:* " . html_entity_decode($phone, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Position Applied:* " . html_entity_decode($position, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Relevant Experience:* " . html_entity_decode($experience, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Summary/Cover Letter:* " . html_entity_decode($message_text, ENT_QUOTES, 'UTF-8');
                  
            $waUrl = "https://api.whatsapp.com/send?phone=" . $waPhone . "&text=" . urlencode($text);
            redirect($waUrl);
        } else {
            $_SESSION['career_error'] = 'Failed to submit application. Please try again.';
            redirect(BASE_URL . 'career');
        }
    }

    public function feedback() {
        $settingModel = new SettingModel();
        $success = $_SESSION['feedback_success'] ?? null;
        $error = $_SESSION['feedback_error'] ?? null;
        unset($_SESSION['feedback_success'], $_SESSION['feedback_error']);

        $meta = [
            'title' => 'Suggestion & Feedback Form',
            'description' => 'Help us improve our de-addiction programs by sending your feedback and suggestions.'
        ];
        $this->render('home/feedback', compact('success', 'error', 'meta'));
    }

    public function submitFeedback() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . 'feedback');
        }

        if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['feedback_error'] = 'Security token invalid.';
            redirect(BASE_URL . 'feedback');
        }

        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $feedback_type = sanitize($_POST['feedback_type'] ?? '');
        $message_text = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($feedback_type) || empty($message_text)) {
            $_SESSION['feedback_error'] = 'Name, Feedback Type, and Feedback Message are required.';
            redirect(BASE_URL . 'feedback');
        }

        $contactModel = new ContactModel();
        $subject = "[Feedback - " . $feedback_type . "] " . $name;
        $message = "Feedback Type: " . $feedback_type . "\n" .
                   "Feedback Message:\n" . $message_text;

        $saved = $contactModel->saveMessage([
            'name' => $name,
            'email' => $email ?: 'none@navjagran.org',
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ]);

        if ($saved) {
            $_SESSION['feedback_success'] = 'Thank you for your valuable feedback. We appreciate your suggestions.';
            
            $settingModel = new SettingModel();
            $adminPhone = $settingModel->get('site_phone') ?: '9939716915';
            $waPhone = preg_replace('/[^0-9]/', '', $adminPhone);
            if (strlen($waPhone) === 10) {
                $waPhone = '91' . $waPhone;
            }
            
            $text = "*New Suggestion & Feedback*\n\n"
                  . "*Name:* " . html_entity_decode($name, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Email:* " . html_entity_decode($email, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Phone:* " . html_entity_decode($phone, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Category:* " . html_entity_decode($feedback_type, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Message:* " . html_entity_decode($message_text, ENT_QUOTES, 'UTF-8');
                  
            $waUrl = "https://api.whatsapp.com/send?phone=" . $waPhone . "&text=" . urlencode($text);
            redirect($waUrl);
        } else {
            $_SESSION['feedback_error'] = 'Failed to save feedback. Please try again.';
            redirect(BASE_URL . 'feedback');
        }
    }

    public function ourProgram() {
        $settingModel = new SettingModel();

        // Scan folders dynamically
        $birthdayDir = dirname(__DIR__) . '/public/uploads/events/birthday/';
        $birthdayImages = [];
        if (is_dir($birthdayDir)) {
            $files = glob($birthdayDir . '*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);
            if ($files) {
                foreach ($files as $file) {
                    $birthdayImages[] = 'uploads/events/birthday/' . basename($file);
                }
            }
        }

        // Dynamically include img9, img10, img11, and img12 if they are uploaded in the gallary folder
        foreach (['img9.jpeg', 'img9.jpg', 'img10.jpeg', 'img10.jpg', 'img11.jpeg', 'img11.jpg', 'img12.jpeg', 'img12.jpg'] as $imgName) {
            $path = 'uploads/gallary/' . $imgName;
            if (file_exists(dirname(__DIR__) . '/public/' . $path)) {
                $birthdayImages[] = $path;
            }
        }

        $foundationDir = dirname(__DIR__) . '/public/uploads/events/FoundationDay/';
        $foundationImages = [];
        if (is_dir($foundationDir)) {
            $files = glob($foundationDir . '*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);
            if ($files) {
                foreach ($files as $file) {
                    $foundationImages[] = 'uploads/events/FoundationDay/' . basename($file);
                }
            }
        }

        $meta = [
            'title' => 'Our Programs & Celebrations – Nav Jagran Foundation',
            'description' => 'Explore our special celebrations, including resident birthdays and our Foundation Day, and stay updated on upcoming events.',
            'keywords' => 'NGO programs, birthday celebration, Foundation Day, upcoming events, Ranchi NGO'
        ];

        $this->render('home/events', compact('birthdayImages', 'foundationImages', 'meta'));
    }
}