@extends('layouts.portal')

@section('title', 'Issue license')

@section('content')
<div class="card" style="max-width:520px;">
    <h1>Issue a license key</h1>
    <p class="lead">The full key is shown once. Send it to the customer to activate ERP in the License screen.</p>

    <form method="POST" action="{{ route('licenses.store') }}">
        @csrf
        <label for="customer">Customer name</label>
        <input id="customer" name="customer" value="{{ old('customer') }}" required>

        <label for="email">Customer email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="plan">Plan</label>
        <select id="plan" name="plan" required>
            @forelse ($plans as $plan)
                <option value="{{ $plan->slug }}" @selected(old('plan', 'enterprise') === $plan->slug)>
                    {{ $plan->name }} ({{ $plan->term }})
                </option>
            @empty
                <option value="" disabled>No plans — run php artisan license:catalog:seed</option>
            @endforelse
        </select>

        <button class="btn" type="submit">Issue key</button>
        <a href="{{ route('licenses.index') }}" style="margin-inline-start:12px;">Cancel</a>
    </form>
</div>
@endsection
