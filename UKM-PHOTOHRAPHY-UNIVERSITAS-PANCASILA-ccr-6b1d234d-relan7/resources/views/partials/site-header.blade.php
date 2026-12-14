{{-- Bar atas website: dipakai di semua halaman publik, termasuk login & daftar --}}
@php($siteName = isset($profile) ? $profile->name : \App\Models\OrganizationProfile::current()->name)
  <header class="site-header">
    <div class="site-header-inner">
      <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} — beranda">
        <img src="{{ asset('images/photoup-logo.svg') }}" alt="" width="34" height="34" />
        <span>PHOTO <b>UP</b></span>
      </a>
      <nav class="site-nav" aria-label="Menu utama">
        <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])>Profil</a>
        <a href="{{ route('gallery') }}" @class(['active' => request()->routeIs('gallery')])>Galeri</a>
        <a href="{{ route('home') }}#kegiatan">Kegiatan</a>
        <a href="{{ route('home') }}#kontak">Kontak</a>
      </nav>
      <div class="site-actions">
        <button type="button" class="icon-btn" id="searchToggle" aria-expanded="false" aria-controls="searchBar" aria-label="Cari karya">
          <x-glyph name="search" :size="18" />
        </button>
        <button type="button" class="icon-btn theme-toggle" id="themeToggle" aria-label="Ganti mode terang/gelap" title="Mode gelap">
          <x-glyph name="moon" :size="18" class="icon-moon" />
          <x-glyph name="sun" :size="18" class="icon-sun" />
        </button>
        <a href="{{ route('login') }}" @class(['site-login', 'active' => request()->routeIs('login')])>Masuk</a>
        <a href="{{ route('register.show') }}" class="btn btn-sm">Daftar</a>
      </div>
    </div>
    {{-- pencarian karya: dibuka dari ikon kaca pembesar, hasilnya di halaman Galeri --}}
    <form class="search-bar" id="searchBar" action="{{ route('gallery') }}" method="GET" role="search" hidden>
      <label for="searchInput" class="sr-only">Cari karya atau fotografer</label>
      <x-glyph name="search" :size="18" />
      <input type="search" id="searchInput" name="q" value="{{ $search ?? '' }}" placeholder="Cari judul karya atau nama fotografer" autocomplete="off" />
      <button type="submit" class="btn btn-sm">Cari</button>
    </form>
  </header>
