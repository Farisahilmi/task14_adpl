<?php
require 'api/config/Database.php';

try {
    // Insert clinic
    Database::insert('clinics', [
        'name' => 'Klinik Sehat Utama',
        'location' => 'Jakarta Pusat',
        'operating_hours' => '08:00 - 20:00'
    ]);

    // Insert doctor
    Database::insert('doctors', [
        'name' => 'Dr. Andi Santoso',
        'specialization' => 'Umum',
        'clinicId' => 1,
        'email' => 'dokter@hospital.com',
        'password' => 'dokter123',
        'role' => 'doctor'
    ]);

    // Insert patient
    Database::insert('patients', [
        'full_name' => 'Budi Santoso',
        'email' => 'pasien@hospital.com',
        'phone' => '08123456789',
        'password' => password_hash('pasien123', PASSWORD_BCRYPT),
        'blood_group' => 'O+',
        'gender' => 'Laki-laki',
        'address' => 'Jl. Merdeka No. 10, Jakarta',
        'role' => 'patient'
    ]);

    echo "Berhasil! Semua akun sudah dibuat.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
