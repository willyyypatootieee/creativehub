@extends('layouts.app')

@section('content')
    <main class="auth-page admin-login"><form class="auth-card" method="POST" action="{{ route('admin.login.store') }}">@csrf<h1>Administrator access</h1><p>CreativeHub operations portal.</p>@error('email')<p class="auth-error">{{ $message }}</p>@enderror<label>Email<input name="email" type="email" value="{{ old('email') }}" required autofocus></label><label>Password<input name="password" type="password" required></label><button type="submit">Secure sign in</button></form></main>
@endsection
