@extends('layouts.portal')

@section('title', 'Sign in')

@section('content')
<div style="min-height:calc(100vh - 140px);display:grid;place-items:center;">
    <div style="width:100%;max-width:400px;">
        <div style="text-align:center;margin-bottom:24px;">
            <div class="brand__mark" style="width:46px;height:46px;border-radius:14px;margin:0 auto 16px;">
                <svg viewBox="0 0 24 24" style="width:24px;height:24px;" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m11 12 8.5-8.5"/><path d="m15.5 7.5 3 3"/><path d="m18.5 4.5 3 3"/></svg>
            </div>
            <h1 style="font-size:20px;">Hushmand license portal</h1>
            <p class="cell-muted" style="margin-top:5px;font-size:13.5px;">Sign in to issue keys for ERP customers.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;font-size:13px;margin-bottom:18px;color:var(--text-muted);">
                    <input type="checkbox" name="remember" value="1" style="width:auto;margin:0;"> Keep me signed in
                </label>
                <button class="btn btn-block" type="submit">Sign in</button>
            </form>
        </div>
    </div>
</div>
@endsection
