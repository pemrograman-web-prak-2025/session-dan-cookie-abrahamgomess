<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        // Jika belum login, redirect ke halaman login
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika admin
        if ($user->isAdmin()) {
            $totalItems = Item::count();
            $totalUsers = User::where('role', 'user')->count();
            $activePeminjamans = Peminjaman::where('status', 'dipinjam')->count();
            $overduePeminjamans = Peminjaman::where('status', 'dipinjam')
                ->where('tanggal_kembali_rencana', '<', now()->toDateString())
                ->count();

            $recentPeminjamans = Peminjaman::with(['user', 'item'])
                ->latest()
                ->limit(10)
                ->get();

            return view('dashboard.admin', compact(
                'totalItems',
                'totalUsers',
                'activePeminjamans',
                'overduePeminjamans',
                'recentPeminjamans'
            ));
        }

        // Jika user biasa
        $myPeminjamans = Peminjaman::where('user_id', $user->id)
            ->with('item')
            ->latest()
            ->get();

        $activePeminjamans = $myPeminjamans->where('status', 'dipinjam');
        $overduePeminjamans = $activePeminjamans->filter(fn($p) => $p->isOverdue());

        return view('dashboard.user', compact(
            'myPeminjamans',
            'activePeminjamans',
            'overduePeminjamans'
        ));
    }
}