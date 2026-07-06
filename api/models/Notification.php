<?php
require_once __DIR__ . '/../config/Database.php';

class Notification {
    public static function create($userId, $message) {
        return Database::insert('notifications', [
            'user_id' => $userId,
            'message' => $message,
            'is_read' => 0
        ]);
    }
    
    public static function findByUserId($userId) {
        return Database::fetchAll("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    public static function markAsRead($userId) {
        return Database::update('notifications', ['is_read' => 1], "user_id = ?", [$userId]);
    }
}
?>
