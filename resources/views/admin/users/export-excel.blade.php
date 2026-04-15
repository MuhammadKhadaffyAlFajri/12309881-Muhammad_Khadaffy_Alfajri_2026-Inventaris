<table>
    <thead>
        <tr>
            <th colspan="5" style="text-align: center; font-size: 18px; font-weight: bold;">Daftar Pengguna</th>
        </tr>
        <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Password</th>
    </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ ucfirst($user->role) }}</td>
            <td>
                @if($user->is_password_changed)
                    [Password Changed]
                @else
                    {{ $user->initial_password }}
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
