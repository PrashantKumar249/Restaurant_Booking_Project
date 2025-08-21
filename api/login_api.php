<?php
header('Content-Type: application/json');
include '../inc/db.php';
require __DIR__ . '/../vendor/autoload.php'; // adjust path if needed


use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$password = $data->password;

// Check user
$stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo json_encode(['status'=>'error','message'=>'Email not found']);
    exit;
}

$user = $result->fetch_assoc();

// Plain text password check (or use password_verify if hashed)
if($password === $user['password']){
    $secret_key = "prashant";
    $issued_at = time();
    $expire = $issued_at + 3600; // 1 hour
    $payload = [
        'iat' => $issued_at,
        'exp' => $expire,
        'data' => [
            'user_id' => $user['user_id'],
            'name' => $user['name'],
            'email' => $email
        ]
    ];

    $jwt = JWT::encode($payload, $secret_key, 'HS256');

    echo json_encode(['status'=>'success','token'=>$jwt]);
} else {
    echo json_encode(['status'=>'error','message'=>'Incorrect password']);
}
?>
