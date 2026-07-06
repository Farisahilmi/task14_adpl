<?php
require_once __DIR__ . '/../config/Database.php';

class Appointment {
    public static function create($data) {
        return Database::insert('appointments', $data);
    }
    
    public static function findByPatientId($patientId) {
        return Database::fetchAll("SELECT * FROM appointments WHERE patient_id = ?", [$patientId]);
    }
}
?>
