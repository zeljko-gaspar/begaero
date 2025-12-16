<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Palete;
use App\Models\PaleteArchive;

class PaletesApiController extends Controller
{
    protected $maxTransactions = 100;

    /**
     * Prikaz svih transakcija i arhive
     */
    public function index(Request $request)
    {
        $transactions = Palete::orderBy('id', 'asc')->get();
        $archive = PaleteArchive::orderBy('id', 'asc')->get();

        return response()->json([
            'transactions' => $transactions,
            'archive' => $archive
        ]);
    }

    /**
     * Dodavanje nove transakcije
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'nullable|date',
            'time' => 'nullable',
            'type' => 'required|in:unos,razduzenje',
            'spediter' => 'required|string',
            'quantity' => 'required|integer',
            'note' => 'nullable|string'
        ]);

        $date = $data['date'] ?? date('Y-m-d');
        $time = $data['time'] ?? date('H:i');

        // Kreiramo novu transakciju
        Palete::create([
            'date' => $date,
            'time' => $time,
            'type' => $data['type'],
            'spediter' => $data['spediter'],
            'quantity' => $data['quantity'],
            'note' => $data['note'] ?? null,
        ]);

        // Ograničavamo broj transakcija u glavnoj tabeli
        $count = Palete::count();
        if ($count > $this->maxTransactions) {
            $oldest = Palete::orderBy('id', 'asc')->first();

            if ($oldest) {
                // Prebacivanje u arhivu
                PaleteArchive::create([
                    'date' => $oldest->date,
                    'time' => $oldest->time,
                    'type' => $oldest->type,
                    'spediter' => $oldest->spediter,
                    'quantity' => $oldest->quantity,
                    'note' => $oldest->note,
                ]);

                $oldest->delete();
            }
        }

        $transactions = Palete::orderBy('id', 'asc')->get();
        $archive = PaleteArchive::orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'transactions' => $transactions,
            'archive' => $archive
        ]);
    }

    /**
     * Reset svih podataka
     */
    public function reset()
    {
        Palete::truncate();
        PaleteArchive::truncate();

        return response()->json(['success' => true]);
    }
}
