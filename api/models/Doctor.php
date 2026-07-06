<?php
require_once __DIR__ . '/../config/Database.php';

class Doctor {
    public static function all() {
        return Database::fetchAll('SELECT id, name, specialization, clinicid AS "clinicId", email, role FROM doctors');
    }
}
?>
