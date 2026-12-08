<?php

require "koneksi.php";

header("Content-Type: application/json");

if (!isset($_GET['id'])) {

    http_response_code(400);

    echo json_encode([
        "error" => "ID wajib diisi"
    ]);

    exit;
}

$id = $_GET['id'];

try {

    $cek = $pdo->prepare(
        "SELECT * FROM buku WHERE id=?"
    );

    $cek->execute([$id]);

    if (!$cek->fetch()) {

        http_response_code(404);

        echo json_encode([
            "error" => "Data tidak ditemukan"
        ]);

        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM buku WHERE id=?"
    );

    $stmt->execute([$id]);

    echo json_encode([
        "message" => "Data berhasil dihapus"
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Server Error"
    ]);
}