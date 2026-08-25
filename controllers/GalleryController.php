<?php
// controllers/GalleryController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/GalleryModel.php';
require_once __DIR__ . '/../models/SettingModel.php';

class GalleryController extends Controller {
    private function autoSeedAlbums() {
        try {
            $db = Database::getInstance();
            
            // Auto-migrate legacy .jpg paths in database to .jpeg
            $db->exec("UPDATE gallery SET image_path = REPLACE(image_path, '.jpg', '.jpeg') WHERE image_path LIKE '%.jpg'");
            $db->exec("UPDATE gallery_albums SET cover_image = REPLACE(cover_image, '.jpg', '.jpeg') WHERE cover_image LIKE '%.jpg'");

            $countStmt = $db->query("SELECT COUNT(*) FROM gallery_albums");
            $count = $countStmt->fetchColumn();
            
            if ($count < 6) {
                // Try clean deletion
                try {
                    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
                    $db->exec("DELETE FROM gallery;");
                    $db->exec("DELETE FROM gallery_albums;");
                    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
                } catch(Exception $e) {
                    $db->exec("DELETE FROM gallery;");
                    $db->exec("DELETE FROM gallery_albums;");
                }
                
                // Seed 6 albums
                $albums = [
                    [
                        'id' => 1,
                        'name' => 'Rehabilitation Centre & Facilities',
                        'slug' => 'rehab-facilities',
                        'description' => 'Explore our clean residential de-addiction spaces, therapy halls, and common recreation facility setups.',
                        'cover_image' => 'uploads/gallary/img1.jpeg',
                        'sort_order' => 1
                    ],
                    [
                        'id' => 2,
                        'name' => 'Yoga & Wellness Sessions',
                        'slug' => 'yoga-wellness',
                        'description' => 'Glimpses of daily yoga, meditation, and active physical exercises aiding spiritual and emotional recovery.',
                        'cover_image' => 'uploads/gallary/img4.jpeg',
                        'sort_order' => 2
                    ],
                    [
                        'id' => 3,
                        'name' => 'Counseling & Therapy Cabins',
                        'slug' => 'counseling-therapy',
                        'description' => 'Safe, supportive, and confidential spaces where patients receive psychiatric care and behavioral counseling.',
                        'cover_image' => 'uploads/gallary/img2.jpeg',
                        'sort_order' => 3
                    ],
                    [
                        'id' => 4,
                        'name' => 'Medical Detox & Assessment Rooms',
                        'slug' => 'medical-detox',
                        'description' => 'Medically supervised rooms for safe withdrawal, regular health monitoring, and physical check-ups.',
                        'cover_image' => 'uploads/gallary/img3.jpeg',
                        'sort_order' => 4
                    ],
                    [
                        'id' => 5,
                        'name' => 'Morning Workouts & Fitness',
                        'slug' => 'morning-workouts',
                        'description' => 'Physical training, morning runs, and active sports to rebuild stamina, health, and clean habits.',
                        'cover_image' => 'uploads/gallary/img5.jpeg',
                        'sort_order' => 5
                    ],
                    [
                        'id' => 6,
                        'name' => 'Silent Meditation & Focus',
                        'slug' => 'silent-meditation',
                        'description' => 'Daily quiet hours, deep meditation, and mindfulness practices to calm the mind and restore focus.',
                        'cover_image' => 'uploads/gallary/img6.jpeg',
                        'sort_order' => 6
                    ]
                ];
                
                $albumStmt = $db->prepare("INSERT INTO gallery_albums (id, name, slug, description, cover_image, sort_order) 
                                           VALUES (:id, :name, :slug, :description, :cover_image, :sort_order)");
                                           
                foreach ($albums as $alb) {
                    $albumStmt->execute($alb);
                }
                
                // Seed individual photos inside these albums
                $images = [
                    ['album_id' => 3, 'title' => 'Psychological Counselling Room', 'image_path' => 'uploads/gallary/img2.jpeg', 'sort_order' => 1],
                    ['album_id' => 1, 'title' => 'Group Therapy Session', 'image_path' => 'uploads/gallary/img7.jpeg', 'sort_order' => 2],
                    ['album_id' => 1, 'title' => 'Celebration & Event Setup', 'image_path' => 'uploads/gallary/img8.jpeg', 'sort_order' => 3],
                    ['album_id' => 6, 'title' => 'Birthday Event Celebration', 'image_path' => 'uploads/gallary/img6.jpeg', 'sort_order' => 4],
                    ['album_id' => 5, 'title' => 'Community Recovery Group', 'image_path' => 'uploads/gallary/img5.jpeg', 'sort_order' => 5],
                    ['album_id' => 2, 'title' => 'Rehabilitation & Wellness Program', 'image_path' => 'uploads/gallary/img4.jpeg', 'sort_order' => 6],
                    ['album_id' => 4, 'title' => 'Clinical Observation & Detox', 'image_path' => 'uploads/gallary/img3.jpeg', 'sort_order' => 7],
                    ['album_id' => 1, 'title' => 'Clean Residential Facility', 'image_path' => 'uploads/gallary/img1.jpeg', 'sort_order' => 8],
                    ['album_id' => 1, 'title' => 'Rehabilitation Activity Hall', 'image_path' => 'uploads/gallary/img9.jpeg', 'sort_order' => 9],
                    ['album_id' => 2, 'title' => 'Outdoor Fitness Training', 'image_path' => 'uploads/gallary/img10.jpeg', 'sort_order' => 10],
                    ['album_id' => 1, 'title' => 'Patient Care & Wellness', 'image_path' => 'uploads/gallary/img11.jpeg', 'sort_order' => 11],
                    ['album_id' => 2, 'title' => 'Yoga and Mindfulness Session', 'image_path' => 'uploads/gallary/img12.jpeg', 'sort_order' => 12]
                ];
                
                $imgStmt = $db->prepare("INSERT INTO gallery (album_id, title, image_path, sort_order) 
                                         VALUES (:album_id, :title, :image_path, :sort_order)");
                                         
                foreach ($images as $img) {
                    $imgStmt->execute($img);
                }
            }

            // Check if img7.jpeg and img8.jpeg are in database, if not, add them to relevant albums
            $checkImg7 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img7%'");
            if ($checkImg7 && $checkImg7->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, image_path, sort_order) VALUES (1, 'Residential Facility Room', 'uploads/gallary/img7.jpeg', 2)");
            }

            $checkImg8 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img8%'");
            if ($checkImg8 && $checkImg8->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, image_path, sort_order) VALUES (1, 'Therapy & Activities Session', 'uploads/gallary/img8.jpeg', 3)");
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

            // Check if img13.jpeg is in database
            $checkImg13 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img13.jpeg%'");
            if ($checkImg13 && $checkImg13->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (3, 'Individual Counseling Session', 'One-on-one psychological counseling in dedicated hall.', 'uploads/gallary/img13.jpeg', 13)");
            }

            // Check if img14.jpeg is in database
            $checkImg14 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img14.jpeg%'");
            if ($checkImg14 && $checkImg14->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (1, '12-Step Group Therapy & Recovery Meeting', 'Structured 12-step group therapy and peer support session.', 'uploads/gallary/img14.jpeg', 14)");
            }

            // Check if img15.jpeg is in database
            $checkImg15 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img15.jpeg%'");
            if ($checkImg15 && $checkImg15->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (1, 'Administration & Patient Consultation Desk', 'Supervised consultation and administrative center.', 'uploads/gallary/img15.jpeg', 15)");
            }

            // Check if img16.jpeg is in database
            $checkImg16 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img16.jpeg%'");
            if ($checkImg16 && $checkImg16->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (3, 'Family Consultation & Case Assessment', 'Counseling meeting with patient and family members.', 'uploads/gallary/img16.jpeg', 16)");
            }

            // Check if img17.jpeg is in database
            $checkImg17 = $db->query("SELECT COUNT(*) FROM gallery WHERE image_path LIKE '%img17.jpeg%'");
            if ($checkImg17 && $checkImg17->fetchColumn() == 0) {
                $db->exec("INSERT INTO gallery (album_id, title, description, image_path, sort_order) VALUES (3, 'Interactive Psychoeducation Session', 'Whiteboard session on addiction recovery and relapse prevention.', 'uploads/gallary/img17.jpeg', 17)");
            }
        } catch (Exception $e) {
            // silent fail
        }
    }

    public function index() {
        $this->autoSeedAlbums();
        $galleryModel = new GalleryModel();
        $settingModel = new SettingModel();

        $albums = $galleryModel->getAlbums();
        $meta = [
            'title' => $settingModel->get('gallery_meta_title') ?: 'Gallery – Nav Jagran Foundation',
            'description' => $settingModel->get('gallery_meta_description') ?: 'Explore our photo galleries capturing moments of impact and community engagement.',
        ];

        $this->render('gallery/index', compact('albums', 'meta'));
    }

    public function album($slug) {
        $this->autoSeedAlbums();
        $galleryModel = new GalleryModel();
        $settingModel = new SettingModel();

        $album = $galleryModel->getAlbumBySlug($slug);
        if (!$album) {
            http_response_code(404);
            echo "Album not found";
            exit;
        }

        $images = $galleryModel->getImagesByAlbum($slug);
        $meta = [
            'title' => $album['name'] . ' – Gallery | Nav Jagran Foundation',
            'description' => $album['description'] ?: "View photos from {$album['name']}.",
        ];

        $this->render('gallery/album', compact('album', 'images', 'meta'));
    }
}