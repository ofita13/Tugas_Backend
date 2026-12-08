<?php

require "koneksi.php";

header("Content-Type: application/json");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if(!$data){
    echo json_encode([
        "message" => "Data JSON tidak terbaca"
    ]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username=?"
);

$stmt->execute([
    $data['username']
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(
    !$user ||
    !password_verify(
        $data['password'],
        $user['password']
    )
){
    http_response_code(401);

    echo json_encode([
        "message" => "Login gagal"
    ]);

    exit;
}

$token = bin2hex(random_bytes(32));

$expired = date(
    "Y-m-d H:i:s",
    strtotime("+1 hour")
);

$stmt = $pdo->prepare(
    "INSERT INTO tokens(user_id,token,expired_at)
     VALUES(?,?,?)"
);

$stmt->execute([
    $user['id'],
    $token,
    $expired
]);

echo json_encode([
    "message" => "Login berhasil",
    "token" => $token,
    "expired_at" => $expired
]);