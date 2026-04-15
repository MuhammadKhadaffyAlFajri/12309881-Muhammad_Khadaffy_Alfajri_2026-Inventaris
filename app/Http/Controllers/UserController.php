<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role', 'admin'); // Default to admin list
        $users = User::where('role', $role)->get();
        return view('admin.users.index', compact('users', 'role'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,staff',
        ]);

        // Logic: 4 characters of email + column number (using next expected ID or count)
        $emailPrefix = substr($request->email, 0, 4);
        
        // Get the next ID to be used as "column number"
        $nextId = (User::max('id') ?? 0) + 1;
        $generatedPassword = $emailPrefix . $nextId;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($generatedPassword),
            'initial_password' => $generatedPassword,
            'is_password_changed' => false,
        ]);

        return redirect()->route('admin.users.index', ['role' => $user->role])
            ->with('success', 'User created successfully.')
            ->with('generated_password', $generatedPassword);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'new_password' => 'nullable|string|min:4',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
            $data['is_password_changed'] = true;
        }

        $user->update($data);

        return redirect()->route('admin.users.index', ['role' => $user->role])
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $role = $user->role;
        $user->delete();
        return redirect()->route('admin.users.index', ['role' => $role])
            ->with('success', 'User deleted successfully.');
    }

    public function resetPassword(User $user)
    {
        $emailPrefix = substr($user->email, 0, 4);
        $generatedPassword = $emailPrefix . $user->id;

        $user->update([
            'password' => Hash::make($generatedPassword),
            'initial_password' => $generatedPassword,
            'is_password_changed' => false,
        ]);

        return redirect()->route('admin.users.index', ['role' => $user->role])
            ->with('success', 'Password reset successfully.')
            ->with('generated_password', $generatedPassword);
    }

    public function export(Request $request)
    {
        $role = $request->query('role', 'admin');
        return Excel::download(new UsersExport($role), "users_{$role}.xlsx");
    }

    public function profileEdit()
    {
        $user = auth()->user();
        return view('staff.profile.edit', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'new_password' => 'nullable|string|min:4',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
            $data['is_password_changed'] = true;
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
