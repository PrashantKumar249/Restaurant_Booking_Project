<?php
header('Content-Type: application/json');
include '../inc/db.php';
require __DIR__ . '/../vendor/autoload.php'; // adjust path if needed

use Firebase\JWT\JWT;

$data = json_decode(file_get_contents("php://input"));

$name = $data->name;
$email = $data->email;
$phone = $data->phone;
$password = $data->password;
$confirm_password = $data->confirm_password;

// Check passwords match
if($password !== $confirm_password){
    echo json_encode(['status'=>'error','message'=>'Passwords do not match']);
    exit;
}

// Check if email already exists
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    echo json_encode(['status'=>'error','message'=>'Email already registered']);
    exit;
}

// Create unique user_id
$user_id = 'USER' . rand(100,999);

// For plain text password (no hash)
$hashed_password = $password;

// Insert user
$stmt = $conn->prepare("INSERT INTO users (user_id, name, email, password, phone) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $user_id, $name, $email, $password, $phone);

if($stmt->execute()){
    // Generate JWT token
    $secret_key = "prashant";
    $issued_at = time();
    $expire = $issued_at + 3600; // 1 hour
    $payload = [
        'iat' => $issued_at,
        'exp' => $expire,
        'data' => [
            'user_id' => $user_id,
            'name' => $name,
            'email' => $email
        ]
    ];

    $jwt = JWT::encode($payload, $secret_key, 'HS256');

    echo json_encode(['status'=>'success','message'=>'Registration successful','token'=>$jwt]);
} else {
    echo json_encode(['status'=>'error','message'=>'Registration failed']);
}
?>
