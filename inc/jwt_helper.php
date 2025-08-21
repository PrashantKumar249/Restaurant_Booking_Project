<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "your_super_secret_key"; // keep safe

// Encode JWT
function jwt_encode($payload) {
    global $secret_key;
    return JWT::encode($payload, $secret_key, 'HS256');
}

// Decode JWT
function jwt_decode($jwt) {
    global $secret_key;
    return JWT::decode($jwt, new Key($secret_key, 'HS256'));
}
