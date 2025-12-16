<?php
header("Content-Type: application/json; charset=utf-8");
$file = __DIR__ . "/../data/notes.json";

if (!file_exists($file))
    file_put_contents($file, json_encode([]));
$notes = json_decode(file_get_contents($file), true);
if ($notes === null)
    $notes = [];

$action = $_GET['action'] ?? '';

if ($action === 'read') {
    echo json_encode($notes, JSON_PRETTY_PRINT);
    exit;
}

if ($action === 'delete') {
    $id = (int) ($_GET['id'] ?? 0);
    $notes = array_filter($notes, fn($n) => (int) $n['id'] !== $id);
    file_put_contents($file, json_encode(array_values($notes), JSON_PRETTY_PRINT));
    echo json_encode(["status" => "deleted", "id" => $id]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $important = !empty($data['important']); // true/false
    if (!empty($data['id'])) {
        foreach ($notes as &$n) {
            if ((int) $n['id'] === (int) $data['id']) {
                $n['category'] = $data['category'];
                $n['subject'] = $data['subject'] ?? "";
                $n['note'] = $data['note'];
                $n['important'] = $important; // NOVO
            }
        }
    } else {
        $id = count($notes) ? max(array_column($notes, 'id')) + 1 : 1;
        $notes[] = [
            "id" => $id,
            "category" => $data['category'],
            "subject" => $data['subject'] ?? "",
            "note" => $data['note'],
            "important" => $important // NOVO
        ];
    }
    file_put_contents($file, json_encode($notes, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success"]);
    exit;
}


// Kada dodaješ ili menjaš belešku:
if (!empty($data['id'])) {
    foreach ($notes as &$n) {
        if ((int) $n['id'] === (int) $data['id']) {
            $n['category'] = $data['category'];
            $n['subject'] = $data['subject']; // NOVO
            $n['note'] = $data['note'];
        }
    }
} else {
    $id = count($notes) ? max(array_column($notes, 'id')) + 1 : 1;
    $notes[] = [
        "id" => $id,
        "category" => $data['category'],
        "subject" => $data['subject'], // NOVO
        "note" => $data['note']
    ];
}
