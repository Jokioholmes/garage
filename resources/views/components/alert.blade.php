@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'border-[color:var(--ok)] bg-[color:var(--ok-soft)] text-[color:var(--ok)]',
        'error' => 'border-[color:var(--danger)] bg-[color:var(--danger-soft)] text-[color:var(--danger)]',
    ][$type] ?? 'border-[color:var(--rule-strong)] bg-[color:var(--paper-raised)] text-[color:var(--ink)]';
    $role = $type === 'error' ? 'alert' : 'status';
@endphp

<div {{ $attributes->merge(['class' => "flex items-start justify-between gap-4 border rounded-[4px] px-4 py-3 text-sm $styles"]) }}
    role="{{ $role }}" data-toast>
    <p class="font-medium">{{ $slot }}</p>
    <button type="button" class="btn btn-ghost btn-sm -mr-1 -mt-1 shrink-0" data-toast-close aria-label="Fermer la notification">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
            <path d="M1 1l12 12M13 1L1 13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
        </svg>
    </button>
</div>
