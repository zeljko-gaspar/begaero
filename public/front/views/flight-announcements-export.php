<?php
$flightsData = [
    "LH1411" => ["time" => "13:40", "prefix" => "020", "destination" => "FRA"],
    "LH1413" => ["time" => "16:45", "prefix" => "020", "destination" => "FRA"],
    "LH1415" => ["time" => "06:10", "prefix" => "020", "destination" => "FRA"],
    "LH1735" => ["time" => "13:00", "prefix" => "020", "destination" => "MUC"],
    "LH1737" => ["time" => "17:10", "prefix" => "020", "destination" => "MUC"],
    "OS736" => ["time" => "11:05", "prefix" => "020", "destination" => "VIE"],
    "LX1413" => ["time" => "09:25", "prefix" => "724", "destination" => "ZRH"],
    "LX1417" => ["time" => "14:45", "prefix" => "724", "destination" => "ZRH"],
    "LX1419" => ["time" => "19:57", "prefix" => "724", "destination" => "ZRH"],
    "QY943" => ["time" => "19:15", "prefix" => "615", "destination" => "PSA"],
    "QY947" => ["time" => "20:27", "prefix" => "615", "destination" => "MXP"],
    "TK1080" => ["time" => "16:00", "prefix" => "235", "destination" => "IST"],
    "HU7970" => ["time" => "11:00", "prefix" => "880", "destination" => "PEK"],
    "LO572" => ["time" => "14:00", "prefix" => "080", "destination" => "WAW"],
    "LO574" => ["time" => "17:15", "prefix" => "080", "destination" => "WAW"],
    "PC372" => ["time" => "11:31", "prefix" => "624", "destination" => "SAW"],
    "PC374" => ["time" => "16:50", "prefix" => "624", "destination" => "SAW"],
    "KL1982" => ["time" => "06:00", "prefix" => "074", "destination" => "AMS"],
    "KL1984" => ["time" => "12:45", "prefix" => "074", "destination" => "AMS"],
    "DY1955" => ["time" => "20:35", "prefix" => "328", "destination" => "OSL"],
    "JU*" => ["time" => "00:00", "prefix" => "115", "destination" => "BEG"]
];
$today = date("d.m.Y");
?>

<main class="flight-announcements-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mt-5 mb-5 text-center">NAJAVE LETOVA - IZVOZ</h1>
                <h2 class="mb-3">Letovi: <?= $today ?></h2>
                <form id="flightForm">
                    <input type="hidden" id="flightId">
                    <div class="form-group">
                        <label>Broj leta:</label>
                        <select class="btn btn-primary" id="flight_number" required>
                            <option value="">--Izaberi let--</option>
                            <?php foreach ($flightsData as $fn => $data): ?>
                                <option value="<?= $fn ?>" data-time="<?= $data['time'] ?>"
                                    data-prefix="<?= $data['prefix'] ?>" data-destination="<?= $data['destination'] ?>">
                                    <?= $fn ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br><br>
                    </div>
                    <div class="form-group">
                        <label>Vreme:</label>
                        <input class="btn btn-primary" type="time" id="time" readonly>
                        <label>Destinacija:</label>
                        <input class="btn btn-primary" type="text" id="destination" readonly><br><br>
                    </div>
                    <div class="form-check radio-group">
                        <label><input class="form-check-label" type="radio" name="shipment_type" value="bulk" required>
                            Bulk</label>
                        <label><input class="form-check-label" type="radio" name="shipment_type" value="uld">
                            ULD</label>
                    </div><br>
                    <div class="checkbox-group form-check">
                        <label><input class="form-check-label" type="checkbox" id="category_goods" value="Roba">
                            Roba</label>
                        <label><input class="form-check-label" type="checkbox" id="category_mail" value="Pošta">
                            Pošta</label>
                    </div><br>
                    <h3>AWB detlji</h3>
                    <div class="d-flex flex-wrap align-items-center">
                        <input class="btn btn-primary me-3" type="hidden" id="awbId">
                        <div class="form-group">
                            <label>Prefix:</label>
                            <input class="btn btn-primary me-3" type="text" id="awb_prefix" readonly>
                        </div>
                        <div class="form-group">
                            <label>Suffix:</label>
                            <input class="btn btn-primary me-3" type="text" id="awb_suffix" maxlength="4"
                                placeholder="Poslednja 4 broja">
                        </div>
                        <div class="form-group">
                            <label>Količina:</label>
                            <input class="btn btn-primary me-3" type="number" id="awb_quantity" placeholder="Količina">
                        </div>
                        <div class="form-group">
                            <label>Težina (kg):</label>
                            <input class="btn btn-primary me-3" type="number" step="0.01" id="awb_weight"
                                placeholder="Težina">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="button" id="addAwbBtn">Snimi</button>
                        </div>
                    </div>
                    <div id="awbList"></div><br>

                    <label>Napomene:</label><br>
                    <textarea class="btn btn-primary text-left" id="notes"></textarea><br><br>

                    <button class="btn btn-primary" type="submit">💾 Snimi najavu</button>
                </form>
            </div>
            <div class="col-12 mb-5">
                <h2 class="mt-5 mb-3">Najave:</h2>
                <div id="announcements" class="announcements"></div>

                <br><br>
                <button class="danger w-100" id="clearAllBtn">🗑️ Obriši sve letove</button>
            </div>
        </div>
    </div>
</main>
<script src="/js/flight-announcements-export.js"></script>