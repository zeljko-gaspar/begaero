<?php
$year = $_GET['year'] ?? date("Y");
$month = $_GET['month'] ?? date("m");
?>
<main>
    <div class="container mt-5">
        <div class="row g-2 mb-3">
            <div class="col-12">
                <h1 class="text-center mb-5">PLATE</h1>
            </div>
            <div class="col-md-6 offset-md-3">
                <select id="monthSelect" class="form-select mb-2 btn btn-primary">
                    <?php for ($m = 1; $m <= 12; $m++):
                        $val = str_pad($m, 2, "0", STR_PAD_LEFT); ?>
                        <option value="<?= $val ?>" <?= $month == $val ? 'selected' : '' ?>>
                            <?= date("F", mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select id="yearSelect" class="form-select btn btn-primary">
                    <?php for ($y = 2024; $y <= 2027; $y++): ?>
                        <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6 offset-md-3">
                <div id="salaryContainer"></div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-6 offset-md-3">
                <div class="fw-bold">Ukupno tekuće godine: </div>
                <div class="mb-2" id="yearTotal">0.00 RSD</div>

                <div class="fw-bold">Ukupno svih godina: </div>
                <div class="mb-3" id="allTotal">0.00 RSD</div>
            </div>
        </div>
    </div>
</main>
<script src="/js/salary.js"></script>