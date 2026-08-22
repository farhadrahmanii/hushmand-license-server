@extends('layouts.portal')

@section('title', 'License '.$license->key_prefix)

@section('content')
<div class="row-actions">
    <div>
        <a href="{{ route('licenses.index') }}" style="color:var(--muted); text-decoration:none;">← All licenses</a>
        <h1 style="margin:8px 0 0;">{{ $license->key_prefix }}</h1>
        <p class="lead" style="margin:4px 0 0;">Customer: {{ $license->customer?->name }} ({{ $license->customer?->email }})</p>
    </div>
</div>

<div class="card" style="margin-bottom:18px;">
    <h1>License details</h1>
    <p class="lead">Admins can always view metadata for active licenses. The full <code>HS-</code> key is shown <strong>once</strong> at issue time only.</p>
    <table>
        <tbody>
            <tr><th>License UUID</th><td><code>{{ $license->uuid }}</code></td></tr>
            <tr><th>Key prefix</th><td>{{ $license->key_prefix }} (full key not stored)</td></tr>
            <tr>
                <th>Status</th>
                <td>
                    <span @class([
                        'status-active' => $license->status === 'active',
                        'status-suspended' => $license->status === 'suspended',
                        'status-revoked' => $license->status === 'revoked',
                    ])>{{ $license->status }}</span>
                </td>
            </tr>
            <tr><th>Plan / term</th><td>{{ $license->plan?->name ?? '—' }} / {{ $license->term }}</td></tr>
            <tr><th>Started</th><td>{{ $license->starts_at?->toDateTimeString() }}</td></tr>
            <tr><th>Expires</th><td>{{ $license->expires_at?->toDateTimeString() ?? 'Lifetime' }}</td></tr>
            <tr><th>Max installations</th><td>{{ $license->max_activations }}</td></tr>
            <tr><th>Max users</th><td>{{ $license->max_users ?? 'Unlimited' }}</td></tr>
            <tr><th>Domain lock</th><td>{{ $license->bind_domain ? 'Yes' : 'No' }}</td></tr>
            <tr><th>Features</th><td>{{ $license->features->pluck('feature_key')->join(', ') ?: '—' }}</td></tr>
            @if ($license->revoked_at)
                <tr><th>Revoked at</th><td>{{ $license->revoked_at->toDateTimeString() }}</td></tr>
            @endif
            @if ($license->suspended_at)
                <tr><th>Suspended at</th><td>{{ $license->suspended_at->toDateTimeString() }}</td></tr>
            @endif
        </tbody>
    </table>
</div>

<div class="card" style="margin-bottom:18px;">
    <h1>Installations</h1>
    @if ($license->installations->isEmpty())
        <p class="lead">No ERP has activated this license yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Domain</th>
                    <th>Instance ID</th>
                    <th>Status</th>
                    <th>Last seen</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($license->installations as $install)
                    <tr>
                        <td>
                            {{ $install->displayDomain() ?: '—' }}
                            @if ($install->app_url)
                                <br><span style="color:#5f6f7a">{{ $install->app_url }}</span>
                            @endif
                        </td>
                        <td><code style="font-size:12px;">{{ $install->instance_id }}</code></td>
                        <td>{{ $install->status }}</td>
                        <td>{{ $install->last_seen_at?->toDateTimeString() ?? '—' }}</td>
                        <td>
                            @if ($install->status === 'active')
                                @include('licenses.partials.critical-action-button', [
                                    'action' => route('installations.revoke', $install),
                                    'label' => 'Revoke install',
                                    'title' => 'Revoke installation',
                                    'message' => 'This ERP install will fail on the next revalidate.',
                                    'danger' => true,
                                ])
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card" style="margin-bottom:18px;">
    <h1>Critical actions</h1>
    <p class="lead">Revoke, suspend, and restore open a popup — type your admin password to confirm.</p>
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

<div class="card" style="margin-bottom:18px;">
    <h1>Status history</h1>
    @if ($license->statusEvents->isEmpty())
        <p class="lead">No status changes recorded yet.</p>
    @else
        <table>
            <thead>
                <tr><th>When</th><th>From</th><th>To</th><th>Reason</th></tr>
            </thead>
            <tbody>
                @foreach ($license->statusEvents as $event)
                    <tr>
                        <td>{{ $event->created_at?->toDateTimeString() }}</td>
                        <td>{{ $event->from_status }}</td>
                        <td>{{ $event->to_status }}</td>
                        <td>{{ $event->reason ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card">
    <h1>Recent validation log</h1>
    @if ($recentValidations->isEmpty())
        <p class="lead">No activate/revalidate events yet.</p>
    @else
        <table>
            <thead>
                <tr><th>When</th><th>Type</th><th>Result</th><th>Reason</th><th>Domain</th></tr>
            </thead>
            <tbody>
                @foreach ($recentValidations as $event)
                    <tr>
                        <td>{{ $event->created_at?->toDateTimeString() }}</td>
                        <td>{{ $event->event_type }}</td>
                        <td>{{ $event->result }}</td>
                        <td>{{ $event->reason_code ?? '—' }}</td>
                        <td>{{ $event->domain ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
