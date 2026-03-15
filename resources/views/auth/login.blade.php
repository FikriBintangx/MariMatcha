@extends('layouts.shop')
@section('title', __('Login') . ' — MariMatcha')

@push('styles')
    <style>
        .auth-container {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 32px;
            width: 100%;
            max-width: 480px;
            padding: 48px;
            box-shadow: var(--shadow-lg);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .auth-icon {
            font-size: 48px;
            color: var(--primary);
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border-radius: 16px;
            border: 2px solid var(--border);
            background: var(--bg);
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            transition: var(--transition);
            margin-bottom: 24px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .btn-auth {
            width: 100%;
            padding: 18px;
            background: var(--text);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .auth-links {
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .auth-links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 800;
            transition: var(--transition);
        }

        .auth-links a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .alert-error {
            background: #fef2f2;
            color: #ef4444;
            padding: 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid #fee2e2;
        }

        .alert-success {
            background: #f0fdf4;
            color: #10b981;
            padding: 16px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid #dcfce7;
        }
    </style>
@endpush

@section('content')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon"><i class="fas fa-leaf"></i></div>
                <h1 style="font-size: 32px; font-weight: 950; letter-spacing: -1px; margin-bottom: 12px;">
                    {{ __('Welcome Back') }}</h1>
                <p style="color: var(--muted); font-weight: 500;">{{ __('Sign in to continue your matcha journey') }}</p>
            </div>

            @if (session('status'))
                <div class="alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul style="padding-left: 20px; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div>
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required
                        autofocus placeholder="hello@marimatcha.com">
                </div>

                <div>
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control" name="password" required
                        placeholder="••••••••">
                </div>

                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; margin-top: -8px;">
                    <label
                        style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: var(--muted); cursor: pointer;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                            style="width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer;">
                        {{ __('Remember me') }}
                    </label>
                    <a href="{{ route('password.request') }}"
                        style="font-size: 13px; font-weight: 700; color: var(--primary); text-decoration: none;">
                        {{ __('Forgot password?') }}
                    </a>
                </div>

                <button type="submit" class="btn-auth">
                    {{ __('Sign In') }} <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="auth-links">
                {{ __('Don\'t have an account?') }} <a href="{{ route('register') }}">{{ __('Create one here') }}</a>
            </div>
        </div>
    </div>
@endsection