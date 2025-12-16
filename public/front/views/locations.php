<style>
    .pozicija {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin: 5px 0;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .pozicija.zauzeta {
        text-decoration: line-through;
        background-color: #f8d7da;
        border-color: #dc3545;
    }

    .accordion-collapse {
        height: 0;
        overflow: hidden;
        transition: height 0.3s ease;
    }

    .accordion-collapse.show {
        height: auto;
        /* ovo ćemo u JS-u zameniti stvarnom visinom */
    }
</style>

<main class="container mt-5">
    <h1 class="text-center mb-5">POZICIJE U MAGACINU</h1>
    <div class="row mb-4">
        <div class="col-md-3"> <label class="fw-bold">Filter po statusu:</label> <select id="filterStatus"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="slobodne">Samo slobodne</option>
                <option value="zauzete">Samo zauzete</option>
            </select> </div>
        <div class="col-md-3"> <label class="fw-bold">Filter po visini:</label> <select id="filterVisina"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="niske">Niske</option>
                <option value="visoke">Visoke</option>
            </select> </div>
        <div class="col-md-3"> <label class="fw-bold">Filter po tipu:</label> <select id="filterTip"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="uvozna">Uvozne</option>
                <option value="izvozna">Izvozne</option>
            </select> </div>
        <div class="col-md-3 align-self-end"> <button id="btnReset" class="btn btn-secondary">Resetuj filtere</button>
        </div>
    </div>
    <div class="mb-3 text-center"> <button id="btnAdd" class="btn btn-primary btn-sm">Dodaj poziciju</button> </div>
    <div id="statistika" class="mb-4 fw-bold text-center"></div>
    <div class="mb-4 fw-bold text-center">
        <p id="lastModified" class="text-muted"></p>
    </div>
    <h4>Uvozne pozicije</h4>
    <div id="uvozne" class="mb-5"></div>
    <h4>Izvozne pozicije</h4>
    <div id="izvozne"></div>
</main> <!-- Modal -->
<div class="modal fade" id="pozModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pozicija</h5> <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"> <input type="hidden" id="pozicijaId">
                <div class="mb-3"> <label class="form-label">Naziv pozicije:</label> <input type="text"
                        id="pozicijaNaziv" class="form-control" /> </div>
                <div class="mb-3"> <label class="form-label">Regal:</label> <select id="pozicijaRegal"
                        class="form-select">
                        <option value="">--Izaberi regal--</option>
                        <option>S</option>
                        <option>A</option>
                        <option>B</option>
                        <option>C</option>
                        <option>D</option>
                        <option>DG</option>
                        <option>DGR</option>
                        <option>FRZ</option>
                        <option>P</option>
                        <option>PR</option>
                        <option>PRIJEM</option>
                        <option>PLATFORMA</option>
                        <option>STREHA</option>
                        <option>1525</option>
                        <option>IZDAVANJE</option>
                    </select> </div>
                <div class="mb-3"> <label class="form-label">Tip pozicije:</label><br /> <input type="radio"
                        name="pozicijaTip" value="uvozna" checked /> Uvozna <input type="radio" name="pozicijaTip"
                        value="izvozna" class="ms-3" /> Izvozna </div>
            </div>
            <div class="modal-footer"> <button type="button" id="btnSave" class="btn btn-success">Sačuvaj</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Otkaži</button>
            </div>
        </div>
    </div>
</div>

<script src="js/locations.js"></script>