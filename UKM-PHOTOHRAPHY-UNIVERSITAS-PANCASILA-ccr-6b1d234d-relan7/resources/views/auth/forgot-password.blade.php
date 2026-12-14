@extends('layouts.standalone')

@section('title', 'Lupa Password')

@push('meta')
  <meta name="robots" content="noindex" />
@endpush

@section('content')
  <form class="auth-form" method="POST" action="{{ route('password.email') }}" novalidate>
    @csrf
    <h2>Lupa Password</h2>
    <p class="auth-sub">Masukkan email akunmu. Kami kirim link untuk membuat password baru.</p>

    @if (session('status'))
      <p class="notice notice-success" role="status">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
      <p class="notice notice-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <div class="field @error('email') invalid @enderror">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus />
    </div>

    <button type="submit" class="btn btn-block">Kirim Link Reset <x-glyph name="arrow-right" :size="18" /></button>

    <p class="auth-note">Ingat password? <a href="{{ route('login') }}">Kembali ke Login</a></p>
    <p class="auth-note">Tidak bisa akses email? Hubungi Admin UKM.</p>
  </form>
@endsection
