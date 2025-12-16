@extends('layouts.main')

@section('title', 'EVIDENCIJA PALETA')

@section('content')
<main>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mb-4">
                <h1 class="text-center my-5">EVIDENCIJA PALETA</h1>

                <h2>Saldo po špedicijama</h2>

                <table id="saldoTable">
                    <tr>
                        <th>Špediter</th>
                        <th>Trenutno paleta</th>
                    </tr>
                    <?php foreach ($spediters as $s): ?>
                        <tr>
                            <td><?= $s ?></td>
                            <td class="saldo">0</td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <div class="col-md-6 offset-md-3">
                <h2>Dodaj transakciju</h2>
                <form id="transactionForm">
                    <div class="form-group">
                        <label>Datum: <input class="btn btn-primary" type="date" name="date"
                                value="<?= date('Y-m-d') ?>">
                        </label>
                        <label>Vreme: <input class="btn btn-primary" type="time" name="time"
                                value="<?= date('H:i') ?>"></label>
                    </div>

                    <label>Tip:</label>
                    <div class="form-check radio-group">
                        <label><input type="radio" name="type" value="unos"> Unos</label>
                        <label><input type="radio" name="type" value="razduzenje" checked>
                            Razduženje</label>
                    </div>
                    <div class="form-group">
                        <label>Špediter:
                            <select class="btn btn-primary" name="spediter">
                                <?php foreach ($spediters as $s): ?>
                                    <option value="<?= $s ?>"><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Količina: <input class="btn btn-primary" type="number" name="quantity" min="1"
                                required></label>
                    </div>
                    <div class="form-group">
                        <label class="w-100">Napomena: <textarea class="btn btn-primary text-left "
                                name="note"></textarea></label>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Sačuvaj</button>
                    </div>
                </form>
                <h2>Lista transakcija</h2>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table">
                        <table id="transactionsTable">
                            <tr>
                                <th>Datum</th>
                                <th>Vreme</th>
                                <th>Tip</th>
                                <th>Špediter</th>
                                <th>Količina</th>
                                <th>Napomena</th>
                            </tr>
                        </table>
                    </div>
                </div>
                <button class="btn btn-primary mb-3" id="showArchiveBtn">Prikaži arhivu</button>
                <div id="archiveSection" class="mb-5" style="display:none;">
                    <h2>Arhiva</h2>
                    <div class="responsive-table-wrap mb-5">
                        <div class="responsive-table"></div>
                        <table id="archiveTable">
                            <tr>
                                <th>Datum</th>
                                <th>Vreme</th>
                                <th>Tip</th>
                                <th>Špediter</th>
                                <th>Količina</th>
                                <th>Napomena</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 offset-md-3 mb-5">
            <button id="resetBtn" class="danger">Resetuj sve</button>
        </div>
    </div>
</main>
@endsection
@push('scripts')
    <script src="{{ asset('assets/js/paletes.js') }}"></script>
@endpush
