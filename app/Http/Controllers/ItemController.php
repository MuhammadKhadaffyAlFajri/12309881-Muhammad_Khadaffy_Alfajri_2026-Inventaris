<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'lendings'])->withCount('lendings')->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|numeric'
        ], [
            'name.required' => 'The name field is required.',
            'category_id.required' => 'The category field is required.',
            'total.required' => 'The total field is required.',
        ]);

        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'repair' => 0,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item created successfully');
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|numeric',
            'new_broke_item' => 'nullable|numeric|min:0'
        ]);

        $new_repair = $item->repair;
        if ($request->filled('new_broke_item') && $request->new_broke_item > 0) {
            $new_repair = $item->repair + $request->new_broke_item;
        }

        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'repair' => $new_repair,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Item deleted successfully');
    }

    public function showLendings(Item $item)
    {
        $item->load('lendings');
        return view('admin.items.lendings', compact('item'));
    }

    public function item()
    {
        $items = Item::with('category')->withCount('lendings')->get();
        return view('staff.items.index', compact('items'));
    }

    public function export()
    {
        return Excel::download(new ItemsExport, 'items.xlsx');
    }
}
