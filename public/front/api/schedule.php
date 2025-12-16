<?php
header("Content-Type: application/json");

$dataFile = __DIR__ . '/../data/schedule.json';
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, "{}");
}
$data = json_decode(file_get_contents($dataFile), true);

$year = $_POST['year'] ?? date("Y");
$month = $_POST['month'] ?? date("m");

// Funkcija za inicijalizaciju meseca
if (!isset($data[$year]))
    $data[$year] = [];
if (!isset($data[$year][$month]))
    $data[$year][$month] = ["title" => "$month/$year", "days" => []];

// Update pojedinačnog dana
if (isset($_POST['day'])) {
    $day = $_POST['day'];
    $value = $_POST['value'] ?? "";
    $note = $_POST['note'] ?? "";

    if (!isset($data[$year][$month]["days"][$day]))
        $data[$year][$month]["days"][$day] = [];

    $data[$year][$month]["days"][$day]["shift"] = $value;
    $data[$year][$month]["days"][$day]["note"] = $note;

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo json_encode(["success" => true, "message" => "Dan ažuriran", "day" => $day, "value" => $value, "note" => $note]);
    exit;
}

// Funkcija za računanje sati
function shiftToHours($shift)
{
    if (preg_match('/(\d{2})-(\d{2})/', $shift, $m)) {
        $start = (int) $m[1];
        $end = (int) $m[2];
        if ($end < $start)
            $end += 24;
        return $end - $start;
    }
    return 0;
}

// Render rasporeda za mesec
$raspored = $data[$year][$month];
$totalHours = 0;
foreach ($raspored["days"] as $day) {
    $totalHours += shiftToHours($day["shift"] ?? "");
}

// Generisanje HTML-a
ob_start();
?>
<div class="card mb-5">
    <div class="card-body">
        <h5 class="card-title text-center">
            <?= $raspored["title"] ?>
            <span class="badge bg-primary ms-2">Ukupno sati: <?= $totalHours ?></span>
        </h5>
    </div>
    <ul class="list-group list-group-flush">
        <?php for ($d = 1; $d <= 31; $d++):
            $day = str_pad($d, 2, "0", STR_PAD_LEFT);
            $shift = $raspored["days"][$day]["shift"] ?? "";
            $note = $raspored["days"][$day]["note"] ?? "";
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                <span><?= $day . "." . $month . "." ?></span>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <input type="text" class="form-control form-control-sm day-input" data-day="<?= $day ?>"
                        value="<?= htmlspecialchars($shift) ?>" style="max-width:100px; text-align:center;">
                    <?php foreach (['07-19', '19-07', 'OFF'] as $s): ?>
                        <button type="button"
                            class="btn btn-sm shift-btn <?= $shift == $s ? 'btn-success' : 'btn-outline-secondary' ?>"
                            data-value="<?= $s ?>"><?= $s ?></button>
                    <?php endforeach; ?>
                    <input type="text" class="form-control form-control-sm note-input" data-day="<?= $day ?>"
                        placeholder="-" value="<?= htmlspecialchars($note) ?>" style="max-width:185px; opacity:0.7;">
                </div>
            </li>
        <?php endfor; ?>
    </ul>
</div>
<?php
$html = ob_get_clean();
echo json_encode(["success" => true, "html" => $html]);
