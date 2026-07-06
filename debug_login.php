<?php
require 'api/config/Database.php';
require 'api/models/Patient.php';

echo "=== TEST LOGIN ADMIN ===\n";
$admin = Database::fetch('SELECT * FROM admins WHERE email = ?', ['admin@hospital.com']);
echo "Admin found: " . ($admin ? "YES" : "NO") . "\n";
if ($admin) {
    echo "Password match: " . ($admin['password'] === 'admin123' ? "YES" : "NO") . "\n";
    echo "Admin data: " . json_encode($admin) . "\n";
}

echo "\n=== TEST LOGIN DOKTER ===\n";
$doc = Database::fetch('SELECT * FROM doctors WHERE email = ?', ['dokter@hospital.com']);
echo "Doctor found: " . ($doc ? "YES" : "NO") . "\n";
if ($doc) {
    echo "Password stored: " . $doc['password'] . "\n";
    echo "Password match (plain): " . ($doc['password'] === 'dokter123' ? "YES" : "NO") . "\n";
}

echo "\n=== TEST LOGIN PASIEN ===\n";
$patient = Patient::findByEmail('pasien@hospital.com');
echo "Patient found: " . ($patient ? "YES" : "NO") . "\n";
if ($patient) {
    echo "Password verify: " . (password_verify('pasien123', $patient['password']) ? "YES" : "NO") . "\n";
}

echo "\n=== PHP INPUT SIMULATION ===\n";
$jsonBody = '{"email":"admin@hospital.com","password":"admin123"}';
$decoded = json_decode($jsonBody, true);
echo "json_decode result: " . json_encode($decoded) . "\n";
echo "json_last_error: " . json_last_error_msg() . "\n";
?>
