<?php
header('Content-Type: application/json');
$file = '../data/locations.json';

// Učitavanje JSON-a
function ucitaj()
{
    global $file;
    if (!file_exists($file))
        return ['locations' => [], '_lastModified' => date('d.m.Y. \u H:i')];
    return json_decode(file_get_contents($file), true);
}

// Čuvanje JSON-a uz ažuriranje datuma izmene
function sacuvaj($data)
{
    global $file;
    $data['_lastModified'] = date('d.m.Y. \u H:i'); // ažuriramo vreme
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$action = $_GET['action'] ?? '';
$data = ucitaj();

// Ako stari format (nema ključ 'locations'), konvertujemo ga
if (isset($data[0])) {
    $data = [
        'locations' => $data,
        '_lastModified' => date('d.m.Y. \u H:i')
    ];
}

// Vraćanje svih pozicija
if ($action === 'get') {
    echo json_encode($data['locations'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Vraćanje vremena poslednje izmene
if ($action === 'lastModified') {
    echo json_encode(['lastModified' => $data['_lastModified'] ?? 'Nepoznato']);
    exit;
}

// Promena statusa pozicije
if ($action === 'toggle' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    foreach ($data['locations'] as &$p) {
        if ($p['id'] === $id) {
            $p['zauzeta'] = !$p['zauzeta'];
        }
    }
    sacuvaj($data);
    echo json_encode(['success' => true]);
    exit;
}

// Čuvanje / ažuriranje pozicije
if ($action === 'save') {
    $id = $_POST['id'] ?? '';
    $naziv = strtoupper(trim($_POST['naziv']));
    $tip = $_POST['tip'];
    $regal = strtoupper(trim($_POST['regal'] ?? ''));

    if ($id) {
        foreach ($data['locations'] as &$p) {
            if ($p['id'] == $id) {
                $p['naziv'] = $naziv;
                $p['tip'] = $tip;
                $p['regal'] = $regal;
            }
        }
    } else {
        $new = [
            'id' => time(),
            'naziv' => $naziv,
            'tip' => $tip,
            'zauzeta' => false,
            'regal' => $regal
        ];
        $data['locations'][] = $new;
    }

    sacuvaj($data);
    echo json_encode(['success' => true]);
    exit;
}

// Brisanje pozicije
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $data['locations'] = array_values(array_filter($data['locations'], fn($p) => $p['id'] !== $id));
    sacuvaj($data);
    echo json_encode(['success' => true]);
    exit;
}

if ($_GET['action'] === 'lastModified') {
    $file = '../data/locations.json';
    if (file_exists($file)) {
        $lastModified = date("d.m.Y. \u G:i", filemtime($file));
        echo json_encode(['lastModified' => $lastModified]);
    } else {
        echo json_encode(['lastModified' => null]);
    }
    exit;
}

echo json_encode(['error' => 'Nepoznata akcija']);
