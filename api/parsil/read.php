<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$query = "SELECT id, nama, status, luas, ST_AsGeoJSON(geom) as geom FROM parsil";
$result = $conn->query($query);

$parsil_arr = array();

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $parsil_item = array(
            "id" => $row['id'],
            "nama" => $row['nama'],
            "status" => $row['status'],
            "luas" => (float)$row['luas'],
            "geom" => json_decode($row['geom'])
        );
        array_push($parsil_arr, $parsil_item);
    }
    echo json_encode(["status" => "success", "data" => $parsil_arr]);
} else {
    echo json_encode(["status" => "success", "data" => []]);
}
?>
