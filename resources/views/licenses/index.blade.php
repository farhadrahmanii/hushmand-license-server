@extends('layouts.portal')

@section('title', 'Licenses')

@section('content')
    @php
        $total = $licenses->count();
        $activeCount = $licenses->where('status', 'active')->count();
        $suspendedCount = $licenses->where('status', 'suspended')->count();
        $revokedCount = $licenses->where('status', 'revoked')->count();
        $activeInstallTotal = $licenses->sum(fn ($l) => $l->installations->where('status', 'active')->count());
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-head__title">Issued licenses</h1>
            <p class="page-head__sub">Every key generated for ERP customers, with live activation status.</p>
        </div>
        <a class="btn" href="{{ route('licenses.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Issue license
        </a>
    </div>

    @if (session('issued_key'))
        <div class="card" style="margin-bottom:20px;border-color:rgba(91,61,245,.4);box-shadow:0 6px 20px rgba(91,61,245,.12);">
            <div class="card__head">
                <h2>Give this key to the customer</h2>
                <span class="badge badge-active">Shown once</span>
            </div>
            <p class="card__hint">They paste it into <strong>ERP&nbsp;→&nbsp;License</strong>. For security, the full key is never stored and will not be shown again.</p>
            <div class="key-box" id="issued-key">{{ session('issued_key') }}</div>
            <div class="actions" style="margin-top:14px;">
                <button class="btn" type="button" data-copy-target="issued-key">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    Copy key
                </button>
                @if (session('issued_prefix'))
                    <span class="cell-muted">Prefix&nbsp;<code>{{ session('issued_prefix') }}</code></span>
                @endif
            </div>
        </div>
    @endif

    <div class="stat-grid">
        <div class="stat">
            <div class="stat__label">Total licenses</div>
            <div class="stat__value">{{ $total }}</div>
        </div>
        <div class="stat stat--ok">
            <div class="stat__label">Active</div>
            <div class="stat__value">{{ $activeCount }}</div>
        </div>
        <div class="stat stat--warn">
            <div class="stat__label">Suspended</div>
            <div class="stat__value">{{ $suspendedCount }}</div>
        </div>
        <div class="stat stat--err">
            <div class="stat__label">Revoked</div>
            <div class="stat__value">{{ $revokedCount }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">Active installs</div>
            <div class="stat__value">{{ $activeInstallTotal }}</div>
        </div>
    </div>

    <div class="card">
        @if ($licenses->isEmpty())
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m11 12 8.5-8.5"/><path d="m15.5 7.5 3 3"/><path d="m18.5 4.5 3 3"/></svg>
                <h3>No licenses yet</h3>
                <p>Issue your first key, then share the <code>HS-</code> code with the customer.</p>
                <a class="btn" href="{{ route('licenses.create') }}" style="margin-top:16px;">Issue license</a>
            </div>
        @else
            <table class="data" data-datatable data-page-size="10"
                   data-search-placeholder="Search customer, prefix, plan, domain…">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Prefix</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th class="num">Installs</th>
                        <th>Active domains</th>
                        <th>Expires</th>
                        <th data-no-sort></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($licenses as $license)
                        @php($activeInstalls = $license->installations->where('status', 'active'))
                        <tr>
                            <td>
                                <div class="cell-strong">{{ $license->customer?->name ?? '—' }}</div>
                                <div class="cell-muted">{{ $license->customer?->email }}</div>
                            </td>
                            <td><a href="{{ route('licenses.show', $license) }}"><code>{{ $license->key_prefix }}</code></a></td>
                            <td>{{ $license->plan?->name ?? $license->term }}</td>
                            <td data-sort="{{ $license->status }}">
                                <span class="badge badge-{{ $license->status }}">{{ $license->status }}</span>
                            </td>
                            <td class="num" data-sort="{{ $activeInstalls->count() }}">
                                {{ $activeInstalls->count() }} / {{ $license->max_activations }}
                            </td>
                            <td data-sort="{{ $activeInstalls->count() }}">
                                @forelse ($activeInstalls as $install)
                                    <div>{{ $install->displayDomain() !== '' ? $install->displayDomain() : '—' }}</div>
                                @empty
                                    <span class="cell-muted">—</span>
                                @endforelse
                            </td>
                            <td data-sort="{{ $license->expires_at?->timestamp ?? 99999999999 }}">
                                {{ $license->expires_at?->toDateString() ?? 'Lifetime' }}
                            </td>
                            <td data-no-sort>
                                <a class="btn btn-ghost btn-sm" href="{{ route('licenses.show', $license) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
