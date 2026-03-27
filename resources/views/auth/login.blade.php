@extends('layout.app')

@section('title', 'Login')

@section('content')

<div class="card-container">
    <div class="card">
        <form method="POST" action="{{ route('auth.login.post') }}" class="login-form">
            @csrf
            <div class="input-group">
                <label class="input-label" for="email">Email: </label>
                <input class="input-field" type="email" id="email" name="email" placeholder="Enter your email" required />
            </div>
            <div class="input-group">
                <label class="input-label" for="password">Password:</label>
                <input class="input-field" type="password" id="password" name="password" placeholder="Enter your password" required />
            </div>
            <div class="input-group remember-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="remember_me" name="remember_me" value="1">
                    <label for="remember_me">Remember me</label>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
        <p class="mt-3">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
        </p>
        <p>
            Don't have an account? <a href="{{ route('auth.register') }}">Register here</a>
        </p>
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
