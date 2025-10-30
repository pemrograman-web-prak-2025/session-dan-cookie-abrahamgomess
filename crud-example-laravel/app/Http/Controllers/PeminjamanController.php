<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PeminjamanController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            $peminjamans = Peminjaman::with(['user', 'item', 'approver'])
                ->latest()
                ->paginate(15);
        } else {
            $peminjamans = Peminjaman::where('user_id', optional($user)->id)
                ->with(['item', 'approver'])
                ->latest()
                ->paginate(15);
        }

        return view('peminjamans.index', compact('peminjamans'));
    }

    public function create()
    {
        $items = Item::where('status', 'tersedia')
            ->where('available_quantity', '>', 0)
            ->get();

        return view('peminjamans.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'tanggal_kembali_rencana' => 'required|date|after:today',
            'catatan' => 'nullable|string',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->available_quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Jumlah item tidak tersedia!']);
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'item_id' => $validated['item_id'],
            'quantity' => $validated['quantity'],
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'dipinjam',
        ]);

        $item->decrement('available_quantity', $validated['quantity']);

        return redirect()->route('peminjamans.index')->with('success', 'Permintaan peminjaman berhasil dibuat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->authorize('view', $peminjaman);

        return view('peminjamans.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $this->authorize('update', $peminjaman);

        return view('peminjamans.edit', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $this->authorize('update', $peminjaman);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['status' => 'Hanya peminjaman aktif yang dapat diperbarui!']);
        }

        $validated = $request->validate([
            'tanggal_kembali_rencana' => 'required|date|after:today',
            'catatan' => 'nullable|string',
        ]);

        $peminjaman->update($validated);

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    public function return(Peminjaman $peminjaman)
    {
        $this->authorize('return', $peminjaman);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['status' => 'Peminjaman sudah dikembalikan!']);
        }

        return view('peminjamans.return', compact('peminjaman'));
    }

    public function storeReturn(Request $request, Peminjaman $peminjaman)
    {
        $this->authorize('return', $peminjaman);

        $validated = $request->validate([
            'catatan_pengembalian' => 'nullable|string',
            'status_item' => 'required|in:baik,rusak,hilang',
        ]);

        $peminjaman->update([
            'tanggal_kembali_aktual' => now()->toDateString(),
            'status' => 'dikembalikan',
            'catatan_pengembalian' => $validated['catatan_pengembalian'] ?? null,
        ]);

        $peminjaman->item->increment('available_quantity', $peminjaman->quantity);

        if ($validated['status_item'] !== 'baik') {
            $peminjaman->item->update(['status' => 'rusak']);
        }

        return redirect()->route('peminjamans.index')->with('success', 'Pengembalian berhasil dicatat!');
    }

    public function approve(Peminjaman $peminjaman)
    {
        $this->authorize('approve', $peminjaman);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses!']);
        }

        $peminjaman->update(['approved_by' => Auth::id()]);

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $this->authorize('delete', $peminjaman);

        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->item->increment('available_quantity', $peminjaman->quantity);
        }

        $peminjaman->delete();

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil dihapus!');
    }
}