{{-- Pilihan di halaman Daftar: calon anggota baru atau anggota yang sudah aktif --}}
<nav class="register-switch" aria-label="Jenis pendaftaran">
  <a href="{{ route('register.show') }}" @class(['active' => request()->routeIs('register.show')]) @if (request()->routeIs('register.show')) aria-current="page" @endif>
    Calon anggota baru
  </a>
  <a href="{{ route('register.active') }}" @class(['active' => request()->routeIs('register.active')]) @if (request()->routeIs('register.active')) aria-current="page" @endif>
    Sudah anggota aktif
  </a>
</nav>
