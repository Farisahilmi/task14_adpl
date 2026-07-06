<?php
require_once __DIR__ . '/../config/Database.php';

class Prescription {
    public static function create($data) {
        return Database::insert('prescriptions', $data);
    }
    
    public static function findByPatientId($patientId) {
        return Database::fetchAll("SELECT * FROM prescriptions WHERE patient_id = ?", [$patientId]);
    }
}
?>
