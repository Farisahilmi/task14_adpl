<?php
require_once __DIR__ . '/../config/Database.php';

class Clinic {
    public static function all() {
        return Database::fetchAll("SELECT * FROM clinics");
    }
}
?>
