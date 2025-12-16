<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

$osnovna_bruto = floatval($input['osnovna_bruto'] ?? 0);
$radni_sati = floatval($input['radni_sati'] ?? 0);
$ostvareni_sati = floatval($input['ostvareni_sati'] ?? 0);
$nocni_sati = floatval($input['nocni_sati'] ?? 0);
$prekovremeni_sati_user = floatval($input['prekovremeni_sati'] ?? 0);
$stimulacija = floatval($input['stimulacija'] ?? 0);
$sezonski_bonus = floatval($input['sezonski_bonus'] ?? 0);
$topli_obrok = floatval($input['topli_obrok'] ?? 9586);
$regres = floatval($input['regres'] ?? 8987.16);
$bonus_bruto_input = isset($input['bonus_bruto']) ? $input['bonus_bruto'] : null;
$bonus_ispravka = floatval($input['bonus_ispravka'] ?? 1906);
$neoporezivi_deo = floatval($input['neoporezivi_deo'] ?? 28423);
$obustave = floatval($input['obustave'] ?? 0);
$praznici_sati = floatval($input['praznici_sati'] ?? 0);
$odsustvo_sati = floatval($input['odsustvo_sati'] ?? 0);
$minuli_rad_proc = floatval($input['minuli_rad'] ?? 0);

$preko_koef = 1.28;
$nocni_koef = 0.30;
$placeno_koef = 784.05;
$praznik_koef = 1.00;

if ($radni_sati <= 0) {
    echo json_encode(["error" => "Broj radnih sati u mesecu mora biti veći od 0"]);
    exit;
}

$satnica = $osnovna_bruto / $radni_sati;

$prekovremeni_sati = max(0, $ostvareni_sati - $radni_sati);
if ($prekovremeni_sati == 0 && $prekovremeni_sati_user > 0) {
    $prekovremeni_sati = $prekovremeni_sati_user;
}

$bruto_redovan = $osnovna_bruto;
$bruto_minuli_rad = round($bruto_redovan * ($minuli_rad_proc / 100), 2);
$bruto_stimulacija = round($stimulacija, 2);
$bruto_prekovremeni = round($satnica * $prekovremeni_sati * $preko_koef, 2);
$bruto_nocni = round($satnica * $nocni_sati * $nocni_koef, 2);
$bruto_praznici = round($praznici_sati * $satnica * $praznik_koef, 2);
$bruto_odsustvo = round($odsustvo_sati * $placeno_koef, 2);

$topli_obrok = round($topli_obrok, 2);
$regres = round($regres, 2);

// Definiši minuli rad iznos pre formule bonusa
$minuli_rad_iznos = $bruto_minuli_rad;

// Bonus bruto: koristi ručni unos ako je poslat, inače formula
if ($bonus_bruto_input !== null && $bonus_bruto_input !== '') {
    $bonus_bruto = round(floatval($bonus_bruto_input), 2);
} else {
    $bonus_bruto = round(($osnovna_bruto + $minuli_rad_iznos) * 0.07, 2);
}

$bonus_ispravka = round($bonus_ispravka, 2);

// NETO OSNOVNA
$osnovica_za_porez_osnovna = max(0, $bruto_redovan - $neoporezivi_deo);
$porez_osnovna = round($osnovica_za_porez_osnovna * 0.10, 2);
$pio_osnovna = round($bruto_redovan * 0.14, 2);
$zdravstveno_osnovna = round($bruto_redovan * 0.0515, 2);
$nezaposlenost_osnovna = round($bruto_redovan * 0.0075, 2);
$neto_osnovna = round($bruto_redovan - ($porez_osnovna + $pio_osnovna + $zdravstveno_osnovna + $nezaposlenost_osnovna), 2);

// Ukupno bruto sa svim dodacima
$bruto_ukupno = $bruto_redovan + $bruto_minuli_rad + $bruto_stimulacija + $bruto_prekovremeni + $bruto_nocni + $bruto_praznici + $bruto_odsustvo + $topli_obrok + $regres + $bonus_bruto + $bonus_ispravka + $sezonski_bonus;
$bruto_ukupno = round($bruto_ukupno, 2);

// Porezi i doprinosi za ukupno
$osnovica_za_porez = max(0, $bruto_ukupno - $neoporezivi_deo);
$porez = round($osnovica_za_porez * 0.10, 2);
$pio = round($bruto_ukupno * 0.14, 2);
$zdravstveno = round($bruto_ukupno * 0.0515, 2);
$nezaposlenost = round($bruto_ukupno * 0.0075, 2);

$neto_isplata = round($bruto_ukupno - ($porez + $pio + $zdravstveno + $nezaposlenost) - $obustave, 2);

$response = [
    "bruto" => $bruto_redovan,
    "neto_osnovna" => $neto_osnovna,
    "stimulacija" => $bruto_stimulacija,
    "sezonski_bonus" => $sezonski_bonus,
    "bruto_prekovremeni" => $bruto_prekovremeni,
    "bruto_nocni" => $bruto_nocni,
    "bruto_praznici" => $bruto_praznici,
    "bruto_odsustvo" => $bruto_odsustvo,
    "topli_obrok" => $topli_obrok,
    "regres" => $regres,
    "bonus_bruto" => $bonus_bruto,
    "bonus_ispravka" => $bonus_ispravka,
    "bruto_ukupno" => $bruto_ukupno,
    "osnovica_za_porez" => $osnovica_za_porez,
    "porez" => $porez,
    "pio" => $pio,
    "zdravstveno" => $zdravstveno,
    "nezaposlenost" => $nezaposlenost,
    "neto_isplata" => $neto_isplata,
    "prekovremeni_sati" => $prekovremeni_sati,
    "bruto_minuli_rad" => $bruto_minuli_rad,
    "minuli_rad_proc" => $minuli_rad_proc,
    "satnica" => round($satnica, 2)
];

echo json_encode($response, JSON_PRETTY_PRINT);
