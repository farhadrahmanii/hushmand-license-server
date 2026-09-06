@extends('layouts.portal')

@section('title', 'Issue license')

@section('content')
    <a href="{{ route('licenses.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        All licenses
    </a>

    <div class="page-head">
        <div>
            <h1 class="page-head__title">Issue a license</h1>
            <p class="page-head__sub">Three steps, no commands. The customer only pastes the key into ERP&nbsp;→&nbsp;License.</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:minmax(0,1fr);gap:18px;max-width:560px;">
        <div class="card">
            <form method="POST" action="{{ route('licenses.store') }}">
                @csrf
                <div class="field">
                    <label for="customer">Customer name</label>
                    <input id="customer" name="customer" value="{{ old('customer') }}" required autofocus>
                </div>

                <div class="field">
                    <label for="email">Customer email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    <p class="field__hint">Used to label the license. The key itself is delivered by you.</p>
                </div>

                <div class="field">
                    <label for="plan">Plan</label>
                    <select id="plan" name="plan" required>
                        @forelse ($plans as $plan)
                            <option value="{{ $plan->slug }}" @selected(old('plan', 'enterprise') === $plan->slug)>
                                {{ $plan->name }} ({{ $plan->term }})
                            </option>
                        @empty
                            <option value="" disabled selected>No plans yet — ask IT to seed the catalog</option>
                        @endforelse
                    </select>
                </div>

                <div class="actions" style="margin-top:4px;">
                    <button class="btn" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m11 12 8.5-8.5"/><path d="m15.5 7.5 3 3"/><path d="m18.5 4.5 3 3"/></svg>
                        Issue key
                    </button>
                    <a class="btn btn-ghost" href="{{ route('licenses.index') }}">Cancel</a>
                </div>
            </form>
        </div>

        <div class="card" style="background:var(--surface-2);">
            <h2 class="card__title">How it works</h2>
            <ol class="stack-sm" style="margin:12px 0 0;padding-left:20px;color:var(--text-muted);font-size:13px;">
                <li>Fill the form and click <strong>Issue key</strong>.</li>
                <li>Copy the <code>HS-</code> key on the next screen — it is shown once.</li>
                <li>Send it to the customer by email, WhatsApp, or on paper.</li>
            </ol>
        </div>
    </div>
@endsection
