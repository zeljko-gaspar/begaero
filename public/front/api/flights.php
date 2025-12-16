<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$xmlUrl = "https://beg.aero/sites/default/files/data/redLetenja.xml";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $xmlUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    echo json_encode(["error" => "Nema odgovora sa beg.aero"]);
    exit;
}

$xml = simplexml_load_string($response);
if (!$xml) {
    echo json_encode(["error" => "Greška pri parsiranju XML fajla"]);
    exit;
}

$flights = [];
foreach ($xml->LET as $flight) {
    $flights[] = [
        "tip" => (string) $flight->TIP,
        "broj_leta" => (string) $flight->BROJ_LETA,
        "destinacija" => (string) $flight->DESTINACIJA,
        "st" => (string) $flight->ST,
        "et" => (string) $flight->ET,
        "remark" => (string) $flight->REMARK,
        "datum" => (string) $flight->DATUM,
        "tip_aviona" => (string) $flight->TIP_AVIONA,
        "gate_bay" => (string) $flight->GATE_BAY,
        "terminal" => (string) $flight->TERMINAL
    ];
}

echo json_encode($flights, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
