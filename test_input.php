<?php
// Test 1: Check if php://input is being read
$raw = file_get_contents("php://input");
echo "Raw input length: " . strlen($raw) . "\n";
echo "Raw input: " . $raw . "\n";

// Test 2: Decode it
$data = json_decode($raw, true);
echo "Decoded: ";
var_dump($data);
echo "json_last_error: " . json_last_error_msg() . "\n";

// Test 3: Conditions
if (!$data || !isset($data['email']) || !isset($data['password'])) {
    echo "WOULD FAIL: Invalid data check triggered\n";
    echo "!data=" . (!$data ? 'true' : 'false') . "\n";
    echo "!email=" . (!isset($data['email']) ? 'true' : 'false') . "\n";
    echo "!password=" . (!isset($data['password']) ? 'true' : 'false') . "\n";
} else {
    echo "WOULD PASS: data is valid\n";
}
?>
