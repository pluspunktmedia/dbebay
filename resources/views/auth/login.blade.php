@extends('layouts.app')
@section('title', 'Anmelden – DBEBay')

@section('content')
<section class="auth-page">
    <div class="auth-box login-box">
        <h1>Anmelden</h1>
        <p class="auth-subtitle">Finde dein nächstes Lieblingsprodukt oder verkaufe einfach &amp; schnell!</p>

        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <div class="auth-field">
                <img src="{{ asset('img/user.svg') }}" alt="">
                <input type="email" name="email" placeholder="E-Mail" aria-label="E-Mail"
                       value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="auth-field">
                <img src="{{ asset('img/Unlock.svg') }}" alt="">
                <input type="password" name="password" placeholder="Passwort" aria-label="Passwort"
                       required autocomplete="current-password">
            </div>

            <button type="submit" class="auth-button">Anmelden</button>
        </form>

        <p class="auth-switch">
            Noch kein Konto? <a href="{{ route('register') }}">Jetzt Registrieren</a>
        </p>
    </div>
</section>
@endsection
