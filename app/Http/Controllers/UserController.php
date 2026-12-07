<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Provides the admin CRUD boundary for donor accounts. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::where('role', 'donatur')->latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create([...$request->validated(), 'role' => 'donatur']);

        return redirect()->route('users.index')->with('status', 'Donatur berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        abort_unless($user->role === 'donatur', 404);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'donatur', 404);
        $user->update($request->validated());

        return redirect()->route('users.index')->with('status', 'Donatur berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role === 'donatur', 404);
        $user->delete();

        return redirect()->route('users.index')->with('status', 'Donatur berhasil dihapus.');
    }
}
