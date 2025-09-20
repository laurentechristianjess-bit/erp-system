@extends('layout.login')
@section('scripts')
@section('styles')
@section('content')

    <div class="container d-flex justify-content-center align-items-center vh-100 bg-light" style="min-height: 100vh;">
        <div class="row w-100">
            <div class="col-md-4 offset-md-4" style="width: 520px;">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header text-center bg-primary text-white">
                        <h4 class="mb-0">Login</h4>
                    </div>
                    <div class="card-body p-4">
                        {{-- Display Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ url('/auth/login') }}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            {{-- Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input id="email" size="60" type="email" class="form-control-sm" name="email"
                                    value="{{ old('email') }}" required autofocus>
                            </div>

                            {{-- Password --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" size="60" type="password" class="form-control-sm" name="password"
                                    required>
                            </div>

                            {{-- Remember Me --}}
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember"> Remember Me </label>
                            </div>

                            {{-- Submit --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-block">Login</button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center">
                        <a href="{{ url('auth/google') }}" class="google-btn">
                            <img src="{{ asset('images/g-logo.png') }}" alt="Google Logo">
                            <span>Sign in with Google</span>
                        </a>
                        <a href="{{ url('/auth/reset') }}">Forgot Password</a>

                        <a href="{{ url('/auth/register') }}">Don't have an account? Register</a>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
