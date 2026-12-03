@props([
    'label',
    'value',
    'icon' => 'users',
    'href' => null,
    'tone' => 'emerald',
])

@php
    $tag = $href ? 'a' : 'div';

    $tones = [
        'emerald' => [
            'iconBg' => 'bg-emerald-100',
            'iconText' => 'text-emerald-700',
            'border' => 'hover:border-emerald-300',
            'glow' => 'group-hover:bg-emerald-50',
        ],
        'teal' => [
            'iconBg' => 'bg-teal-100',
            'iconText' => 'text-teal-700',
            'border' => 'hover:border-teal-300',
            'glow' => 'group-hover:bg-teal-50',
        ],
        'blue' => [
            'iconBg' => 'bg-blue-100',
            'iconText' => 'text-blue-700',
            'border' => 'hover:border-blue-300',
            'glow' => 'group-hover:bg-blue-50',
        ],
        'amber' => [
            'iconBg' => 'bg-amber-100',
            'iconText' => 'text-amber-700',
            'border' => 'hover:border-amber-300',
            'glow' => 'group-hover:bg-amber-50',
        ],
    ];

    $color = $tones[$tone] ?? $tones['emerald'];
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge([
        'class' => 'group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg ' . ($href ? $color['border'] : '')
    ]) }}
>
    <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full opacity-50 transition duration-300 {{ $color['glow'] }}"></div>

    <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $color['iconBg'] }} {{ $color['iconText'] }}">
        <x-icon :name="$icon" class="h-6 w-6" />
    </div>

    <div class="relative min-w-0">
        <div class="text-2xl font-bold leading-none tracking-tight text-slate-800">
            {{ $value }}
        </div>

        <div class="mt-2 text-sm font-medium text-slate-500">
            {{ $label }}
        </div>
    </div>
</{{ $tag }}>
