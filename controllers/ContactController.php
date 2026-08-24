<?php
// controllers/ContactController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ContactModel.php';
require_once __DIR__ . '/../models/SettingModel.php';

class ContactController extends Controller {
    public function index() {
        $settingModel = new SettingModel();
        $contactModel = new ContactModel();

        // Fetch contact details from settings
        $address = $settingModel->get('site_address') ?: 'Flat -221, Near Nidan Seva Sadan, 8th Milestone, Kanke - Ormanjhi Road, Boreya, Ranchi, Jharkhand, 834006';
        $phone = $settingModel->get('site_phone') ?: '9939716915';
        $email = $settingModel->get('site_email') ?: 'navjagranfoundationsoical@gmail.com';
        $mapUrl = $settingModel->get('google_map_url') ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3661.168524675549!2d85.35570271500002!3d23.4289264!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f4e503fb2799ef%3A0x25d697f6207e27fc!2sNav%20Jagran%20Foundation%20%7C%20Best%20Nasha%20Mukti%20Kendra%20in%20Ranchi%20%7C%20Rehab%20Center%20in%20Ranchi!5e0!3m2!1sen!2sin!4v1719999999999!5m2!1sen!2sin';

        // Flash message (for success/error)
        $success = $_SESSION['contact_success'] ?? null;
        $error = $_SESSION['contact_error'] ?? null;
        unset($_SESSION['contact_success'], $_SESSION['contact_error']);

        $meta = [
            'title' => $settingModel->get('contact_meta_title') ?: 'Contact Us – Nav Jagran Foundation',
            'description' => $settingModel->get('contact_meta_description') ?: 'Get in touch with Nav Jagran Foundation. We would love to hear from you.',
        ];

        $this->render('contact/index', compact('address', 'phone', 'email', 'mapUrl', 'success', 'error', 'meta'));
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . 'contact');
        }

        // CSRF validation
        if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
            $_SESSION['contact_error'] = 'Invalid security token. Please try again.';
            redirect(BASE_URL . 'contact');
        }

        // Sanitize and validate
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        $errors = [];
        if (empty($name)) $errors[] = 'Name is required.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (empty($subject)) $errors[] = 'Subject is required.';
        if (empty($message)) $errors[] = 'Message is required.';

        if (!empty($errors)) {
            $_SESSION['contact_error'] = implode(' ', $errors);
            redirect(BASE_URL . 'contact');
        }

        // Save to database
        $contactModel = new ContactModel();
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ];

        if ($contactModel->saveMessage($data)) {
            $_SESSION['contact_success'] = 'Your message has been sent successfully. We will get back to you soon.';
            
            // Format phone number for WhatsApp
            $settingModel = new SettingModel();
            $adminPhone = $settingModel->get('site_phone') ?: '9939716915';
            $waPhone = preg_replace('/[^0-9]/', '', $adminPhone);
            if (strlen($waPhone) === 10) {
                $waPhone = '91' . $waPhone;
            }
            
            // Build text message
            $text = "*New Contact Inquiry*\n\n"
                  . "*Name:* " . html_entity_decode($name, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Email:* " . html_entity_decode($email, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Phone:* " . html_entity_decode($phone, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Subject:* " . html_entity_decode($subject, ENT_QUOTES, 'UTF-8') . "\n"
                  . "*Message:* " . html_entity_decode($message, ENT_QUOTES, 'UTF-8');
                  
            $waUrl = "https://api.whatsapp.com/send?phone=" . $waPhone . "&text=" . urlencode($text);
            redirect($waUrl);
        } else {
            $_SESSION['contact_error'] = 'Something went wrong. Please try again later.';
            redirect(BASE_URL . 'contact');
        }
    }
}
