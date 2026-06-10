<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PT Ada Sekata Indonesia - Perusahaan Konstruksi & Rekayasa Terdepan di Indonesia">
    <title>@yield('title', 'PT Ada Sekata Indonesia')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

    {{-- Feather Icons (CDN) --}}
    <script src="https://unpkg.com/feather-icons"></script>

    {{-- Company Logo --}}
    <link rel="icon" href="{{ asset('ASEI.png') }}" type="image/png">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('head')
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="navbar" id="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="nav-logo">
                <span class="logo-mark">ASEI</span>
                <span class="logo-text">Ada Sekata Indonesia</span>
            </a>

            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a></li>
                <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
                <li><a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">Proyek</a></li>
                <li>
                    <a href="{{ route('contact') }}" class="nav-cta {{ request()->routeIs('contact') ? 'active' : '' }}">
                        Hubungi Kami
                    </a>
                </li>
            </ul>

            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    {{-- ===== MAIN CONTENT ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="footer-logo">
                    <span class="logo-mark">ASEI</span>
                    <span class="logo-text">Ada Sekata Indonesia</span>
                </div>
                <p class="footer-tagline">Solusi Konstruksi & Rekayasa Terintegrasi untuk Indonesia yang Lebih Maju.</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i data-feat~her="facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i data-feather="instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i data-feather="linkedin"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('projects') }}">Proyek</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="{{ route('services') }}">Data Centre</a></li>
                    <li><a href="{{ route('services') }}">Ruang Perkantoran</a></li>
                    <li><a href="{{ route('services') }}">MEP</a></li>
                    <li><a href="{{ route('services') }}">Fabrikasi</a></li>
                    <li><a href="{{ route('services') }}">Konsultasi Proyek</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Kontak</h4>
                <ul>
                    <li>
                        <i data-feather="map-pin"></i>
                        <span>Jakarta, Indonesia</span>
                    </li>
                    <li>
                        <i data-feather="phone"></i>
                        <span>+62 8X XXXX XXXX</span>
                    </li>
                    <li>
                        <i data-feather="mail"></i>
                        <span>info@adasekataindonesia.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} PT Ada Sekata Indonesia. Hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    {{-- Custom JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    <script>feather.replace();</script>

    @yield('scripts')
</body>
</html>