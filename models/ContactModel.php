<?php
// models/ContactModel.php
require_once __DIR__ . '/../config/database.php';

class ContactModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function saveMessage($data) {
        $stmt = $this->pdo->prepare("INSERT INTO contact_messages (full_name, email, phone, subject, message) 
                                     VALUES (:name, :email, :phone, :subject, :message)");
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => $data['subject'],
            'message' => $data['message']
        ]);
    }

    public function getUnreadCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
        return $stmt->fetchColumn();
    }

    // Admin methods
    public function getAllMessages() {
        $stmt = $this->pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function markAsRead($id) {
        $stmt = $this->pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function deleteMessage($id) {
        $stmt = $this->pdo->prepare("DELETE FROM contact_messages WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>