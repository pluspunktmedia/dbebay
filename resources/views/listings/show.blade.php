@extends('layouts.app')
@section('title', $listing->name . ' – DBEBay')

@section('content')
@php($verkaeufer = $listing->customer)
@php($erstesBild = $listing->images->first())

<div class="listing-detail">
    {{-- Bildergalerie: Vorschaubilder links, großes Bild rechts --}}
    <div class="gallery">
        <div class="gallery-thumbs">
            @foreach ($listing->images as $bild)
                <div class="gallery-thumb">
                    <img src="{{ $bild->url }}" alt="{{ $listing->name }} – Bild {{ $loop->iteration }}">
                </div>
            @endforeach
        </div>

        <div class="gallery-main">
            @if ($erstesBild)
                <img src="{{ $erstesBild->url }}" alt="{{ $listing->name }}">
            @else
                <span class="gallery-empty">Kein Bild vorhanden</span>
            @endif
        </div>
    </div>

    {{-- Verkäufer und Preis --}}
    <aside class="listing-sidebar">
        <div class="seller-box">
            <h3><img src="{{ asset('img/profile.svg') }}" alt=""> Angeboten von:</h3>
            <p>{{ $verkaeufer?->name }}</p>

            <h3><img src="{{ asset('img/location.svg') }}" alt=""> Adresse:</h3>
            <p>
                {{ $verkaeufer?->strasse }} {{ $verkaeufer?->hausnummer }},<br>
                {{ $verkaeufer?->plz }} {{ $verkaeufer?->ort }}
            </p>
            <p class="seller-email">{{ $verkaeufer?->email }}</p>

            <h3><span class="euro-icon">€</span> Preis:</h3>
            <p class="seller-price">{{ number_format($listing->preis, 2) }}€</p>
        </div>

        <button type="button" class="favorite-button">
            <img src="{{ asset('img/heart-red.svg') }}" alt=""> zu Favoriten hinzufügen
        </button>
    </aside>
</div>

<div class="listing-info">
    <h1>{{ $listing->name }}</h1>

    <ul class="listing-meta">
        <li><img src="{{ asset('img/calendar.svg') }}" alt=""> {{ $listing->created_at->format('d.m.Y') }}</li>    </ul>

    <p class="listing-description">{!! nl2br(e($listing->beschreibung)) !!}</p>
</div>
@endsection
