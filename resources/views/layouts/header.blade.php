<header class="site-header">
    <div class="header-inner">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('img/logo.svg') }}" alt="DBEbay">
        </a>

        <form action="{{ route('listings.index') }}" method="GET" class="search">
            <label class="search-field">
                <img src="{{ asset('img/lupe.svg') }}" alt="">
                <input type="text" name="q" placeholder="Was suchst du?" value="{{ request('q') }}">
            </label>
            <span class="search-divider"></span>
            <label class="search-field">
                <img src="{{ asset('img/location.svg') }}" alt="">
                <input type="text" name="ort" placeholder="PLZ oder Ort" value="{{ request('ort') }}">
            </label>
            <button type="submit" class="search-button">Suchen</button>
        </form>

        <nav class="header-icons">
            <a href="{{ route('users.login') }}" title="Mein Konto">
                <img src="{{ asset('img/profile.svg') }}" alt="Mein Konto">
            </a>
            <a href="{{ route('listings.create') }}" title="Neues Listing">
                <img src="{{ asset('img/create_listing.svg') }}" alt="Neues Listing">
            </a>
            <a href="#" title="Favoriten">
                <img src="{{ asset('img/heart.svg') }}" alt="Favoriten">
            </a>
        </nav>
    </div>
</header>
