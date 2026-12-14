@extends('layouts.standalone')

@section('title', 'Daftar Akun Anggota Aktif')
@section('wide', true)

@section('content')
  <form class="auth-form" id="activeForm" method="POST" action="{{ route('register.active.store') }}">
    @csrf
    @include('partials.register-switch')
    <h2>Daftar Akun Anggota Aktif</h2>
    <p class="auth-sub">
      Untuk anggota yang sudah resmi di PhotoUP. Masukkan kode anggota aktif dari Admin UKM;
      jika kodenya benar, akunmu langsung aktif dan bisa dipakai tanpa menunggu verifikasi.
    </p>

    @unless ($open)
      <p class="notice notice-error" role="status">Pendaftaran anggota aktif sedang ditutup. Hubungi Admin UKM untuk meminta kode.</p>
    @endunless

    @if ($errors->any())
      <p class="notice notice-error" role="alert">Periksa kembali isian yang ditandai merah.</p>
    @endif

    <div class="field @error('member_code') invalid @enderror">
      <label for="member_code">Kode Anggota Aktif</label>
      <input type="text" id="member_code" name="member_code" value="{{ old('member_code') }}" autocomplete="off" autocapitalize="characters" spellcheck="false" required autofocus />
      @error('member_code')<small class="error">{{ $message }}</small>@enderror
    </div>

    <div class="field @error('name') invalid @enderror">
      <label for="name">Nama Lengkap</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required />
      @error('name')<small class="error">{{ $message }}</small>@enderror
    </div>
    <div class="field-row">
      <div class="field @error('npm') invalid @enderror">
        <label for="npm">NPM</label>
        <input type="text" id="npm" name="npm" value="{{ old('npm') }}" inputmode="numeric" pattern="\d{6,20}" required />
        @error('npm')<small class="error">{{ $message }}</small>@enderror
      </div>
      <div class="field @error('faculty') invalid @enderror">
        <label for="faculty">Fakultas</label>
        <select id="faculty" name="faculty" required>
          <option value="">Pilih fakultas</option>
          @foreach (config('ukm.faculties') as $faculty)
            <option @selected(old('faculty') === $faculty)>{{ $faculty }}</option>
          @endforeach
        </select>
        @error('faculty')<small class="error">{{ $message }}</small>@enderror
      </div>
    </div>
    <div class="field-row">
      <div class="field @error('phone') invalid @enderror">
        <label for="phone">Nomor WhatsApp</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required />
        @error('phone')<small class="error">{{ $message }}</small>@enderror
      </div>
      <div class="field @error('email') invalid @enderror">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required />
        @error('email')<small class="error">{{ $message }}</small>@enderror
      </div>
    </div>
    <div class="field-row">
      <div class="field @error('password') invalid @enderror">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required />
        @error('password')<small class="error">{{ $message }}</small>@else<small class="hint">Minimal 8 karakter.</small>@enderror
      </div>
      <div class="field">
        <label for="password_confirmation">Ulangi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required />
      </div>
    </div>

    <button type="submit" class="btn btn-block">Buat Akun <x-glyph name="arrow-right" :size="18" /></button>

    <p class="auth-note">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
  </form>
@endsection

@push('scripts')
<script>
  document.getElementById("activeForm")?.addEventListener("submit", (e) => {
    const btn = e.target.querySelector("button[type=submit]");
    btn.disabled = true;
    btn.textContent = "Membuat akun...";
  });
</script>
@endpush
