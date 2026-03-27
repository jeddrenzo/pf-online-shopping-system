@extends('layout.app')

@section('title', 'Forgot Password')

@section('content')

<div class="card-container">
    <div class="card">
        <h2>Forgot Password</h2>
        <p>Enter your email address and we will send you a link to reset your password.</p>
        
        <form method="POST" action="{{ route('password.email') }}" class="login-form">
            @csrf
            <div class="input-group">
                <label class="input-label" for="email">Email: </label>
                <input class="input-field" type="email" id="email" name="email" placeholder="Enter your email" required />
            </div>
            <button class="btn btn-primary" type="submit">Send Reset Link</button>
        </form>
        
        <p class="mt-3">
            Remember your password? <a href="{{ route('auth.login') }}">Login here</a>
        </p>

        @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
        @endif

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

@endsection