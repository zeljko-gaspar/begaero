<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    /**
     * Lista korisnika koji čekaju odobrenje
     */
    public function index(): View
    {
        $users = User::whereNull('approved_at')->get();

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
            ->route('pages.admin.pending')
            ->with('success', 'Korisnik je uspešno odobren.');
    }
}
