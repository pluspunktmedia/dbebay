@php($bild = $listing->images->first())

<a href="{{ route('listings.show', $listing->id) }}" class="listing-card">
    <div class="listing-card-image">
        @if ($bild)
            <img src="{{ $bild->url }}" alt="Artikelbild">
        @endif
    </div>

    <div class="listing-card-body">
        <h2 class="listing-card-title">{{ $listing->name }}</h2>

        <div class="listing-card-footer">
            <span class="listing-card-location">
                <img src="{{ asset('img/location.svg') }}" alt="">
                {{ $listing->customer?->ort }}
            </span>
            <span class="listing-card-price">{{ number_format($listing->preis, 2) }}€</span>
        </div>
    </div>
</a>
