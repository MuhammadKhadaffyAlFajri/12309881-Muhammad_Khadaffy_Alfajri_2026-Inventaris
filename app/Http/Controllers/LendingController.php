<?php

namespace App\Http\Controllers;

use App\Models\Lending;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Exports\LendingsExport;
use Maatwebsite\Excel\Facades\Excel;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with('item')->latest()->get();
        return view('staff.lendings.index', compact('lendings'));
    }

    public function create()
    {
        $items = Item::all()->map(function($item) {
            // Calculate available quantity
            $lendingTotal = Lending::where('item_id', $item->id)->where('returned', false)->sum('total_lent');
            $item->available = $item->total - $item->repair - $item->ending - $lendingTotal;
            return $item;
        });

        return view('staff.lendings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:items,id',
            'items.*.total_lent' => 'required|numeric|min:1',
        ]);

        // Ambil waktu saat ini (jam, menit, detik)
        $currentTime = Carbon::now('Asia/Jakarta')->format('H:i:s');

        foreach ($request->items as $itemData) {
            $item = Item::find($itemData['id']);
            $lendingTotal = Lending::where('item_id', $item->id)->where('returned', false)->sum('total_lent');
            $available = $item->total - $item->repair - $item->ending - $lendingTotal;

            if ($itemData['total_lent'] > $available) {
                return back()->withInput()->with('error', 'Total lent for ' . $item->name . ' more than available!');
            }

            Lending::create([
                'item_id' => $itemData['id'],
                'name' => $request->name,
                'keterangan' => $itemData['keterangan'] ?? null,
                // GABUNGKAN tanggal dari input dengan jam saat ini
                'date' => now(), 
                'total_lent' => $itemData['total_lent'],
                'returned' => false,
                'user_name' => Auth::user()->name ?? Auth::user()->role . ' wikrama',
            ]);
        }

        return redirect()->route('staff.lendings.index')->with('success', 'Lending records created successfully');
    }

    public function update(Request $request, Lending $lending)
    {
        // Handle return
        $lending->update([
            'returned' => true,
            'return_date' => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect()->route('staff.lendings.index')->with('success', 'Item marked as returned');
    }



    public function destroy(Lending $lending)
    {
        $lending->delete();
        return redirect()->route('staff.lendings.index')->with('success', 'Lending record deleted');
    }

    public function export()
    {
        return Excel::download(new LendingsExport, 'lendings.xlsx');
    }
}
