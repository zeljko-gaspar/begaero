<?php
$dataFile = __DIR__ . '/../data/stats.json';
$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// ko-fi
$dataFile = __DIR__ . '/../data/kofi.json';
$kofiData = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$totalClicks = $kofiData['total_clicks'] ?? 0;
?>

<style>
    table {
        width: 700px;
        margin: 30px auto;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    th,
    td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #007bff;
        color: white;
        cursor: pointer;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .category {
        font-weight: bold;
        color: #007bff;
    }
</style>
<main>
    <div class="container mb-5 mt-5">
        <div class="row">
            <h1 class="text-center mb-5">📈 STATISTIKA <small class="text-muted">20.10.2025. 00:00</small></h1>
            <?php if (empty($data)): ?>
                <p style="text-align:center;color:#666;">Još uvek nema podataka.</p>
            <?php else: ?>
                <table id="statsTable">
                    <thead>
                        <tr>
                            <th>Kategorija</th>
                            <th>Dogadjaj</th>
                            <th>Broj korišćenja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $category => $events): ?>
                            <?php foreach ($events as $event => $count): ?>
                                <tr>
                                    <td class="category"><?= htmlspecialchars($category) ?></td>
                                    <td><?= htmlspecialchars($event) ?></td>
                                    <td><?= htmlspecialchars($count) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <h3>KO-FI STATISTIKA</h3>
            <table cellpadding="5" cellspacing="0">
                <tr>
                    <th>Alat / Dugme</th>
                    <th>Broj klikova/donacija</th>
                </tr>
                <tr>
                    <td>Ko-fi donacija</td>
                    <td><?php echo $totalClicks; ?></td>
                </tr>
            </table>
            <div id="kofi-widget-container"></div>
            <div id="kofiStat" style="margin-top:10px;font-weight:bold;"></div>
        </div>
    </div>
</main>
<script src="/js/stats.js"></script>
<script src="/js/kofi-stats.js"></script>