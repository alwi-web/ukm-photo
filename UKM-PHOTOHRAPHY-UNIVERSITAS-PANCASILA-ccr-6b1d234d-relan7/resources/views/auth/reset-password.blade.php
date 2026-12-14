@extends('layouts.standalone')

@section('title', 'Buat Password Baru')

@push('meta')
  <meta name="robots" content="noindex" />
@endpush

@section('content')
  <form class="auth-form" method="POST" action="{{ route('password.update') }}" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}" />
    <h2>Buat Password Baru</h2>
    <p class="auth-sub">Masukkan password baru untuk akunmu.</p>

    @if ($errors->any())
      <p class="notice notice-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <div class="field @error('email') invalid @enderror">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required />
    </div>
    <div class="field @error('password') invalid @enderror">
      <label for="password">Password Baru</label>
      <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required autofocus />
      <small class="hint">Minimal 8 karakter.</small>
    </div>
    <div class="field">
      <label for="password_confirmation">Ulangi Password Baru</label>
      <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required />
    </div>

    <button type="submit" class="btn btn-block">Simpan Password <x-glyph name="arrow-right" :size="18" /></button>
  </form>
@endsection
