@extends('layout.app')

@section('title', 'Register')

@section('content')

<div class="card-container">
    <div class="card card-narrow">
        <form method="POST" action="{{ route('auth.register.post') }}" class="login-form">
            @csrf
            <div class="input-group">
                <label class="input-label" for="name">Name: </label>
                <input class="input-field" type="text" id="name" name="name" placeholder="Enter your name" value="{{ old('name') }}" required />
            </div>
            <div class="input-group">
                <label class="input-label" for="email">Email: </label>
                <input class="input-field" type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required />
            </div>
            <div class="input-group">
                <label class="input-label" for="password">Password:</label>
                <input class="input-field" type="password" id="password" name="password" placeholder="Enter your password" required />
            </div>
            <div class="input-group">
                <label class="input-label" for="password_confirmation">Confirm Password:</label>
                <input class="input-field" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required />
            </div>
            <button class="btn btn-primary" type="submit">Register</button>
        </form>
        
        <p class="mt-3">
            Already have an account? <a href="{{ route('auth.login') }}">Login here</a>
        </p>

        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

@endsection
