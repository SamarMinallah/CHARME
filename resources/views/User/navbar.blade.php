<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<title>CHARME — A House of Modern Skin Rituals</title>
<meta name="description" content="CHARME is an editorial beauty studio crafting bespoke skin rituals, lash artistry and quiet luxury for the modern woman." />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('assets/user/css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/user/css/booking-success.css') }}" />
<!-- Vite -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<!-- NAV -->
<header class="nav" id="nav">
  <a href="#top" class="nav__mark">CHARME<span>·</span></a>
  <nav class="nav__links" aria-label="Primary">
    <a href="#space">The Space</a>
    <a href="#story">Story</a>
    <a href="#work">Treatments</a>
    <a href="#team">Atelier</a>
   
  </nav>
  <button class="nav__burger" id="burger" aria-label="Open menu" aria-expanded="false">
    <span></span><span></span>
  </button>
                 <a href="{{ route('booking') }}" class="nav__cta">Book</a>

</header>

<!-- MOBILE OVERLAY -->
<div class="overlay" id="overlay" aria-hidden="true">
  <div class="overlay__inner">
    <p class="overlay__eyebrow">Menu — Est. 2019</p>
    <a href="#space">01 — The Space</a>
    <a href="#story">02 — Our Story</a>
    <a href="#work">03 — Treatments</a>
    <a href="#trust">04 — Products</a>
    <a href="#team">05 — Atelier</a>
    <a href="#faq">06 — Questions</a>
    <a href="#book">07 — Reserve</a>
    <p class="overlay__foot">Mon–Sat · 10:00 – 20:00<br/>22 Rue de Saintonge, Paris</p>
  </div>
</div>
@yield('user')
<!-- FOOTER -->
<footer class="foot">
  <div class="foot__top">
    <h2>CHARME</h2>
    <p>22 Rue de Saintonge<br/>75003 Paris</p>
    <p>bonjour@charme.studio<br/>+33 1 84 25 11 09</p>
    <p>Mon–Sat<br/>10:00 — 20:00</p>
  </div>
  <div class="foot__bot">
    <span>© CHARME Maison de Beauté</span>
    <span>Crafted slowly in Paris</span>
  </div>
</footer>

</main>

<script src="{{ asset('Js/booking.js') }}"></script>
<script src="{{ asset('Js/script.js') }}"></script>

</body>
</html>