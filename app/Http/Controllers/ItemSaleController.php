<?php

namespace App\Http\Controllers;

use App\Models\ItemSale;
use Illuminate\Http\Request;

class ItemSaleController extends Controller
{
    /**
     * Display a listing of items.
     */
    public function index()
    {
        $items = ItemSale::orderBy('id', 'desc')->paginate(10);
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => ['required', 'regex:/^[A-Za-z0-9 ]+$/', 'max:6'],
            'item_name' => ['required', 'regex:/^[A-Za-z0-9 ]+$/', 'max:50'],
            'quantity' => ['nullable', 'numeric'],
            'expired_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:60'],
        ], [
            'item_code.required' => 'Item code is required.',
            'item_name.required' => 'Item name is required.',
            'item_code.regex' => 'Item code cannot contain special characters.',
            'item_name.regex' => 'Item name cannot contain special characters.',
        ]);

        ItemSale::create($validated);

        return redirect()->route('items.index')
            ->with('success', 'New item added successfully.');
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(ItemSale $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(Request $request, ItemSale $item)
    {
        $validated = $request->validate([
            'item_code' => ['required', 'regex:/^[A-Za-z0-9 ]+$/', 'max:6'],
            'item_name' => ['required', 'regex:/^[A-Za-z0-9 ]+$/', 'max:50'],
            'quantity' => ['nullable', 'numeric'],
            'expired_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:60'],
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(ItemSale $item)
    {
        $item->delete();
        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}
