<?php
// controllers/AboutController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/SettingModel.php';

class AboutController extends Controller {
    public function index() {
        $settingModel = new SettingModel();

        // Fetch about page data
        $history = $settingModel->get('about_history') ?: 'Nav Jagran Foundation was founded with a dedicated goal to curb substance dependency and mental health challenges across communities. Over the last decade, we have established ourselves as one of the leading Life Care Treatments & Mental Rehabilitation Centres in Ranchi. We have successfully helped thousands of individuals overcome chronic addiction to alcohol, drugs, marijuana, inhalants, and other substances through medical detox, professional therapy, and holistic mental rehabilitation.';
        $mission = $settingModel->get('about_mission') ?: 'To provide a compassionate, safe, and medically supervised rehabilitation environment where individuals can cleanse their bodies, heal their minds, rebuild family trust, and reintegrate into society as self-reliant and productive citizens.';
        $vision = $settingModel->get('about_vision') ?: 'To foster an addiction-free society by offering affordable, world-class de-addiction treatments and mental health counseling that values every human life and nurtures holistic healing.';
        $coreValues = $settingModel->getJson('about_core_values') ?: [
            'Compassionate Care: Treating every individual with empathy, respect, and dignity.',
            'Clinical Excellence: Providing medically monitored detoxification and evidence-based psychological therapies.',
            'Holistic Recovery: Integrating physical wellness, mental counseling, yoga, and family healing.',
            'Integrity & Trust: Maintaining strict confidentiality and professional ethics in all treatment stages.'
        ];
        $teamMembers = $settingModel->getJson('about_team') ?: [];

        // Reuse statistics from settings
        $statistics = $settingModel->getJson('statistics') ?: [];

        // SEO Meta
        $meta = [
            'title' => $settingModel->get('about_meta_title') ?: 'About Us – Nav Jagran Foundation',
            'description' => $settingModel->get('about_meta_description') ?: 'Learn about Nav Jagran Foundation, our mission, vision, and the team behind our work.',
        ];

        // Render view
        $this->render('about/index', compact(
            'history', 'mission', 'vision', 'coreValues', 'teamMembers', 'statistics', 'meta'
        ));
    }
}
