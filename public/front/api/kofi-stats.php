<?php
header("Content-Type: application/json");
$dataFile = __DIR__ . '/../data/kofi.json';
$kofiData = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$kofiData['total_clicks'] = $kofiData['total_clicks'] ?? 0;
echo json_encode($kofiData);
?>