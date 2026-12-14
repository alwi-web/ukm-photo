{{-- Kerangka halaman yang terpisah dari website (login, daftar calon anggota). --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title') — UKM Fotografi Universitas Pancasila</title>
  @stack('meta')
  <link rel="icon" href="{{ asset('images/photoup-logo.svg') }}" type="image/svg+xml" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/site.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/dark.css') }}" />
  {{-- tema disimpan di localStorage 'theme' (sama dengan panel Filament) --}}
  <script>(function(){var t=localStorage.getItem('theme');if(t==='dark'||((!t||t==='system')&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')})()</script>
  <script>document.documentElement.classList.add('js')</script>
</head>
<body class="auth">
  <div class="hero-grid-bg" aria-hidden="true"></div>

  @include('partials.site-header')

  <main class="auth-main">
    <div @class(['auth-card', 'auth-card-wide' => View::hasSection('wide')])>
      @yield('content')
    </div>
  </main>

  <script src="{{ asset('js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
