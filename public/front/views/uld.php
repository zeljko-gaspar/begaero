<style>
    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    button {
        padding: 5px 10px;
        margin: 2px;
        cursor: pointer;
    }

    .zaduzen {
        color: green;
        font-weight: bold;
    }

    .razduzen {
        color: red;
        font-weight: bold;
    }

    .edit-row select,
    .edit-row input {
        width: 90%;
        padding: 2px;
    }
</style>


<main>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="my-5 text-center">Evidencija ULD opreme</h1>

                <form id="uldForm">
                    <div class="form-group">
                        <label>Avio kompanija:
                            <select class="btn btn-primary" name="company" required>
                                <option value="">--Izaberi--</option>
                                <option value="Air Serbia">Air Serbia</option>
                                <option value="Lufthansa">Lufthansa</option>
                                <option value="Turkish Airlines">Turkish Airlines</option>
                                <option value="Hainan Airlines">Hainan Airlines</option>
                                <option value="DHL">DHL</option>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tip ULD-a:
                            <select class="btn btn-primary" name="uldType" required>
                                <option value="">--Izaberi--</option>
                                <option value="PMC">PMC</option>
                                <option value="PKC">PKC</option>
                                <option value="PAG">PAG</option>
                                <option value="PGE">PGE</option>
                                <option value="AKE">AKE</option>
                                <option value="AKH">AKH</option>
                                <option value="BULK">BULK</option>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Oznaka ULD-a:
                            <input class="btn btn-primary" type="text" name="uldCode" required>
                        </label>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Dodaj</button>
                    </div>
                </form>
                <label class="mb-2">Filter po kompaniji:
                    <select class="btn btn-primary" id="filterCompany">
                        <option value="">Sve</option>
                        <option value="Air Serbia">Air Serbia</option>
                        <option value="Lufthansa">Lufthansa</option>
                        <option value="Turkish Airlines">Turkish Airlines</option>
                        <option value="Hainan Airlines">Hainan Airlines</option>
                        <option value="DHL">DHL</option>
                    </select>
                </label>
                <div class="responsive-table-wrap mb-4">
                    <div class="responsive-table">
                        <table id="uldTable">
                            <thead>
                                <tr>
                                    <th>Kompanija</th>
                                    <th>Tip</th>
                                    <th>Oznaka</th>
                                    <th>Status</th>
                                    <th>Akcije</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <button class="btn danger mb-5" id="deleteRazduzeniBtn">Obriši sve razdužene za izabranu
                    kompaniju</button>
            </div>
        </div>
    </div>
</main>
<script src="/js/uld.js"></script>