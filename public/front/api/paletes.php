<?php
require __DIR__ . "/../db.php";

header('Content-Type: application/json; charset=utf-8');

$maxTransactions = 100;

// =============================
// GET – vraća sve podatke
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {

    $stmt = $pdo->query("SELECT * FROM paletes ORDER BY id ASC");
    $transactions = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM paletes_archive ORDER BY id ASC");
    $archive = $stmt->fetchAll();

    echo json_encode([
        "transactions" => $transactions,
        "archive" => $archive
    ]);
    exit;
}

// =============================
// POST – resetovanje
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {

    $pdo->exec("TRUNCATE TABLE paletes");
    $pdo->exec("TRUNCATE TABLE paletes_archive");

    echo json_encode(["success" => true]);
    exit;
}

// =============================
// POST – dodavanje transakcije
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['date'] ?: date("Y-m-d");
    $time = $_POST['time'] ?: date("H:i");
    $type = $_POST['type'];
    $spediter = $_POST['spediter'];
    $quantity = (int) $_POST['quantity'];
    $note = $_POST['note'] ?? "";

    // ubacujemo u glavnu tabelu
    $stmt = $pdo->prepare("
        INSERT INTO paletes (date, time, type, spediter, quantity, note)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$date, $time, $type, $spediter, $quantity, $note]);

    // proveravamo da li ima više od maxTransactions
    $count = $pdo->query("SELECT COUNT(*) FROM paletes")->fetchColumn();

    if ($count > $maxTransactions) {

        // uzmemo najstariju
        $row = $pdo->query("SELECT * FROM paletes ORDER BY id ASC LIMIT 1")->fetch();

        // prebacimo u arhivu
        $stmt = $pdo->prepare("
            INSERT INTO paletes_archive (date, time, type, spediter, quantity, note)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$row['date'], $row['time'], $row['type'], $row['spediter'], $row['quantity'], $row['note']]);

        // obrišemo iz glavne
        $pdo->prepare("DELETE FROM paletes WHERE id = ?")->execute([$row['id']]);
    }

    // vratimo sveže stanje
    $transactions = $pdo->query("SELECT * FROM paletes ORDER BY id ASC")->fetchAll();
    $archive = $pdo->query("SELECT * FROM paletes_archive ORDER BY id ASC")->fetchAll();

    echo json_encode([
        "success" => true,
        "transactions" => $transactions,
        "archive" => $archive
    ]);
    exit;
}
