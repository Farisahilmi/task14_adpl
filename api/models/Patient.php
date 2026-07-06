<?php
require_once __DIR__ . '/../config/Database.php';

class Patient {
    public static function findByEmail($email) {
        $result = Database::fetch("SELECT * FROM patients WHERE email = ?", [$email]);
        return $result ?: null;
    }
    
    public static function create($data) {
        return Database::insert('patients', $data);
    }
}
?>
