<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Salary;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->get('year', date('Y'));
        $month = (int) $request->get('month', date('m'));

        // Dohvati isplate za izabrani mesec
        $payments = Salary::where('year', $year)
            ->where('month', $month)
            ->orderBy('date')
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'amount' => (float) $s->amount,
                'date' => $s->date->format('Y-m-d'),
                'note' => $s->note
            ]);

        // Ukupno tekuće godine
        $yearTotal = Salary::where('year', $year)->sum('amount');

        // Ukupno svih godina
        $allTotal = Salary::sum('amount');

        // Month summary za celu godinu
        $monthSummary = Salary::selectRaw('month, COUNT(*) as count, SUM(amount) as sum')
            ->where('year', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month')
            ->map(fn($m) => [
                'count' => (int) $m->count,
                'sum' => (float) $m->sum
            ]);

        return response()->json([
            'payments' => $payments,
            'yearTotal' => (float) $yearTotal,
            'allTotal' => (float) $allTotal,
            'monthSummary' => $monthSummary,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|exists:salaries,id',
            'year' => 'required|integer',
            'month' => 'required|integer',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        if (!$data['id']) {
            $data['id'] = uniqid();
        }

        $salary = Salary::updateOrCreate(
            ['id' => $data['id']],
            $data
        );

        return response()->json(['success' => true, 'salary' => $salary]);
    }

    public function destroy($id)
    {
        Salary::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
