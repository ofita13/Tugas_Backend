<?php
require "koneksi.php";

header("Content-Type: application/json");

$stmt = $pdo->query("SELECT * FROM buku");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

$apiKey = "ABC123";

if(
!isset($_GET['api_key']) ||
$_GET['api_key'] != $apiKey
){
    http_response_code(401);

    echo json_encode([
        "message"=>"API Key salah"
    ]);

    exit;
}