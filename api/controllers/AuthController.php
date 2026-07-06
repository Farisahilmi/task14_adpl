<?php
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../config/Database.php';

class AuthController {
    public static function register() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['email']) || !isset($data['password'])) {
            echo json_encode(["status" => "error", "message" => "Invalid data"]);
            return;
        }
        
        $existing = Patient::findByEmail($data['email']);
        if ($existing) {
            echo json_encode(["status" => "error", "message" => "Email already registered"]);
            return;
        }
        
        $patient = Patient::create([
            "full_name" => $data['full_name'],
            "email" => $data['email'],
            "phone" => $data['phone'],
            "password" => password_hash($data['password'], PASSWORD_BCRYPT),
            "role" => "patient"
        ]);
        
        echo json_encode(["status" => "success", "message" => "Registration successful"]);
    }
    
    public static function login() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['email']) || !isset($data['password'])) {
            echo json_encode(["status" => "error", "message" => "Invalid data"]);
            return;
        }
        
        // 1. Check patients (password is bcrypt hashed)
        $patient = Patient::findByEmail($data['email']);
        if ($patient && password_verify($data['password'], $patient['password'])) {
            unset($patient['password']);
            $patient['role'] = 'patient';
            echo json_encode(["status" => "success", "user" => $patient]);
            return;
        }

        // 2. Check doctors
        $doc = Database::fetch("SELECT * FROM doctors WHERE email = ?", [$data['email']]);
        if ($doc) {
            $passwordOk = false;
            // Try bcrypt first, then plain text
            if (isset($doc['password'])) {
                if (strlen($doc['password']) > 40 && password_verify($data['password'], $doc['password'])) {
                    $passwordOk = true;
                } elseif ($doc['password'] === $data['password']) {
                    $passwordOk = true;
                }
            }
            if ($passwordOk) {
                unset($doc['password']);
                $doc['role'] = 'doctor';
                echo json_encode(["status" => "success", "user" => $doc]);
                return;
            }
        }

        // 3. Check admins
        $admin = Database::fetch("SELECT * FROM admins WHERE email = ?", [$data['email']]);
        if ($admin && $admin['password'] === $data['password']) {
            unset($admin['password']);
            $admin['role'] = 'admin';
            echo json_encode(["status" => "success", "user" => $admin]);
            return;
        }
        
        echo json_encode(["status" => "error", "message" => "Email atau kata sandi tidak valid"]);
    }
    
    public static function updateProfile() {
        $data = !empty($_POST) ? $_POST : json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['id'])) {
            echo json_encode(["status" => "error", "message" => "Invalid data"]);
            return;
        }
        
        $p = Database::fetch("SELECT * FROM patients WHERE id = ?", [$data['id']]);
        if ($p) {
            $updateData = [
                'blood_group' => $data['blood_group'] ?? $p['blood_group'],
                'dob' => $data['dob'] ?? $p['dob'],
                'gender' => $data['gender'] ?? $p['gender'],
                'address' => $data['address'] ?? $p['address']
            ];
            Database::update('patients', $updateData, "id = ?", [$data['id']]);
            
            $p = array_merge($p, $updateData);
            unset($p['password']);
            echo json_encode(["status" => "success", "user" => $p]);
            return;
        }
        
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }
}
?>
