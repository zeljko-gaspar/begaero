<?php
header("Content-Type: application/json");
$dataFile = __DIR__ . "/../data/flight-announcements-import.json";

if (!file_exists($dataFile))
    file_put_contents($dataFile, "[]");
$data = json_decode(file_get_contents($dataFile), true) ?: [];

$action = $_GET["action"] ?? "";

if ($action === "read") {
    echo json_encode($data);
    exit;
}

if ($action === "delete" && isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $data = array_values(array_filter($data, fn($f) => $f["id"] !== $id));
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "deleted"]);
    exit;
}

if ($action === "complete" && isset($_GET["id"])) {
    foreach ($data as &$f) {
        if ($f["id"] === (int) $_GET["id"]) {
            $f["completed"] = true;
            break;
        }
    }
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "completed"]);
    exit;
}

if ($action === "clear") {
    file_put_contents($dataFile, "[]");
    echo json_encode(["status" => "cleared"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
if ($input) {
    if (!empty($input["id"])) {
        foreach ($data as &$f) {
            if ($f["id"] === (int) $input["id"]) {
                $f = array_merge($f, $input);
                break;
            }
        }
    } else {
        $input["id"] = time();
        $input["date"] = date("d.m.Y H:i");
        $data[] = $input;
    }
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "saved"]);
}
?>