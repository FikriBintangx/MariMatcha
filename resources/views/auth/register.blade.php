@extends('layouts.shop')
@section('title', __('Register') . ' — MariMatcha')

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
            max-width: 540px;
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
    </style>
@endpush

@section('content')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon"><i class="fas fa-seedling"></i></div>
                <h1 style="font-size: 32px; font-weight: 950; letter-spacing: -1px; margin-bottom: 12px;">
                    {{ __('Start Your Journey') }}</h1>
                <p style="color: var(--muted); font-weight: 500;">
                    {{ __('Create an account to track orders and earn Zen Points') }}</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <ul style="padding-left: 20px; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <div>
                    <label for="name" class="form-label">{{ __('Full Name') }}</label>
                    <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required
                        autofocus placeholder="Mari Matcha">
                </div>

                <div>
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required
                        placeholder="hello@marimatcha.com">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control" name="password" required
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                        <input id="password_confirmation" type="password" class="form-control" name="password_confirmation"
                            required placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="btn-auth" style="margin-top: 16px;">
                    {{ __('Create Account') }} <i class="fas fa-check"></i>
                </button>
            </form>

            <div class="auth-links">
                {{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in here') }}</a>
            </div>
        </div>
    </div>
@endsection