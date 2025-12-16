<?php
$year = $_GET['year'] ?? date("Y");
$month = $_GET['month'] ?? date("m");
?>

<main>
    <div class="container mt-5">
        <div class="row g-2 mb-4">
            <div class="col-12">
                <h1 class="text-center mb-5">RASPORED</h1>
            </div>
            <div class="col-md-6 offset-md-3">
                <select id="monthSelect" class="form-select mb-2 text-center btn btn-primary">
                    <?php for ($m = 1; $m <= 12; $m++):
                        $val = str_pad($m, 2, "0", STR_PAD_LEFT); ?>
                        <option value="<?= $val ?>" <?= $month == $val ? 'selected' : '' ?>>
                            <?= date("F", mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select id="yearSelect" class="form-select text-center btn btn-primary">
                    <?php for ($y = date("Y") - 2; $y <= date("Y") + 2; $y++): ?>
                        <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div id="scheduleContainer"></div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                <h5 class="mb-2">Broj radnih dana i časova po mesecima u 2025.</h5>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table">
                        <table class="col table text-center table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center w-20"><strong>Meseci 2025.</strong></th>
                                    <th class="text-center"><strong>Broj radnih dana</strong></th>
                                    <th class="text-center"><strong>Časovi rada</strong></th>
                                </tr>
                            </thead>
                            <tbody id="workdays-body"></tbody>
                        </table>
                        <div class="text-center mt-3">
                            <button id="saveBtn" class="btn btn-success">💾 Sačuvaj izmene</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="/js/schedule.js"></script>
<script src="/js/working-hours.js"></script>