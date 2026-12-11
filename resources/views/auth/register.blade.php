@extends('layouts.app')
@section('title', 'Registrieren – DBEBay')

@section('content')
<section class="auth-page">
    <div class="auth-box register-box">
        <h1>Erstelle ein Konto</h1>
        <p class="auth-subtitle">Jetzt kostenlos Registrieren und direkt loslegen!</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="register-grid">
                {{-- linke Spalte: Zugangsdaten --}}
                <div class="register-column">
                    <div class="auth-field">
                        <img src="{{ asset('img/user.svg') }}" alt="">
                        <input type="text" name="name" placeholder="Benutzername" aria-label="Benutzername"
                               value="{{ old('name') }}" required autofocus autocomplete="name">
                    </div>

                    <div class="auth-field">
                        <img src="{{ asset('img/Mail.svg') }}" alt="">
                        <input type="email" name="email" placeholder="E-Mail" aria-label="E-Mail"
                               value="{{ old('email') }}" required autocomplete="username">
                    </div>

                    <div class="auth-field">
                        <img src="{{ asset('img/Unlock.svg') }}" alt="">
                        <input type="password" name="password" placeholder="Passwort" aria-label="Passwort"
                               required autocomplete="new-password">
                    </div>

                    <div class="auth-field">
                        <img src="{{ asset('img/Unlock.svg') }}" alt="">
                        <input type="password" name="password_confirmation" placeholder="Passwort bestätigen"
                               aria-label="Passwort bestätigen" required autocomplete="new-password">
                    </div>
                </div>

                {{-- rechte Spalte: Adresse und Telefon --}}
                <div class="register-column">
                    <div class="auth-field">
                        <img src="{{ asset('img/Home.svg') }}" alt="">
                        <div class="input-pair input-pair-joined">
                            <input type="text" name="strasse" placeholder="Strasse" aria-label="Straße"
                                   value="{{ old('strasse') }}" required autocomplete="address-line1">
                            <input type="text" name="hausnummer" placeholder="Hausnummer" aria-label="Hausnummer"
                                   value="{{ old('hausnummer') }}" required>
                        </div>
                    </div>

                    <div class="auth-field">
                        <img src="{{ asset('img/Home.svg') }}" alt="">
                        <div class="input-pair">
                            <input type="text" name="plz" placeholder="PLZ" aria-label="PLZ"
                                   value="{{ old('plz') }}" required autocomplete="postal-code">
                            <input type="text" name="ort" placeholder="Ort" aria-label="Ort"
                                   value="{{ old('ort') }}" required autocomplete="address-level2">
                        </div>
                    </div>

                    <div class="auth-field">
                        <img src="{{ asset('img/Phone.svg') }}" alt="">
                        <input type="tel" name="telefonnummer" placeholder="Telefonnummer" aria-label="Telefonnummer"
                               value="{{ old('telefonnummer') }}" required autocomplete="tel">
                    </div>
                </div>
            </div>

            <button type="submit" class="auth-button">Jetzt registrieren!</button>
        </form>
    </div>
</section>
@endsection
