@php
    $level = $elastic['level'] ?? 2;
    $heading = 'h' . $level;
    $headingClass = match($level) { 2 => 'text-2xl', 3 => 'text-xl', 4 => 'text-lg', 5 => 'text-base', 6 => 'text-sm', default => 'text-2xl' };
@endphp
<div class="p-4">
    @if (!empty($elastic['title']))
    <{{ $heading }} class="{{ $headingClass }} font-bold text-primary-900 dark:text-white tracking-tight mb-3">
        {{ $elastic['title'] }}
    </{{ $heading }}>
    @endif
    @if (!empty($elastic['description']))
    <div class="text-secondary-600 dark:text-secondary-400 leading-relaxed">
        {!! $elastic['description'] !!}
    </div>
    @endif
</div>
