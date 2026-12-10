<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Alle Nutzer anzeigen
    public function index()
    {
        return view('users.index');
    }

    // Registrierungsformular anzeigen
    public function create()
    {
        return view('users.register');
    }

    // Registrierung speichern
    public function store(Request $request)
    {
        // Logik folgt später
        return redirect()->route('users.index');
    }

    // Anmeldeformular anzeigen
    public function login()
    {
        return view('users.login');
    }

    // Anmeldung prüfen
    public function authenticate(Request $request)
    {
        // Logik folgt später
        return redirect()->route('users.index');
    }

    // Einzelnen Nutzer anzeigen
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Bearbeitungsformular anzeigen
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Änderungen speichern
    public function update(Request $request, User $user)
    {
        // Logik folgt später
        return redirect()->route('users.show', $user);
    }

    // Nutzer löschen
    public function destroy(User $user)
    {
        // Logik folgt später
        return redirect()->route('users.index');
    }
}