@extends('layouts.portal')

@section('title', 'Sign in')

@section('content')
<div class="card" style="max-width:420px;margin:48px auto;">
    <h1>License portal</h1>
    <p class="lead">Sign in to issue keys for ERP customers.</p>
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <button class="btn" type="submit">Sign in</button>
    </form>
</div>
@endsection
