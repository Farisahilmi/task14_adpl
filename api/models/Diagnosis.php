<?php
require_once __DIR__ . '/../config/Database.php';

class Diagnosis {
    public static function create($data) {
        return Database::insert('diagnoses', $data);
    }
    
    public static function findByPatientId($patientId) {
        return Database::fetchAll("SELECT * FROM diagnoses WHERE patient_id = ?", [$patientId]);
    }
    
    public static function findByDoctorId($doctorId) {
        return Database::fetchAll("SELECT * FROM diagnoses WHERE doctor_id = ?", [$doctorId]);
    }
}
?>
