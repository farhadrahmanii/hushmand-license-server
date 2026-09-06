@extends('layouts.portal')

@section('title', 'License '.$license->key_prefix)

@section('content')
    <a href="{{ route('licenses.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        All licenses
    </a>

    <div class="page-head">
        <div>
            <h1 class="page-head__title" style="font-family:var(--mono);font-size:20px;letter-spacing:0;">{{ $license->key_prefix }}</h1>
            <p class="page-head__sub">{{ $license->customer?->name }} · {{ $license->customer?->email }}</p>
        </div>
        <span class="badge badge-{{ $license->status }}" style="font-size:12.5px;padding:5px 12px 5px 10px;">{{ $license->status }}</span>
    </div>

    <div class="card">
        <div class="card__head"><h2>License details</h2></div>
        <p class="card__hint">Admins can always view metadata for active licenses. The full <code>HS-</code> key is shown <strong>once</strong> at issue time only.</p>
        <table class="kv">
            <tbody>
                <tr><th>License UUID</th><td><code>{{ $license->uuid }}</code></td></tr>
                <tr><th>Key prefix</th><td><code>{{ $license->key_prefix }}</code> <span class="cell-muted">— full key not stored</span></td></tr>
                <tr>
                    <th>Status</th>
                    <td><span class="badge badge-{{ $license->status }}">{{ $license->status }}</span></td>
                </tr>
                <tr><th>Plan / term</th><td>{{ $license->plan?->name ?? '—' }} / {{ $license->term }}</td></tr>
                <tr><th>Started</th><td>{{ $license->starts_at?->toDayDateTimeString() ?? '—' }}</td></tr>
                <tr><th>Expires</th><td>{{ $license->expires_at?->toDayDateTimeString() ?? 'Lifetime' }}</td></tr>
                <tr><th>Max installations</th><td>{{ $license->max_activations }}</td></tr>
                <tr><th>Max users</th><td>{{ $license->max_users ?? 'Unlimited' }}</td></tr>
                <tr><th>Domain lock</th><td>{{ $license->bind_domain ? 'Yes' : 'No' }}</td></tr>
                <tr><th>Features</th><td>{{ $license->features->pluck('feature_key')->join(', ') ?: '—' }}</td></tr>
                @if ($license->revoked_at)
                    <tr><th>Revoked at</th><td>{{ $license->revoked_at->toDayDateTimeString() }}</td></tr>
                @endif
                @if ($license->suspended_at)
                    <tr><th>Suspended at</th><td>{{ $license->suspended_at->toDayDateTimeString() }}</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card__head">
            <h2>Installations</h2>
            <span class="cell-muted">{{ $license->installations->count() }} recorded</span>
        </div>
        @if ($license->installations->isEmpty())
            <p class="lead" style="margin:0;">No ERP has activated this license yet.</p>
        @else
            <div class="table-scroll">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Domain</th>
                            <th>Instance ID</th>
                            <th>Status</th>
                            <th>Last seen</th>
                            <th data-no-sort></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($license->installations as $install)
                            <tr>
                                <td>
                                    <div class="cell-strong">{{ $install->displayDomain() ?: '—' }}</div>
                                    @if ($install->app_url)
                                        <div class="cell-muted">{{ $install->app_url }}</div>
                                    @endif
                                </td>
                                <td><code style="font-size:12px;">{{ $install->instance_id }}</code></td>
                                <td>
                                    <span class="badge {{ $install->status === 'active' ? 'badge-active' : '' }}">{{ $install->status }}</span>
                                </td>
                                <td>
                                    {{ $install->last_seen_at?->diffForHumans() ?? '—' }}
                                    @if ($install->last_seen_at)
                                        <div class="cell-muted">{{ $install->last_seen_at->toDateTimeString() }}</div>
                                    @endif
                                </td>
                                <td data-no-sort>
                                    @if ($install->status === 'active')
                                        @include('licenses.partials.critical-action-button', [
                                            'action' => route('installations.revoke', $install),
                                            'label' => 'Revoke install',
                                            'title' => 'Revoke installation',
                                            'message' => 'This ERP install will fail on the next revalidate.',
                                            'danger' => true,
                                        ])
                                    @else
                                        <span class="cell-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card__head"><h2>Critical actions</h2></div>
        <p class="card__hint">Revoke, suspend, and restore open a popup — type your admin password to confirm.</p>
        <div class="actions">
            @if ($license->status === 'active')
                @include('licenses.partials.critical-action-button', [
                    'action' => route('licenses.suspend', $license),
                    'label' => 'Suspend license',
                    'title' => 'Suspend license',
                    'message' => 'The customer ERP keeps working until the current token expires, then revalidate will fail.',
                    'ghost' => true,
                ])
                @include('licenses.partials.critical-action-button', [
                    'action' => route('licenses.revoke', $license),
                    'label' => 'Revoke license',
                    'title' => 'Revoke license',
                    'message' => 'All active installations will be deactivated on the portal. ERP will fail on next revalidate.',
                    'danger' => true,
                ])
            @elseif ($license->status === 'suspended')
                @include('licenses.partials.critical-action-button', [
                    'action' => route('licenses.reactivate', $license),
                    'label' => 'Reactivate license',
                    'title' => 'Reactivate license',
                    'message' => 'Restore this license to active status.',
                ])
                @include('licenses.partials.critical-action-button', [
                    'action' => route('licenses.revoke', $license),
                    'label' => 'Revoke license',
                    'title' => 'Revoke license',
                    'message' => 'Permanently revoke this suspended license.',
                    'danger' => true,
                ])
            @elseif ($license->status === 'revoked')
                @include('licenses.partials.critical-action-button', [
                    'action' => route('licenses.reactivate', $license),
                    'label' => 'Restore license',
                    'title' => 'Restore license',
                    'message' => 'Set this license back to active. Customer must revalidate ERP.',
                ])
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card__head"><h2>Status history</h2></div>
        @if ($license->statusEvents->isEmpty())
            <p class="lead" style="margin:0;">No status changes recorded yet.</p>
        @else
            <div class="table-scroll">
                <table class="data">
                    <thead><tr><th>When</th><th>From</th><th>To</th><th>Reason</th></tr></thead>
                    <tbody>
                        @foreach ($license->statusEvents as $event)
                            <tr>
                                <td>{{ $event->created_at?->toDayDateTimeString() }}</td>
                                <td><span class="badge badge-{{ $event->from_status }}">{{ $event->from_status }}</span></td>
                                <td><span class="badge badge-{{ $event->to_status }}">{{ $event->to_status }}</span></td>
                                <td>{{ $event->reason ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card__head"><h2>Recent validation log</h2></div>
        @if ($recentValidations->isEmpty())
            <p class="lead" style="margin:0;">No activate / revalidate events yet.</p>
        @else
            <div class="table-scroll">
                <table class="data">
                    <thead><tr><th>When</th><th>Type</th><th>Result</th><th>Reason</th><th>Domain</th></tr></thead>
                    <tbody>
                        @foreach ($recentValidations as $event)
                            <tr>
                                <td>{{ $event->created_at?->toDayDateTimeString() }}</td>
                                <td>{{ $event->event_type }}</td>
                                <td>
                                    <span class="badge {{ $event->result === 'success' ? 'badge-success' : 'badge-rejected' }}">{{ $event->result }}</span>
                                </td>
                                <td>{{ $event->reason_code ?? '—' }}</td>
                                <td>{{ $event->domain ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
