<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $id          = (int)$data->id;
    $nama        = $conn->real_escape_string($data->nama ?? '');
    $kategori    = $conn->real_escape_string($data->kategori_bantuan ?? 'Makan');
    $jumlah_jiwa = (int)($data->jumlah_jiwa ?? 1);
    $lat         = (float)$data->lat;
    $lng         = (float)$data->lng;

    $query = "UPDATE penduduk_miskin
              SET nama='$nama', kategori_bantuan='$kategori', jumlah_jiwa=$jumlah_jiwa, lat=$lat, lng=$lng
              WHERE id=$id";

    if ($conn->query($query)) {
        echo json_encode(["status" => "success", "message" => "Update berhasil."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal update: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID tidak diberikan."]);
}
?>
