<?php
header("Content-Type: application/json");

$dataFile = __DIR__ . '/../data/salary.json';
if (!file_exists($dataFile))
    file_put_contents($dataFile, "{}");
$data = json_decode(file_get_contents($dataFile), true);

$year = $_POST['year'] ?? date("Y");
$month = $_POST['month'] ?? date("m");

if (!isset($data[$year]))
    $data[$year] = [];
if (!isset($data[$year][$month]))
    $data[$year][$month] = ["title" => "$month/$year", "payments" => []];

// Brisanje
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    unset($data[$year][$month]["payments"][$id]);
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(["success" => true]);
    exit;
}

// Snimanje
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $amount = $_POST['amount'] ?? "";
    $date = $_POST['date'] ?? "";
    $note = $_POST['note'] ?? "";

    if ($id === "new")
        $id = uniqid();

    $data[$year][$month]["payments"][$id] = [
        "amount" => $amount,
        "date" => $date,
        "note" => $note
    ];

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(["success" => true]);
    exit;
}

// Render
$payments = $data[$year][$month]["payments"];
$totalAmount = 0;
foreach ($payments as $p)
    $totalAmount += floatval($p['amount'] ?? 0);

// Sum po mesecima (sort od decembra ka januaru)
$yearTotal = 0;
$monthSummary = [];
foreach ($data[$year] as $m => $monthData) {
    $monthSum = 0;
    foreach ($monthData["payments"] as $p) {
        $monthSum += floatval($p['amount'] ?? 0);
        $yearTotal += floatval($p['amount'] ?? 0);
    }
    $monthSummary[intval($m)] = [
        "count" => count($monthData["payments"]),
        "sum" => $monthSum
    ];
}
krsort($monthSummary);

// Ukupno svih godina
$allTotal = 0;
foreach ($data as $y => $months) {
    foreach ($months as $m => $monthData) {
        foreach ($monthData["payments"] as $p) {
            $allTotal += floatval($p['amount'] ?? 0);
        }
    }
}

ob_start();
?>
<div class="card mb-5">
    <div class="card-body">
        <h5 class="card-title text-center">
            <?= $data[$year][$month]["title"] ?>
            <span class="badge bg-primary ms-2">Ukupno: <?= number_format($totalAmount, 2) ?> RSD</span>
        </h5>
    </div>
    <ul class="list-group list-group-flush">
        <?php foreach ($payments as $id => $p): ?>
            <li class="list-group-item d-flex gap-2 align-items-center flex-wrap" data-id="<?= $id ?>">
                <input type="text" class="btn btn-primary form-control form-control-sm amount-input"
                    value="<?= htmlspecialchars($p['amount']) ?>" placeholder="Iznos" style="max-width:100px;">
                <input type="date" class="btn btn-primary form-control form-control-sm date-input"
                    value="<?= htmlspecialchars($p['date']) ?>" style="max-width:150px;">
                <input type="text" class="btn btn-primary form-control form-control-sm note-input"
                    value="<?= htmlspecialchars($p['note']) ?>" placeholder="Napomena" style="max-width:200px;">
                <button class="btn btn-sm btn-success save-btn">Snimi</button>
                <button class="btn btn-sm btn-danger delete-btn">Obriši</button>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="card-footer">
        <button class="btn btn-sm btn-primary" id="addPaymentBtn">Dodaj isplatu</button>
    </div>
</div>

<!-- Pregled meseci -->
<div class="card">
    <div class="card-body">
        <h6 class="card-title">Pregled po mesecima (<?= $year ?>)</h6>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Mesec</th>
                    <th>Broj isplata</th>
                    <th>Ukupan iznos (RSD)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($monthSummary as $m => $sum): ?>
                    <tr>
                        <td><?= date("F", mktime(0, 0, 0, $m, 1)) ?></td>
                        <td><?= $sum['count'] ?></td>
                        <td><?= number_format($sum['sum'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$html = ob_get_clean();
echo json_encode([
    "success" => true,
    "html" => $html,
    "yearTotal" => number_format($yearTotal, 2),
    "allTotal" => number_format($allTotal, 2)
]);
