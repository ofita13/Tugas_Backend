<?php

require "koneksi.php";

header("Content-Type: application/json");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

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
        "UPDATE buku
         SET judul=?, penulis=?, tahun=?
         WHERE id=?"
    );

    $stmt->execute([
        $data['judul'],
        $data['penulis'],
        $data['tahun'],
        $id
    ]);

    echo json_encode([
        "message" => "Data berhasil diubah"
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Server Error"
    ]);
}
