<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Audit_Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('utilisateurs.index', compact('users'));
    }

    public function create()
    {
        return view('utilisateurs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,superviseur,agent',
            'service'  => 'required|string|max:50',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['name'] = $data['prenom'] . ' ' . $data['nom'];
        $user = User::create($data);

        Audit_Log::create([
            'user_id'    => Auth::id(),
            'action'     => 'create_user',
            'model_type' => 'User',
            'model_id'   => $user->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $utilisateur)
    {
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    public function update(Request $request, User $utilisateur)
    {
        $data = $request->validate([
            'nom'     => 'required|string|max:100',
            'prenom'  => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email,' . $utilisateur->id,
            'role'    => 'required|in:admin,superviseur,agent',
            'service' => 'required|string|max:50',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $data['actif'] = $request->has('actif') ? 1 : 0;
        $data['name'] = $data['prenom'] . ' ' . $data['nom'];
        $utilisateur->update($data);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy(User $utilisateur)
    {
        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé.');
    }
}