<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->lat) && !empty($data->lng)) {
    $nama          = $conn->real_escape_string($data->nama ?? '');
    $kategori      = $conn->real_escape_string($data->kategori_bantuan ?? 'Makan');
    $jumlah_jiwa   = (int)($data->jumlah_jiwa ?? 1);
    $lat           = (float)$data->lat;
    $lng           = (float)$data->lng;

    $query = "INSERT INTO penduduk_miskin (nama, kategori_bantuan, jumlah_jiwa, lat, lng)
              VALUES ('$nama', '$kategori', $jumlah_jiwa, $lat, $lng)";

    if ($conn->query($query)) {
        echo json_encode(["status" => "success", "id" => $conn->insert_id, "message" => "Berhasil ditambahkan."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
}
?>
