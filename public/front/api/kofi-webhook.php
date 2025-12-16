<?php
header("Content-Type: application/json");
$dataFile = __DIR__ . '/../data/kofi.json';

// Uzmi payload iz Ko-fi
$payload = json_decode(file_get_contents("php://input"), true);

// Učitaj postojeće podatke
$kofiData = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// Brojanje klikova/donacija
$kofiData['total_clicks'] = ($kofiData['total_clicks'] ?? 0) + 1;

// Sačuvaj
file_put_contents($dataFile, json_encode($kofiData, JSON_PRETTY_PRINT));

// Odgovor Ko-fi
http_response_code(200);
echo json_encode(['status' => 'ok']);
?>