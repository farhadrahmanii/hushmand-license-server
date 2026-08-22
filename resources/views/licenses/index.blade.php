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

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($licenses as $license)

                    @php($activeInstalls = $license->installations->where('status', 'active'))

                    <tr>

                        <td>{{ $license->customer?->name }}<br><span style="color:#5f6f7a">{{ $license->customer?->email }}</span></td>

                        <td>{{ $license->key_prefix }}</td>

                        <td>{{ $license->plan?->name ?? $license->term }}</td>

                        <td>

                            <span @class([

                                'status-active' => $license->status === 'active',

                                'status-suspended' => $license->status === 'suspended',

                                'status-revoked' => $license->status === 'revoked',

                            ])>{{ $license->status }}</span>

                        </td>

                        <td>{{ $activeInstalls->count() }} / {{ $license->max_activations }}</td>

                        <td>

                            @forelse ($activeInstalls as $install)

                                <div style="margin-bottom:8px;">

                                    <div>{{ $install->displayDomain() !== '' ? $install->displayDomain() : '—' }}</div>

                                    @if (is_string($install->app_url) && $install->app_url !== '')

                                        <span style="color:#5f6f7a">{{ $install->app_url }}</span>

                                    @endif

                                    <form method="POST" action="{{ route('installations.revoke', $install) }}" style="margin-top:4px;" onsubmit="return confirm('Revoke this installation? ERP will fail revalidate for this install.');">

                                        @csrf

                                        <button class="btn btn-danger btn-sm" type="submit">Revoke install</button>

                                    </form>

                                </div>

                            @empty

                                —

                            @endforelse

                        </td>

                        <td>{{ $license->expires_at?->toDateString() ?? 'Lifetime' }}</td>

                        <td>

                            <div class="actions">

                                @if ($license->status === 'active')

                                    <form method="POST" action="{{ route('licenses.suspend', $license) }}" onsubmit="return confirm('Suspend this license?');">

                                        @csrf

                                        <button class="btn btn-sm btn-ghost" type="submit">Suspend</button>

                                    </form>

                                    <form method="POST" action="{{ route('licenses.revoke', $license) }}" onsubmit="return confirm('Revoke this license? All active installs will be deactivated on the portal.');">

                                        @csrf

                                        <button class="btn btn-sm btn-danger" type="submit">Revoke</button>

                                    </form>

                                @elseif ($license->status === 'suspended')

                                    <form method="POST" action="{{ route('licenses.reactivate', $license) }}">

                                        @csrf

                                        <button class="btn btn-sm" type="submit">Reactivate</button>

                                    </form>

                                    <form method="POST" action="{{ route('licenses.revoke', $license) }}" onsubmit="return confirm('Revoke this license permanently?');">

                                        @csrf

                                        <button class="btn btn-sm btn-danger" type="submit">Revoke</button>

                                    </form>

                                @elseif ($license->status === 'revoked')

                                    <form method="POST" action="{{ route('licenses.reactivate', $license) }}" onsubmit="return confirm('Restore this license to active? Customer must activate/revalidate ERP again.');">

                                        @csrf

                                        <button class="btn btn-sm" type="submit">Restore</button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @endif

</div>

@endsection

