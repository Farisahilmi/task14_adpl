<?php
// Debug: log raw php://input to a file
$raw = file_get_contents("php://input");
file_put_contents(__DIR__ . '/debug_input.log', date('Y-m-d H:i:s') . " RAW: " . $raw . "\n", FILE_APPEND);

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
$uri = str_replace('/api', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

file_put_contents(__DIR__ . '/../debug_input.log', date('Y-m-d H:i:s') . " URI: $uri METHOD: $method\n", FILE_APPEND);
?>
