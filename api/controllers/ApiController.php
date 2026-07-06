<?php
require_once __DIR__ . '/../config/Database.php';

class ApiController {
    // --- Doctors & Clinics ---------------------------------
    public static function getDoctors() {
        $doctors = Database::fetchAll("SELECT id, name, specialization, clinicid AS \"clinicId\", email, role FROM doctors");
        echo json_encode(["status" => "success", "data" => $doctors]);
    }
    
    public static function getClinics() {
        echo json_encode(["status" => "success", "data" => Clinic::all()]);
    }

    public static function createDoctor() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        // Map camelCase clinicId to lowercase clinicid for PostgreSQL
        $insertData = [
            'name'           => $data['name'],
            'specialization' => $data['specialization'],
            'clinicid'       => $data['clinicId'] ?? $data['clinicid'],
            'email'          => $data['email'],
            'password'       => $data['password'],
            'role'           => 'doctor'
        ];
        $result = Database::insert('doctors', $insertData);
        $result['clinicId'] = $result['clinicid'];
        echo json_encode(["status" => "success", "data" => $result]);
    }

    public static function updateDoctor() {
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$id || !$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        
        $updateData = [];
        if (isset($data['name'])) $updateData['name'] = $data['name'];
        if (isset($data['specialization'])) $updateData['specialization'] = $data['specialization'];
        if (isset($data['clinicId'])) $updateData['clinicid'] = $data['clinicId'];
        if (isset($data['email'])) $updateData['email'] = $data['email'];
        if (!empty($data['password'])) $updateData['password'] = $data['password'];
        
        Database::update('doctors', $updateData, "id = ?", [$id]);
        echo json_encode(["status" => "success"]);
    }

    public static function deleteDoctor() {
        $id = $_GET['id'] ?? null;
        if (!$id) { echo json_encode(["status" => "error", "message" => "Missing id"]); return; }
        Database::delete('doctors', "id = ?", [$id]);
        echo json_encode(["status" => "success"]);
    }

    public static function createClinic() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        $result = Database::insert('clinics', $data);
        echo json_encode(["status" => "success", "data" => $result]);
    }

    public static function updateClinic() {
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$id || !$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        $updateData = [];
        if (isset($data['name'])) $updateData['name'] = $data['name'];
        if (isset($data['location'])) $updateData['location'] = $data['location'];
        if (isset($data['operating_hours'])) $updateData['operating_hours'] = $data['operating_hours'];
        
        Database::update('clinics', $updateData, "id = ?", [$id]);
        echo json_encode(["status" => "success"]);
    }

    // --- Appointments --------------------------------------
    public static function createAppointment() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        
        $requestedDate = substr($data['appointment_date'], 0, 16); 
        $conflict = Database::fetch("SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ? AND CAST(appointment_date AS TEXT) LIKE ? AND status != 'Dibatalkan'", [$data['doctor_id'], $requestedDate . '%']);
        
        if ($conflict && $conflict['cnt'] > 0) {
            echo json_encode(["status" => "error", "message" => "Jadwal penuh! Dokter sudah memiliki janji temu pada waktu tersebut. Silakan pilih waktu lain."]);
            return;
        }
        
        $date = substr($data['appointment_date'], 0, 10);
        $queueRow = Database::fetch("SELECT COUNT(*) as cnt FROM appointments WHERE clinic_id = ? AND CAST(appointment_date AS TEXT) LIKE ? AND status != 'Dibatalkan'", [$data['clinic_id'], $date . '%']);
        $queue = ($queueRow['cnt'] ?? 0) + 1;
        
        $data['queue_number'] = $queue;
        $appointment = Appointment::create($data);
        Notification::create($data['patient_id'], "Janji temu Anda di Klinik ID {$data['clinic_id']} telah dikonfirmasi. Nomor Antrean: {$queue}.");
        Notification::create($data['doctor_id'], "Anda memiliki janji temu baru dengan Pasien ID {$data['patient_id']} pada {$data['appointment_date']}.");
        
        echo json_encode(["status" => "success", "data" => $appointment]);
    }
    
    public static function getPatientAppointments() {
        $patientId = $_GET['patient_id'] ?? null;
        if (!$patientId) { echo json_encode(["status" => "error", "message" => "Missing patient_id"]); return; }
        
        $sql = "SELECT a.*, d.name as doctor_name, c.name as clinic_name 
                FROM appointments a 
                LEFT JOIN doctors d ON a.doctor_id = d.id 
                LEFT JOIN clinics c ON a.clinic_id = c.id 
                WHERE a.patient_id = ?";
        $appointments = Database::fetchAll($sql, [$patientId]);
        
        echo json_encode(["status" => "success", "data" => $appointments]);
    }

    public static function getDoctorAppointments() {
        $doctorId = $_GET['doctor_id'] ?? null;
        if (!$doctorId) { echo json_encode(["status" => "error", "message" => "Missing doctor_id"]); return; }
        
        $sql = "SELECT a.*, p.full_name as patient_name 
                FROM appointments a 
                LEFT JOIN patients p ON a.patient_id = p.id 
                WHERE a.doctor_id = ?";
        $appointments = Database::fetchAll($sql, [$doctorId]);
        
        echo json_encode(["status" => "success", "data" => $appointments]);
    }

    public static function getAllAppointments() {
        $sql = "SELECT a.*, p.full_name as patient_name, d.name as doctor_name, c.name as clinic_name 
                FROM appointments a 
                LEFT JOIN patients p ON a.patient_id = p.id 
                LEFT JOIN doctors d ON a.doctor_id = d.id 
                LEFT JOIN clinics c ON a.clinic_id = c.id";
        $appointments = Database::fetchAll($sql);
        echo json_encode(["status" => "success", "data" => $appointments]);
    }

    public static function updateAppointmentStatus() {
        $id = $_GET['id'] ?? null;
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$id || !$data || !isset($data['status'])) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        
        $appt = Database::fetch("SELECT patient_id FROM appointments WHERE id = ?", [$id]);
        if ($appt) {
            Database::update('appointments', ['status' => $data['status']], "id = ?", [$id]);
            $patientId = $appt['patient_id'];
            if ($data['status'] === 'Dibatalkan' && $patientId) {
                Notification::create($patientId, "Janji temu Anda (ID: {$id}) telah dibatalkan.");
            } elseif ($data['status'] === 'Selesai' && $patientId) {
                Notification::create($patientId, "Konsultasi Anda telah selesai. Terima kasih telah menggunakan layanan kami.");
            }
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Appointment not found"]);
        }
    }

    // --- Patients (Admin CRUD) -----------------------------
    public static function getAllPatients() {
        $patients = Database::fetchAll("SELECT id, full_name, email, phone, blood_group, dob, gender, address, role FROM patients");
        echo json_encode(["status" => "success", "data" => $patients]);
    }

    public static function deletePatient() {
        $id = $_GET['id'] ?? null;
        if (!$id) { echo json_encode(["status" => "error", "message" => "Missing id"]); return; }
        Database::delete('patients', "id = ?", [$id]);
        echo json_encode(["status" => "success"]);
    }

    // --- Lab Results ---------------------------------------
    public static function getLabResults() {
        $patientId = $_GET['patient_id'] ?? null;
        if (!$patientId) { echo json_encode(["status" => "error", "message" => "Missing patient_id"]); return; }
        echo json_encode(["status" => "success", "data" => LabResult::findByPatientId($patientId)]);
    }

    public static function createLabResult() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        $result = LabResult::create($data);
        Notification::create($data['patient_id'], "Hasil laboratorium Anda tertanggal {$data['test_date']} sudah keluar.");
        echo json_encode(["status" => "success", "data" => $result]);
    }

    // --- Prescriptions -------------------------------------
    public static function getPrescriptions() {
        $patientId = $_GET['patient_id'] ?? null;
        if (!$patientId) { echo json_encode(["status" => "error", "message" => "Missing patient_id"]); return; }
        echo json_encode(["status" => "success", "data" => Prescription::findByPatientId($patientId)]);
    }

    public static function createPrescription() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        $result = Prescription::create($data);
        Notification::create($data['patient_id'], "Anda menerima resep obat baru dari dokter.");
        echo json_encode(["status" => "success", "data" => $result]);
    }

    // --- Notifications -------------------------------------
    public static function getNotifications() {
        $userId = $_GET['user_id'] ?? null;
        if (!$userId) { echo json_encode(["status" => "error", "message" => "Missing user_id"]); return; }
        echo json_encode(["status" => "success", "data" => Notification::findByUserId($userId)]);
    }

    public static function markNotificationsRead() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        $userId = $data['user_id'] ?? null;
        if ($userId) { Notification::markAsRead($userId); echo json_encode(["status" => "success"]); }
        else echo json_encode(["status" => "error"]);
    }

    // --- Diagnoses -----------------------------------------
    public static function getDiagnoses() {
        $patientId = $_GET['patient_id'] ?? null;
        if (!$patientId) { echo json_encode(["status" => "error", "message" => "Missing patient_id"]); return; }
        echo json_encode(["status" => "success", "data" => Diagnosis::findByPatientId($patientId)]);
    }

    public static function createDiagnosis() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) { echo json_encode(["status" => "error", "message" => "Invalid data"]); return; }
        $result = Diagnosis::create($data);
        Notification::create($data['patient_id'], "Dokter telah menambahkan catatan diagnosa untuk Anda.");
        echo json_encode(["status" => "success", "data" => $result]);
    }
}
?>
