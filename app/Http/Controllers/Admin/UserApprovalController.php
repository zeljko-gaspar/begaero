<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    /**
     * Lista neodobrenih korisnika
     */
    public function index(): View
    {
        $users = User::whereNull('approved_at')->whereNull('rejected_at')
            ->get();

        return view('admin.users.pending', compact('users'));
    }

    /**
     * Odobravanje korisnika
     */
    public function approve(User $user): RedirectResponse
    {
        $user->update([
            'approved_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('status', 'Korisnik je uspešno odobren.');
    }

    public function reject(User $user)
    {
        $user->update([
            'rejected_at' => now(),
            'approved_at' => null,
        ]);

        return redirect()
            ->route('admin.users.pending')
            ->with('status', 'Korisnik je odbijen.');
    }
}
