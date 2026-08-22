@extends('layouts.portal')

@section('title', 'Licenses')

@section('content')
<div class="row-actions">
    <h1 style="margin:0;">Issued licenses</h1>
    <a class="btn" href="{{ route('licenses.create') }}">Issue license</a>
</div>

@if (session('issued_key'))
    <div class="card" style="margin-bottom:18px;">
        <h1>Give this key to the customer</h1>
        <p class="lead">They paste it in ERP → License. It will not be shown again.</p>
        <div class="key-box" id="issued-key">{{ session('issued_key') }}</div>
        <p class="lead" style="margin-top:12px;">Prefix {{ session('issued_prefix') }}</p>
        <button class="btn" type="button" onclick="navigator.clipboard.writeText(document.getElementById('issued-key').innerText)">Copy key</button>
    </div>
@endif

<div class="card">
    @if ($licenses->isEmpty())
        <p class="lead">No licenses yet. Issue one, then share the HS- key with the customer.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Prefix</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Installs</th>
                    <th>Domain</th>
                    <th>Expires</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($licenses as $license)
                    <tr>
                        <td>{{ $license->customer?->name }}<br><span style="color:#5f6f7a">{{ $license->customer?->email }}</span></td>
                        <td>{{ $license->key_prefix }}</td>
                        <td>{{ $license->plan?->name ?? $license->term }}</td>
                        <td>{{ $license->status }}</td>
                        <td>{{ $license->installations->where('status', 'active')->count() }} / {{ $license->max_activations }}</td>
                        <td>
                            @php($activeInstalls = $license->installations->where('status', 'active'))
                            @forelse ($activeInstalls as $install)
                                <div>{{ $install->displayDomain() !== '' ? $install->displayDomain() : '—' }}</div>
                                @if (is_string($install->app_url) && $install->app_url !== '')
                                    <span style="color:#5f6f7a">{{ $install->app_url }}</span>
                                @endif
                            @empty
                                —
                            @endforelse
                        </td>
                        <td>{{ $license->expires_at?->toDateString() ?? 'Lifetime' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
