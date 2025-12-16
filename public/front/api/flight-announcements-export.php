<?php
header('Content-Type: application/json');

$file = __DIR__ . '/../data/flight-announcements-export.json';

// Kreiraj folder i fajl ako ne postoje
if (!file_exists(dirname($file)))
    mkdir(dirname($file), 0777, true);
if (!file_exists($file))
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));

$announcements = json_decode(file_get_contents($file), true) ?? [];

// --- Clear all ---
if (($_GET['action'] ?? '') === 'clear') {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
    echo json_encode(["status" => "cleared"]);
    exit;
}

// --- Read ---
if (($_GET['action'] ?? '') === 'read') {
    echo json_encode($announcements);
    exit;
}

// --- Delete one ---
if (($_GET['action'] ?? '') === 'delete') {
    $id = (int) $_GET['id'];
    $announcements = array_filter($announcements, fn($f) => $f['id'] !== $id);
    file_put_contents($file, json_encode(array_values($announcements), JSON_PRETTY_PRINT));
    echo json_encode(["status" => "deleted"]);
    exit;
}

// --- Mark as completed ---
if (($_GET['action'] ?? '') === 'complete') {
    $id = (int) $_GET['id'];
    foreach ($announcements as &$f) {
        if ($f['id'] === $id)
            $f['completed'] = true;
    }
    file_put_contents($file, json_encode($announcements, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "completed"]);
    exit;
}

// --- Add / Update ---
$data = json_decode(file_get_contents("php://input"), true);
if ($data) {
    if (!empty($data['id'])) {
        foreach ($announcements as &$f) {
            if ($f['id'] == $data['id']) {
                $f['flight_number'] = $data['flight_number'];
                $f['destination'] = $data['destination'] ?? '';
                $f['time'] = $data['time'];
                $f['shipment_type'] = $data['shipment_type'];
                $f['shipment_category'] = $data['shipment_category'] ?? [];
                $f['notes'] = $data['notes'] ?? '';
                $f['awbs'] = $data['awbs'] ?? [];
                $f['completed'] = $f['completed'] ?? false;
                $f['date'] = $data['date'] ?? ($f['date'] ?? date("Y-m-d"));
            }
        }
    } else {
        $id = count($announcements) ? max(array_column($announcements, 'id')) + 1 : 1;
        $announcements[] = [
            'id' => $id,
            'flight_number' => $data['flight_number'],
            'destination' => $data['destination'] ?? '',
            'time' => $data['time'],
            'shipment_type' => $data['shipment_type'],
            'shipment_category' => $data['shipment_category'] ?? [],
            'notes' => $data['notes'] ?? '',
            'awbs' => $data['awbs'] ?? [],
            'completed' => false,
            'date' => $data['date'] ?? date("Y-m-d")
        ];
    }
    file_put_contents($file, json_encode($announcements, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success"]);
    exit;
}
