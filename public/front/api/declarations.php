<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$dataFile = __DIR__ . '/../data/declarations.json';

// Ako fajl ne postoji, napravi ga
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

// Učitaj podatke
$data = json_decode(file_get_contents($dataFile), true);

// Ako je POST — snimanje nove deklaracije
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: text/plain; charset=UTF-8");

    $declaration = $_POST['declaration'] ?? '';

    if (!preg_match('/^\d{4}$/', $declaration)) {
        echo "Nevažeći broj deklaracije!";
        exit;
    }

    $data[] = [
        'declaration' => $declaration,
        'timestamp' => date('d-m-Y H:i:s')
    ];

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo "Sačuvano uspešno!";
    exit;
}

// Ako je GET — vraćanje poslednje deklaracije
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!$data || count($data) === 0) {
        echo json_encode([]);
        exit;
    }

    $last = end($data);
    echo json_encode($last, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
