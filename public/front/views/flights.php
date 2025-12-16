<main>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="my-5 text-center">RED LETENJA</h1>

                <div class="controls">
                    <label><input class="btn btn-primary" type="checkbox" id="chkDolazak" checked> Dolasci</label>
                    <label><input class="btn btn-primary" type="checkbox" id="chkOdlazak" checked> Odlasci</label>
                    <input class="btn btn-primary" type="date" id="datumFilter">
                    <input class="btn btn-primary" type="text" id="letFilter" placeholder="Broj leta (JU, W6...)">
                    <input class="btn btn-primary" type="text" id="statusFilter" placeholder="Status (LAN, DEP...)">
                    <button class="btn btn-primary" id="resetBtn">Resetuj</button>
                    <button class="btn btn-primary" id="refreshBtn">Osveži</button>
                </div>
                <div class="status" id="lastUpdate">Učitavam podatke...</div>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table vh-50">
                        <table class="flight-table" id="tabela">
                            <thead>
                                <tr>
                                    <th data-sort="tip">Tip</th>
                                    <th data-sort="broj_leta">Broj leta</th>
                                    <th data-sort="destinacija">Destinacija</th>
                                    <th data-sort="st">Planirano</th>
                                    <th>Očekivano</th>
                                    <th data-sort="remark">Status</th>
                                    <th>Datum</th>
                                    <th>Gate/Bay</th>
                                    <th>Terminal</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="/js/flights.js"></script>