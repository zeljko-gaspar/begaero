<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

$dataFile = __DIR__ . '/../data/stats.json';

// ako fajl ne postoji, napravi prazan
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, '{}');
}

$data = json_decode(file_get_contents($dataFile), true) ?? [];

// GET – vraća sve podatke
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

// POST – beleži novi događaj
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['category']) || !isset($input['event'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing category or event']);
        exit;
    }

    $category = $input['category'];
    $event = $input['event'];

    if (!isset($data[$category])) {
        $data[$category] = [];
    }

    if (!isset($data[$category][$event])) {
        $data[$category][$event] = 0;
    }

    $data[$category][$event]++;

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo json_encode([
        'category' => $category,
        'event' => $event,
        'count' => $data[$category][$event]
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
