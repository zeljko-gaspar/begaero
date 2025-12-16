<?php
$flightsData = [
    "JU131" => ["arrival_time" => "12:50", "origin" => "SVO"],
    "JU133" => ["arrival_time" => "22:20", "origin" => "SVO"],
    "JU135" => ["arrival_time" => "00:55", "origin" => "SVO"],
    "JU137" => ["arrival_time" => "05:00", "origin" => "SVO"],
    "JU143" => ["arrival_time" => "16:20", "origin" => "BUD"],
    "JU145" => ["arrival_time" => "23:00", "origin" => "BUD"],
    "JU175" => ["arrival_time" => "00:05", "origin" => "PRG"],
    "JU211" => ["arrival_time" => "10:10", "origin" => "LHR"],
    "JU215" => ["arrival_time" => "17:10", "origin" => "LHR"],
    "JU241" => ["arrival_time" => "12:25", "origin" => "CDG"],
    "JU243" => ["arrival_time" => "22:50", "origin" => "CDG"],
    "JU261" => ["arrival_time" => "12:15", "origin" => "AMS"],
    "JU263" => ["arrival_time" => "22:40", "origin" => "AMS"],
    "JU293" => ["arrival_time" => "23:15", "origin" => "HAM"],
    "JU315" => ["arrival_time" => "22:10", "origin" => "VIE"],
    "JU331" => ["arrival_time" => "11:10", "origin" => "ZRH"],
    "JU351" => ["arrival_time" => "11:45", "origin" => "FRA"],
    "JU353" => ["arrival_time" => "22:15", "origin" => "FRA"],
    "JU357" => ["arrival_time" => "22:10", "origin" => "BER"],
    "JU383" => ["arrival_time" => "23:05", "origin" => "ARN"],
    "JU401" => ["arrival_time" => "11:05", "origin" => "FCO"],
    "JU405" => ["arrival_time" => "22:10", "origin" => "FCO"],
    "JU417" => ["arrival_time" => "11:10", "origin" => "MXP"],
    "JU419" => ["arrival_time" => "22:45", "origin" => "MXP"],
    "JU423" => ["arrival_time" => "17:15", "origin" => "IST"],
    "JU427" => ["arrival_time" => "05:00", "origin" => "IST"],
    "JU483" => ["arrival_time" => "19:30", "origin" => "LCA"],
    "JU485" => ["arrival_time" => "23:05", "origin" => "LCA"],
    "JU487" => ["arrival_time" => "05:45", "origin" => "LCA"],
    "JU501" => ["arrival_time" => "04:45", "origin" => "JFK"],
    "JU569" => ["arrival_time" => "04:45", "origin" => "OPO"],
    "JU573" => ["arrival_time" => "21:30", "origin" => "MAD"],
    "JU585" => ["arrival_time" => "21:50", "origin" => "BCN"],
    "JU591" => ["arrival_time" => "12:35", "origin" => "VLC"],
    "JU593" => ["arrival_time" => "23:40", "origin" => "VLC"],
    "JU605" => ["arrival_time" => "21:25", "origin" => "ZAG"],
    "JU625" => ["arrival_time" => "22:10", "origin" => "LJU"],
    "JU661" => ["arrival_time" => "09:04", "origin" => "TGD"],
    "JU663" => ["arrival_time" => "16:13", "origin" => "TGD"],
    "JU665" => ["arrival_time" => "22:35", "origin" => "TGD"],
    "JU987" => ["arrival_time" => "14:55", "origin" => "PVG"],
    "JU989" => ["arrival_time" => "04:25", "origin" => "CAN"],
    "JU797" => ["arrival_time" => "05:10", "origin" => "SKP"],
    "LO571" => ["arrival_time" => "13:20", "origin" => "WAW"],
    "LO573" => ["arrival_time" => "16:35", "origin" => "WAW"],
    "PC373" => ["arrival_time" => "15:55", "origin" => "SAW"],
    "LX1412" => ["arrival_time" => "08:35", "origin" => "ZRH"],
    "LX1416" => ["arrival_time" => "14:00", "origin" => "ZRH"],
    "LX1418" => ["arrival_time" => "19:10", "origin" => "ZRH"],
    "LH1410" => ["arrival_time" => "13:10", "origin" => "FRA"],
    "LH1412" => ["arrival_time" => "15:45", "origin" => "FRA"],
    "LH1414" => ["arrival_time" => "23:55", "origin" => "FRA"],
    "LH1734" => ["arrival_time" => "12:15", "origin" => "MUC"],
    "LH1736" => ["arrival_time" => "16:25", "origin" => "MUC"],
    "LH1738" => ["arrival_time" => "23:35", "origin" => "MUC"],
    "LH6446S" => ["arrival_time" => "11:00", "origin" => "VIE"],
    "LH6448S" => ["arrival_time" => "11:00", "origin" => "VIE"],
    "LH6448A" => ["arrival_time" => "11:00", "origin" => "VIE"],
    "OS725" => ["arrival_time" => "23:30", "origin" => "VIE"],
    "OS739" => ["arrival_time" => "23:35", "origin" => "VIE"],
    "HU7969" => ["arrival_time" => "08:00", "origin" => "PEK"],
    "OSTALO" => ["arrival_time" => "00:00", "origin" => "000"],
];
$today = date("d.m.Y");
?>
<main class="flight-announcements-page">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-5">
                <h1 class="mt-5 mb-5 text-center">NAJAVE LETOVA - UVOZ</h1>
                <h2 class="mb-3">Letovi: <?= $today ?></h2>
                <form id="importForm">
                    <input class="btn btn-primary" type="hidden" id="flightId">

                    <label>Flight Number:</label>
                    <select class="btn btn-primary" id="flight_number" required>
                        <option value="">--Izaberi let--</option>
                        <?php foreach ($flightsData as $fn => $d): ?>
                            <option value="<?= $fn ?>" data-arrival="<?= $d['arrival_time'] ?>"
                                data-origin="<?= $d['origin'] ?>">
                                <?= $fn ?> (<?= $d['origin'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select><br><br>

                    <label>Arrival Time:</label>
                    <input class="btn btn-primary" type="time" id="arrival_time" readonly>
                    <label>Origin:</label>
                    <input class="btn btn-primary" type="text" id="origin" readonly><br><br>

                    <h3>ULD Type</h3>
                    <label><input class="btn btn-primary" type="checkbox" checked value="Bulk" id="uld_bulk">
                        Bulk</label>

                    <label><input class="btn btn-primary" type="checkbox" value="PMC" id="uld_pmc"> PMC (Qty)</label>
                    <input class="btn btn-primary" type="number" id="pmc_qty" placeholder="-" value="1"
                        style="width:80px;">

                    <label><input class="btn btn-primary" type="checkbox" value="AKA" id="uld_aka"> AKA (Qty)</label>
                    <input class="btn btn-primary" type="number" id="aka_qty" placeholder="-" value="1"
                        style="width:80px;"><br><br>

                    <label>Total AWB:</label>
                    <input class="btn btn-primary" type="number" id="total_awb" required>
                    <label>Total PCs:</label>
                    <input class="btn btn-primary" type="number" id="total_pcs" required>
                    <label>Total Weight (kg):</label>
                    <input class="btn btn-primary" type="number" step="0.01" id="total_weight" required><br><br>

                    <label>Notes:</label><br>
                    <textarea class="btn btn-primary text-left" id="notes"></textarea><br><br>

                    <button class="btn btn-primary" type="submit">💾 Snimi najavu</button>
                </form>
            </div>
            <div class="col-12 mb-5">
                <h2 class="mt-5 mb-3">Najave:</h2>
                <div id="imports" class="announcements mb-5"></div>
                <button class="danger w-100" id="clearAll" class="danger">🗑️ Obriši sve letove</button>
            </div>
        </div>
    </div>
</main>
<script src="/js/flight-announcements-import.js"></script>