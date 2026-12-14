<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@hasSection('title')@yield('title') — @endif{{ $profile->name }} · UKM Fotografi Universitas Pancasila</title>
  <meta name="description" content="UKM Fotografi Universitas Pancasila — wadah mahasiswa untuk belajar, berkarya, dan berbagi cerita lewat lensa." />
  <link rel="icon" href="{{ asset('images/photoup-logo.svg') }}" type="image/svg+xml" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/site.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/dark.css') }}" />
  {{-- tema disimpan di localStorage 'theme' (sama dengan panel Filament) --}}
  <script>(function(){var t=localStorage.getItem('theme');if(t==='dark'||((!t||t==='system')&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')})()</script>
  <script>document.documentElement.classList.add('js')</script>
</head>
<body>

  @include('partials.site-header')

  <main>
    @yield('content')
  </main>

  <footer class="site-footer">
    <p class="copy">&copy; {{ now()->year }} {{ $profile->name }} · UKM Fotografi Universitas Pancasila</p>
  </footer>

  <div class="lightbox" id="lightbox" aria-hidden="true">
    <button type="button" class="lb-btn lb-close" id="lbClose" aria-label="Tutup">&times;</button>
    <button type="button" class="lb-btn lb-prev" id="lbPrev" aria-label="Sebelumnya">&#8249;</button>
    <figure>
      <img id="lbImg" src="" alt="" />
      <figcaption>
        <strong id="lbTitle"></strong>
        <span id="lbAuthor"></span>
        <p id="lbCaption"></p>
        <span class="lb-exposure" id="lbExposure"></span>
        <p id="lbExposureNotes"></p>
        <span class="lb-links">
          <a id="lbInstagram" target="_blank" rel="noopener" hidden>Instagram</a>
          <a id="lbTiktok" target="_blank" rel="noopener" hidden>TikTok</a>
        </span>
      </figcaption>
    </figure>
    <button type="button" class="lb-btn lb-next" id="lbNext" aria-label="Berikutnya">&#8250;</button>
  </div>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
