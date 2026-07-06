<?php
require_once __DIR__ . '/../config/Database.php';

class LabResult {
    public static function create($data) {
        return Database::insert('lab_results', $data);
    }
    
    public static function findByPatientId($patientId) {
        return Database::fetchAll("SELECT * FROM lab_results WHERE patient_id = ?", [$patientId]);
    }
}
?>
