<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function makeAdmin(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user->role = 'admin';
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Korisnik je postavljen kao admin.');
    }

    public function makeUser(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')
                ->with('success', 'Ne možete promijeniti svoju rolu.');
        }

        $user->role = 'user';
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Korisnik je postavljen kao user.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')
                ->with('success', 'Ne možete obrisati sami sebe.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Korisnik je obrisan.');
    }
}