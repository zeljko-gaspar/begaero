<?php
header("Content-Type: application/json");

$file = __DIR__ . '/../data/working-hours.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($file)) {
        echo file_get_contents($file);
    } else {
        echo json_encode(["error" => "Podaci nisu pronađeni."]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if ($data && is_array($data)) {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["success" => true, "message" => "Podaci uspešno sačuvani."]);
    } else {
        echo json_encode(["success" => false, "message" => "Nevažeći podaci."]);
    }
    exit;
}
?>