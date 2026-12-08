<?php

require "koneksi.php";

header("Content-Type: application/json");

$apiKey = "ABC123";

if(
    !isset($_GET['api_key']) ||
    $_GET['api_key'] != $apiKey
){
    http_response_code(401);

    echo json_encode([
        "message" => "API Key salah"
    ]);

    exit;
}

if(isset($_GET['id'])){

    $stmt = $pdo->prepare(
        "SELECT * FROM buku WHERE id=?"
    );

    $stmt->execute([$_GET['id']]);

    $buku = $stmt->fetch(
        PDO::FETCH_ASSOC
    );

    if(!$buku){

        http_response_code(404);

        echo json_encode([
            "error" => "Data tidak ditemukan"
        ]);

        exit;
    }

    echo json_encode($buku);

}else{

    $stmt = $pdo->query(
        "SELECT * FROM buku"
    );

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
}