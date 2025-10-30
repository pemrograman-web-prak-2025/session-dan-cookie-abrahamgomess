<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ItemController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin')->except(['index', 'show']);
    }

    public function index()
    {
        $items = Item::with('creator')
            ->where('status', 'tersedia')
            ->paginate(10);

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:items',
            'category' => 'required|in:elektronik,furniture,alat_tulis,lainnya',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
        ]);

        Item::create([
            ...$validated,
            'available_quantity' => $validated['quantity'],
            'created_by' => \Illuminate\Support\Facades\Auth::id(),
        ]);

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan!');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:items,code,' . $item->id,
            'category' => 'required|in:elektronik,furniture,alat_tulis,lainnya',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:tersedia,rusak,hilang',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui!');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus!');
    }
}