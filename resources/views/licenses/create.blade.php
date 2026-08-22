@extends('layouts.portal')

@section('title', 'Issue license')

@section('content')
<div class="card" style="max-width:560px;">
    <h1>Give a customer a key</h1>
    <p class="lead">Three steps. No commands. The customer only pastes the key in ERP → License.</p>
    <ol class="lead" style="padding-inline-start:18px;">
        <li>Fill the form and click Issue key.</li>
        <li>Copy the HS- key (shown once).</li>
        <li>Send it to the customer (email, WhatsApp, paper).</li>
    </ol>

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
                <option value="" disabled selected>No plans yet — ask IT to seed the catalog</option>
            @endforelse
        </select>

        <button class="btn" type="submit">Issue key</button>
        <a href="{{ route('licenses.index') }}" style="margin-inline-start:12px;">Cancel</a>
    </form>
</div>
@endsection
