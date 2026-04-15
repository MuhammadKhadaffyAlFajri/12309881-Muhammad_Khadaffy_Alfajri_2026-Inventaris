<table>
    <thead>
        <tr>
            <th colspan="6" style="text-align: center; font-size: 18px; font-weight: bold;">Daftar Barang</th>
        </tr>
        <tr>
        <th>#</th>
        <th>Category</th>
        <th>Name</th>
        <th>Total</th>
        <th>Repair</th>
        <th>Lending</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->category->name ?? '-' }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->total }}</td>
            <td>{{ $item->repair }}</td>
            <td>{{ $item->lendings->count() }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
