<?php

require "koneksi.php";

header("Content-Type: application/json");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if (
    empty($data['judul']) ||
    empty($data['penulis'])
) {
    http_response_code(400);

    echo json_encode([
        "error" => "Judul dan penulis wajib diisi"
    ]);

    exit;
}

if (
    !preg_match('/^\d{4}$/', $data['tahun'])
) {
    http_response_code(422);

    echo json_encode([
        "error" => "Tahun harus 4 digit"
    ]);

    exit;
}

try {

    $stmt = $pdo->prepare(
        "INSERT INTO buku(judul,penulis,tahun)
         VALUES(?,?,?)"
    );

    $stmt->execute([
        $data['judul'],
        $data['penulis'],
        $data['tahun']
    ]);

    http_response_code(201);

    echo json_encode([
        "message" => "Data berhasil ditambahkan"
    ]);

} catch(PDOException $e){

    http_response_code(500);

    echo json_encode([
        "error" => "Server Error"
    ]);
}