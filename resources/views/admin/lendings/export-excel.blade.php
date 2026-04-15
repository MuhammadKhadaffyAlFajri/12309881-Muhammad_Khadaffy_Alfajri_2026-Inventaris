<table>
    <thead>
        <tr>
            <th colspan="7" style="text-align: center; font-size: 18px; font-weight: bold;">Daftar Peminjaman</th>
        </tr>
        <tr>
        <th>Item</th>
        <th>Total</th>
        <th>Name</th>
        <th>Ket.</th>
        <th>Date</th>
        <th>Return Date</th>
        <th>Edited By</th>
    </tr>
    </thead>
    <tbody>
    @foreach($lendings as $lending)
        <tr>
            <td>{{ $lending->item->name }}</td>
            <td>{{ $lending->total_lent }}</td>
            <td>{{ $lending->name }}</td>
            <td>{{ $lending->keterangan ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($lending->date)->format('M d, Y') }}</td>
            <td>
                @if($lending->returned)
                    {{ \Carbon\Carbon::parse($lending->return_date)->format('M d, Y') }}
                @else
                    -
                @endif
            </td>
            <td>{{ strtolower($lending->user_name) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
