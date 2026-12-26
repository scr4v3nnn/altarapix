@props(['class' => ''])

@if (event_theme())
    <span {{ $attributes->merge(['class' => 'pointer-events-none absolute inline-block '.$class]) }} style="color: var(--sketch-ink)" aria-hidden="true">
        <svg viewBox="0 0 48 40" fill="none" class="h-full w-full">
            <path d="M11 30C13 15 26 6 39 8c-5 6-6 14-4 22Z" fill="#d8452f" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"/>
            <path d="M8 31c10-3 21-3 32-1" stroke="#fffdf6" stroke-width="6.5" stroke-linecap="round"/>
            <path d="M8 31c10-3 21-3 32-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity=".35"/>
            <circle cx="39" cy="8" r="4.6" fill="#fffdf6" stroke="currentColor" stroke-width="2.4"/>
        </svg>
    </span>
@endif
