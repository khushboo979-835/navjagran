<?php
// update_gallery.php - Web-accessible script to update and seed gallery images in database
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Database Updater - Nav Jagran Foundation</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #333; margin: 0; padding: 40px 20px; }
        .card { max-width: 700px; margin: 0 auto; background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        h1 { color: #27ae60; font-size: 24px; margin-top: 0; border-bottom: 2px solid #eef2f5; padding-bottom: 15px; }
        .log-item { background: #eef9f1; border-left: 4px solid #27ae60; padding: 12px 15px; margin-bottom: 10px; border-radius: 4px; font-size: 14px; }
        .error-item { background: #fdf2f2; border-left: 4px solid #e74c3c; padding: 12px 15px; margin-bottom: 10px; border-radius: 4px; font-size: 14px; color: #c0392b; }
        .btn { display: inline-block; background: #27ae60; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; margin-top: 20px; transition: background 0.2s; }
        .btn:hover { background: #219150; }
        .btn-outline { background: transparent; color: #27ae60; border: 2px solid #27ae60; margin-left: 10px; }
        .btn-outline:hover { background: #27ae60; color: #fff; }
    </style>
</head>
<body>
<div class="card">
    <h1>Nav Jagran Foundation - Gallery Database Updater</h1>
<?php
try {
    $pdo = Database::getInstance();
    echo "<div class='log-item'>✔ Database connection established successfully.</div>";

    // 1. Update hero_slides setting (Slide 1 set to img5.jpeg as requested)
    $heroSlidesJson = '[{"image":"uploads/gallary/img5.jpeg","title":"\u0928\u0908 \u0938\u094b\u091a \u0928\u0908 \u0906\u0936\u093e, \u090f\u0939\u0938\u093e\u0938 \u0915\u093e \u0935\u093e\u0926\u093e !","subtitle":"Affordable and trusted Nasha Mukti Kendra in Ranchi. Join our recovery programs.","cta_text":"Get Help Now","cta_link":"/contact"},{"image":"uploads/gallary/img2.jpeg","title":"Empowering Lives, Free from Addiction","subtitle":"Comprehensive medical detox, group therapies, and individual rehabilitation programs.","cta_text":"Our Treatments","cta_link":"/services"},{"image":"uploads/gallary/img3.jpeg","title":"Restore Mental Health & Well-being","subtitle":"Professional psychiatrists, counselors, and supportive de-addiction environment.","cta_text":"Contact Centre","cta_link":"/contact"}]';
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = 'hero_slides'");
    $stmt->execute(['value' => $heroSlidesJson]);
    echo "<div class='log-item'>✔ Hero slide 1 updated to img5.jpeg (birthday celebration photo).</div>";

    // 2. Clear old gallery records and re-seed to ensure consistency
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE gallery;");
    $pdo->exec("TRUNCATE TABLE gallery_albums;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "<div class='log-item'>✔ Cleared legacy gallery database tables.</div>";

    // 3. Re-insert albums
    $stmt = $pdo->prepare("INSERT INTO gallery_albums (id, name, slug, description, cover_image, sort_order) VALUES (:id, :name, :slug, :description, :cover_image, :sort_order)");
    
    $albums = [
        ['id' => 1, 'name' => 'Rehabilitation Centre & Facilities', 'slug' => 'rehab-facilities', 'description' => 'Explore our clean residential de-addiction spaces, therapy halls, and common recreation facility setups.', 'cover_image' => 'uploads/gallary/img2.jpeg', 'sort_order' => 1],
        ['id' => 2, 'name' => 'Yoga & Wellness Sessions', 'slug' => 'yoga-wellness-sessions', 'description' => 'Glimpses of daily yoga, meditation, and active physical exercises aiding spiritual and emotional recovery.', 'cover_image' => 'uploads/gallary/img4.jpeg', 'sort_order' => 2],
        ['id' => 3, 'name' => 'Counseling & Therapy Cabins', 'slug' => 'counseling-therapy', 'description' => 'Safe, supportive, and confidential spaces where patients receive psychiatric care and behavioral counseling.', 'cover_image' => 'uploads/gallary/img7.jpeg', 'sort_order' => 3],
        ['id' => 4, 'name' => 'Medical Detox & Assessment Rooms', 'slug' => 'medical-detox', 'description' => 'Medically supervised rooms for safe withdrawal, regular health monitoring, and physical check-ups.', 'cover_image' => 'uploads/gallary/img3.jpeg', 'sort_order' => 4],
        ['id' => 5, 'name' => 'Morning Workouts & Fitness', 'slug' => 'morning-workouts', 'description' => 'Physical training, morning runs, and active sports to rebuild stamina, health, and clean habits.', 'cover_image' => 'uploads/gallary/img5.jpeg', 'sort_order' => 5],
        ['id' => 6, 'name' => 'Silent Meditation & Focus', 'slug' => 'silent-meditation', 'description' => 'Daily quiet hours, deep meditation, and mindfulness practices to calm the mind and restore focus.', 'cover_image' => 'uploads/gallary/img6.jpeg', 'sort_order' => 6]
    ];

    foreach ($albums as $alb) {
        $stmt->execute($alb);
    }
    echo "<div class='log-item'>✔ Inserted 6 gallery albums.</div>";

    // 4. Re-insert 8 DISTINCT individual gallery photos (No duplicates in top 6)
    $stmt = $pdo->prepare("INSERT INTO gallery (id, album_id, title, description, image_path, sort_order) VALUES (:id, :album_id, :title, :description, :image_path, :sort_order)");
    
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

    foreach ($images as $img) {
        $stmt->execute($img);
    }
    echo "<div class='log-item'>✔ Inserted 12 unique gallery photos.</div>";

    echo "<h3 style='color: #27ae60; margin-top: 25px;'>Gallery Database Update Completed Successfully!</h3>";
    echo "<p>Slide 1 set to img5.jpeg & duplicate image on position 6 removed.</p>";
    echo "<a href='" . BASE_URL . "gallery' class='btn'>View Gallery Page</a>";
    echo "<a href='" . BASE_URL . "' class='btn btn-outline'>Go to Home Page</a>";

} catch (Exception $e) {
    echo "<div class='error-item'>Database Update Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>
</div>
</body>
</html>
