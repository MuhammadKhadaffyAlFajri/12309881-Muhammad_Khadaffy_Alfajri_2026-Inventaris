<?php

namespace App\Exports;

use App\Models\Lending;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LendingsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        return view('admin.lendings.export-excel', [
            'lendings' => Lending::with('item')->get()
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
