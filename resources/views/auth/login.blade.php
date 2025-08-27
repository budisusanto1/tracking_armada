@extends('layouts.app')

@section('title', 'Login - Tracking Armada')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">
                    <i class="fas fa-truck"></i> Tracking Armada
                </h4>
                <p class="mb-0">Silakan login untuk melanjutkan</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </div>
                    
                            <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="btn btn-link">
                <i class="fas fa-key"></i> Lupa Password?
            </a>
            <br>
            <a href="{{ route('register') }}" class="btn btn-link">
                <i class="fas fa-user-plus"></i> Daftar Akun Baru
            </a>
        </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <small class="text-muted">
                &copy; {{ date('Y') }} Tracking Armada. All rights reserved.
            </small>
        </div>
    </div>
</div>
@endsection
