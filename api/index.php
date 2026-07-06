<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Patient.php';
require_once __DIR__ . '/models/Doctor.php';
require_once __DIR__ . '/models/Clinic.php';
require_once __DIR__ . '/models/Appointment.php';
require_once __DIR__ . '/models/LabResult.php';
require_once __DIR__ . '/models/Prescription.php';
require_once __DIR__ . '/models/Notification.php';
require_once __DIR__ . '/models/Diagnosis.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ApiController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remove /api prefix if present
if (strpos($uri, '/api') === 0) {
    $uri = substr($uri, 4);
}
$method = $_SERVER['REQUEST_METHOD'];

// ── Auth ────────────────────────────────
if      ($uri === '/register'             && $method === 'POST')   AuthController::register();
elseif  ($uri === '/login'                && $method === 'POST')   AuthController::login();
elseif  ($uri === '/update_profile'       && $method === 'POST')   AuthController::updateProfile();

// ── Doctors ─────────────────────────────
elseif  ($uri === '/doctors'              && $method === 'GET')    ApiController::getDoctors();
elseif  ($uri === '/doctors'              && $method === 'POST')   ApiController::createDoctor();
elseif  ($uri === '/doctors'              && $method === 'PUT')    ApiController::updateDoctor();
elseif  ($uri === '/doctors'              && $method === 'DELETE') ApiController::deleteDoctor();

// ── Clinics ─────────────────────────────
elseif  ($uri === '/clinics'              && $method === 'GET')    ApiController::getClinics();
elseif  ($uri === '/clinics'              && $method === 'POST')   ApiController::createClinic();
elseif  ($uri === '/clinics'              && $method === 'PUT')    ApiController::updateClinic();

// ── Appointments ────────────────────────
elseif  ($uri === '/appointments'         && $method === 'POST')   ApiController::createAppointment();
elseif  ($uri === '/appointments/all'     && $method === 'GET')    ApiController::getAllAppointments();
elseif  ($uri === '/appointments/status'  && $method === 'POST')   ApiController::updateAppointmentStatus();
elseif  ($uri === '/appointments'         && $method === 'GET') {
    if (isset($_GET['doctor_id'])) ApiController::getDoctorAppointments();
    else                           ApiController::getPatientAppointments();
}

// ── Lab Results ─────────────────────────
elseif  ($uri === '/lab_results'          && $method === 'GET')    ApiController::getLabResults();
elseif  ($uri === '/lab_results'          && $method === 'POST')   ApiController::createLabResult();

// ── Prescriptions ───────────────────────
elseif  ($uri === '/prescriptions'        && $method === 'GET')    ApiController::getPrescriptions();
elseif  ($uri === '/prescriptions'        && $method === 'POST')   ApiController::createPrescription();

// ── Notifications ───────────────────────
elseif  ($uri === '/notifications'        && $method === 'GET')    ApiController::getNotifications();
elseif  ($uri === '/notifications/read'   && $method === 'POST')   ApiController::markNotificationsRead();

// ── Diagnoses ───────────────────────────
elseif  ($uri === '/diagnoses'            && $method === 'GET')    ApiController::getDiagnoses();
elseif  ($uri === '/diagnoses'            && $method === 'POST')   ApiController::createDiagnosis();

// ── Patients (Admin) ────────────────────
elseif  ($uri === '/patients'             && $method === 'GET')    ApiController::getAllPatients();
elseif  ($uri === '/patients'             && $method === 'DELETE') ApiController::deletePatient();

// ── Not Found ───────────────────────────
else { http_response_code(404); echo json_encode(["status" => "error", "message" => "Endpoint not found: {$uri}"]); }
?>
