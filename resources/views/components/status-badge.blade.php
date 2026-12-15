@props(['status' => null])

@php
    $label = $status->display_name ?? $status->name ?? 'No status';
    $raw = strtolower(trim((string) ($status->name ?? $status->display_name ?? '')));
    $isActive = $raw === 'active';
@endphp

<span class="badge rounded-pill px-3 py-1 {{ $isActive ? 'bg-success text-white' : 'bg-secondary text-white' }}">
    {{ $label }}
</span>