<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    /* --------------------------------------------------------------------
     | INDEX (list + filter + sort)
     |-------------------------------------------------------------------- */
    public function index(Request $request)
    {
        $query = User::query();

        // search
        if ($request->filled('search')) {
            $query->where('username', 'like', "%{$request->search}%");
        }

        // filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // sort
        $sortBy    = $request->get('sort_by', 'username');  // default
        $sortOrder = $request->get('sort_order', 'asc');

        if (in_array($sortBy, ['username', 'role']) && in_array($sortOrder, ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $users = $query->paginate(5)->withQueryString(); // paginasi

        return view('users.index', compact('users'));
    }

    /* --------------------------------------------------------------------
     | CREATE + STORE
     |-------------------------------------------------------------------- */
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,guru,murid',
        ]);

        User::create($request->only(['username', 'password', 'role']));

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /* --------------------------------------------------------------------
     | EDIT + UPDATE
     |-------------------------------------------------------------------- */
    public function edit(string $username)
    {
        $user = User::findOrFail($username);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'username' => [
                'required',
                Rule::unique('users')->ignore($user->username, 'username'),
            ],
            'role' => 'required|in:admin,guru,murid',
            'password' => 'nullable|string|min:6',
        ]);

        $user->username = $request->username;
        $user->role     = $request->role;
        if ($request->filled('password')) {
            $user->password = $request->password; // otomatis hash via mutator
        }
        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /* --------------------------------------------------------------------
     | DESTROY
     |-------------------------------------------------------------------- */
    public function destroy(string $username)
    {
        $user = User::findOrFail($username);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    /* --------------------------------------------------------------------
     | EXPORT PDF
     |-------------------------------------------------------------------- */
    public function exportPdf(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where('username', 'like', "%{$request->search}%");
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('username')->get();

        $pdf = Pdf::loadView('users.export', compact('users'));
        return $pdf->download('data_user.pdf');
    }
}
