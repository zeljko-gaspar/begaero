<?php
header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/uld.json';

// napravi prazan fajl ako ne postoji
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

function readData($file)
{
    return json_decode(file_get_contents($file), true) ?: [];
}

function saveData($file, $data)
{
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

$action = $_POST['action'] ?? null;

switch ($action) {
    case 'list':
        echo json_encode(readData($dataFile));
        break;

    case 'add':
        $data = readData($dataFile);
        $new = [
            'id' => uniqid(),
            'company' => $_POST['company'],
            'uldType' => $_POST['uldType'],
            'uldCode' => strtoupper($_POST['uldCode']),
            'status' => 'zadužen', // default
        ];
        $data[] = $new;
        saveData($dataFile, $data);
        echo json_encode(['success' => true, 'item' => $new]);
        break;

    case 'toggle':
        $id = $_POST['id'];
        $data = readData($dataFile);
        foreach ($data as &$item) {
            if ($item['id'] === $id) {
                $item['status'] = $item['status'] === 'zadužen' ? 'razdužen' : 'zadužen';
                break;
            }
        }
        saveData($dataFile, $data);
        echo json_encode(['success' => true]);
        break;

    case 'edit':
        $id = $_POST['id'];
        $data = readData($dataFile);
        foreach ($data as &$item) {
            if ($item['id'] === $id) {
                $item['company'] = $_POST['company'];
                $item['uldType'] = $_POST['uldType'];
                $item['uldCode'] = strtoupper($_POST['uldCode']);
                break;
            }
        }
        saveData($dataFile, $data);
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = $_POST['id'];
        $data = array_filter(readData($dataFile), fn($item) => $item['id'] !== $id);
        saveData($dataFile, array_values($data));
        echo json_encode(['success' => true]);
        break;

    case 'deleteRazduzeni':
        $company = $_POST['company'];
        $data = array_filter(
            readData($dataFile),
            fn($item) =>
            !($item['company'] === $company && $item['status'] === 'razdužen')
        );
        saveData($dataFile, array_values($data));
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Unknown action']);
}
