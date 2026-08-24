<?php
// models/SettingModel.php
require_once __DIR__ . '/../config/database.php';

class SettingModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function get($key) {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : null;
    }

    public function getJson($key) {
        $value = $this->get($key);
        return $value ? json_decode($value, true) : null;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT setting_key, setting_value FROM settings");
        $result = [];
        while ($row = $stmt->fetch()) {
            $result[$row['setting_key']] = $row['setting_value'];
        }
        return $result;
    }

    public function update($key, $value) {
        $stmt = $this->pdo->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
        return $stmt->execute(['value' => $value, 'key' => $key]);
    }
}