<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$query = "SELECT id, nama, status, panjang, ST_AsGeoJSON(geom) as geom FROM jalan";
$result = $conn->query($query);

$jalan_arr = array();

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jalan_item = array(
            "id" => $row['id'],
            "nama" => $row['nama'],
            "status" => $row['status'],
            "panjang" => (float)$row['panjang'],
            "geom" => json_decode($row['geom'])
        );
        array_push($jalan_arr, $jalan_item);
    }
    echo json_encode(["status" => "success", "data" => $jalan_arr]);
} else {
    echo json_encode(["status" => "success", "data" => []]);
}
?>
