<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users', ['users' => User::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'firstName' => 'required|max:100',
            'lastName' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => 'required|min:8',
        ]);
        $user = new User(['name' => $data['firstName'].'|'.$data['lastName'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->forceFill(['role' => $data['role']])->save();

        return back()->with('ok', 'Utilisateur créé.');
    }

    public function role(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(array_keys(User::ROLES))]]);
        abort_if($user->id === $request->user()->id, 422, 'Vous ne pouvez pas changer votre propre rôle.');
        $user->forceFill($data)->save();

        return back()->with('ok', 'Rôle modifié.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 422, 'Vous ne pouvez pas supprimer votre propre compte.');
        $user->delete();

        return back()->with('ok', 'Utilisateur supprimé.');
    }
}
