@php
    $triggerClass = ! empty($danger) ? 'btn-danger' : (! empty($ghost) ? 'btn-ghost' : '');
@endphp
<button
    type="button"
    class="btn btn-sm {{ $triggerClass }} {{ $buttonClass ?? '' }}"
    data-admin-password-trigger
    data-admin-password-action="{{ $action }}"
    data-admin-password-title="{{ $title ?? $label }}"
    data-admin-password-message="{{ $message ?? ($confirm ?? '') }}"
    data-admin-password-label="{{ $label }}"
    @if (! empty($danger)) data-admin-password-danger="1" @endif
    @if (! empty($ghost)) data-admin-password-ghost="1" @endif
>{{ $label }}</button>
