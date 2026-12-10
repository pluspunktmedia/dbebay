<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('img/logo.svg') }}" alt="DBEbay">
            </a>
        </div>

        <div class="footer-col">
            <h3>Unternehmen</h3>
            <ul>
                <li><a href="#">Über uns</a></li>
                <li><a href="#">Karriere</a></li>
                <li><a href="#">Newsletter</a></li>
                <li><a href="#">Hilfebereich</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Rechtliches</h3>
            <ul>
                <li><a href="#">Impressum</a></li>
                <li><a href="#">Datenschutz</a></li>
                <li><a href="#">AGB</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Social Media</h3>
            <div class="social-media">
                <a href="#" title="Instagram"><img src="{{ asset('img/instagram.svg') }}" alt="Instagram"></a>
                <a href="#" title="Facebook"><img src="{{ asset('img/facebook.svg') }}" alt="Facebook"></a>
                <a href="#" title="YouTube"><img src="{{ asset('img/youtube.svg') }}" alt="YouTube"></a>
                <a href="#" title="TikTok"><img src="{{ asset('img/tiktok.svg') }}" alt="TikTok"></a>
            </div>
            <p class="copyright">&copy; {{ date('Y') }} DBEbay. Alle Rechte vorbehalten.</p>
        </div>
    </div>
</footer>
