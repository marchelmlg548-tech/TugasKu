@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="auth-card">
        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Mulai catat dan pantau tugas kuliah Anda secara terstruktur.</p>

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

        <form action="{{ url('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap <span class="required-mark" aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    maxlength="100"
                    autocomplete="name"
                    enterkeyhint="next"
                    required
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                >
                @error('name')
                    <p id="name-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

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
                        minlength="6"
                        autocomplete="new-password"
                        enterkeyhint="next"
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
                <p class="form-hint">Minimal 6 karakter.</p>
                @error('password')
                    <p id="password-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="required-mark" aria-hidden="true">*</span></label>
                <div class="password-field">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        minlength="6"
                        autocomplete="new-password"
                        enterkeyhint="done"
                        required
                        @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirmation-error" @enderror
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-password="password_confirmation"
                        aria-pressed="false"
                        aria-label="Tampilkan konfirmasi password"
                    >Tampil</button>
                </div>
                @error('password_confirmation')
                    <p id="password-confirmation-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">Buat Akun</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
@endsection
