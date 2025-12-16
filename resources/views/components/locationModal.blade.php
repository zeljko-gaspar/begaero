<div class="modal fade" id="pozModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Pozicija</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="pozicijaId">

                <div class="mb-3">
                    <label class="form-label">Naziv pozicije</label>
                    <input type="text" id="pozicijaNaziv" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Regal</label>
                    <input type="text" id="pozicijaRegal" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tip</label><br>

                    <label class="me-3">
                        <input type="radio" name="pozicijaTip" value="uvozna" checked> Uvozna
                    </label>

                    <label>
                        <input type="radio" name="pozicijaTip" value="izvozna"> Izvozna
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Zatvori</button>
                <button class="btn btn-primary" id="btnSave">Sačuvaj</button>
            </div>

        </div>
    </div>
</div>
