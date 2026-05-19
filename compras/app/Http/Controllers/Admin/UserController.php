<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Auth\ComprasRole;
use App\Support\Permissions\UserPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('manage', User::class);

        $users = User::with('roles')->orderBy('name')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('manage', User::class);

        $roles = ComprasRole::labels();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage', User::class);

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users'],
            'cod_comprador' => ['nullable', 'string', 'max:20'],
            'role'          => ['required', 'string', Rule::in(ComprasRole::all())],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'cod_comprador'     => $validated['cod_comprador'] ?? null,
            'password'          => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Utilizador {$user->name} criado com sucesso.");
    }

    public function edit(User $user): View
    {
        $this->authorize('manage', User::class);

        $roles = ComprasRole::labels();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manage', User::class);

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'cod_comprador' => ['nullable', 'string', 'max:20'],
            'role'          => ['required', 'string', Rule::in(ComprasRole::all())],
            'password'      => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'cod_comprador' => $validated['cod_comprador'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Utilizador {$user->name} actualizado com sucesso.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('manage', User::class);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Não pode eliminar a sua própria conta.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilizador eliminado.');
    }
}
