<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->lat) && !empty($data->lng)) {
    $nama = $conn->real_escape_string($data->nama ?? '');
    $no_wa = $conn->real_escape_string($data->no_wa ?? '');
    $is_24_jam = isset($data->is_24_jam) ? (int)$data->is_24_jam : 0;
    $lat = (float)$data->lat;
    $lng = (float)$data->lng;

    $query = "INSERT INTO spbu (nama, no_wa, is_24_jam, lat, lng) VALUES ('$nama', '$no_wa', $is_24_jam, $lat, $lng)";

    if($conn->query($query)) {
        echo json_encode(["status" => "success", "id" => $conn->insert_id, "message" => "SPBU berhasil ditambahkan."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan SPBU: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
}
?>
