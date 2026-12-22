<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Entitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($x) => $x->where('name', 'like', "%$q%")
                                       ->orWhere('email', 'like', "%$q%"));
        }
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $data = $query->orderBy('name')->paginate(25)->withQueryString();
        $levelList = User::LEVELS;
        return view('users.index', compact('data', 'levelList'));
    }

    public function create()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $levelList   = User::LEVELS;
        return view('users.create', compact('entitasList', 'levelList'));
    }

    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => $validated['password'],   // 🔽 tanpa Hash::make()
                'level'    => $validated['level'],
                'aktif'    => $request->boolean('aktif', true),
            ]);
            $user->entitas()->sync($validated['kd_entitas'] ?? []);
        });

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        $levelList   = User::LEVELS;
        $userEntitas = $user->entitas()->pluck('entitas.kd_entitas')->all();
        return view('users.edit', compact('user', 'entitasList', 'levelList', 'userEntitas'));
    }

    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $user) {
            $payload = [
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'level' => $validated['level'],
                'aktif' => $request->boolean('aktif', true),
            ];
            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];   // 🔽 tanpa Hash::make()
            }
            $user->update($payload);
            $user->entitas()->sync($validated['kd_entitas'] ?? []);
        });

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Tidak bisa hapus diri sendiri.');
        }
        // Cegah hapus super admin terakhir
        if (in_array($user->level, ['super admin'], true)
            && User::where('level', 'super admin')->where('aktif', true)->count() <= 1) {
            return back()->with('error', 'Tidak bisa hapus super admin terakhir.');
        }
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}