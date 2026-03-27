@extends('layout.guest')

@section('content')

<div class="card-container">
    <div class="card">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <h2>Reset Password</h2>
        <p>Enter your new password below.</p>
        
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <!-- Hidden field to pass the token -->
            <input type="hidden" name="token" value="{{ $token }}">
            <!-- Hidden field to pass the email -->
            <input type="hidden" name="email" value="{{ $email }}">
            
            <div class="input-group">
                <label class="input-label" for="password">New Password:</label>
                <input class="input-field" type="password" id="password" name="password" placeholder="Enter new password" required />
            </div>
            <div class="input-group">
                <label class="input-label" for="password_confirmation">Confirm Password:</label>
                <input class="input-field" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" required />
            </div>
            <button class="btn btn-primary" type="submit">Reset Password</button>
        </form>
    </div>
</div>

@endsection