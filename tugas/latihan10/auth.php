<?php

require "koneksi.php";

$headers = getallheaders();

if(!isset($headers['Authorization'])){

    http_response_code(401);

    echo json_encode([
        "message" => "Token tidak ada"
    ]);

    exit;
}

$token = str_replace(
    "Bearer ",
    "",
    $headers['Authorization']
);

$stmt = $pdo->prepare(
    "SELECT * FROM tokens
     WHERE token=?
     AND expired_at > NOW()"
);

$stmt->execute([$token]);

if($stmt->rowCount() == 0){

    http_response_code(401);

    echo json_encode([
        "message" => "Token tidak valid atau expired"
    ]);

    exit;
}