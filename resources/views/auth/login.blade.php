@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card">
        <h1 class="auth-title">Masuk ke TugasKu</h1>
        <p class="auth-subtitle">Silakan masuk untuk mengelola daftar tugas Anda.</p>

        @if(session('success'))
            <div class="alert alert-success" role="status">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error" role="alert">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ url('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email <span class="required-mark" aria-hidden="true">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    spellcheck="false"
                    enterkeyhint="next"
                    required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
                @error('email')
                    <p id="email-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password <span class="required-mark" aria-hidden="true">*</span></label>
                <div class="password-field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-password="password"
                        aria-pressed="false"
                        aria-label="Tampilkan password"
                    >Tampil</button>
                </div>
                @error('password')
                    <p id="password-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-check" for="remember">
                    <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <p class="auth-footer">
            Belum punya akun? <a href="{{ url('register') }}">Daftar di sini</a>
        </p>
    </div>
@endsection
