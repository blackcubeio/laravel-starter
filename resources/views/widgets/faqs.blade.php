@php
    $headerElastic = $header ?? null;
    $heading = $headerElastic ? ($headerElastic['title'] ?? null) : null;
    $level = $headerElastic ? ($headerElastic['level'] ?? 2) : 2;
    $headingTag = 'h' . $level;
    $headingClass = match($level) { 2 => 'text-2xl', 3 => 'text-xl', 4 => 'text-lg', 5 => 'text-base', 6 => 'text-sm', default => 'text-2xl' };
    $headerDescription = $headerElastic ? ($headerElastic['description'] ?? null) : null;
@endphp
<div class="rounded-xl border border-secondary-200 dark:border-secondary-700 bg-secondary-50 dark:bg-secondary-800/30 p-8">
@if ($heading)
    <{{ $headingTag }} class="{{ $headingClass }} font-bold text-primary-900 dark:text-white tracking-tight {{ $headerDescription ? 'mb-2' : 'mb-6' }}">
        {{ $heading }}
    </{{ $headingTag }}>
@if ($headerDescription)
    <div class="italic text-sm text-secondary-500 dark:text-secondary-400 leading-relaxed mb-6">
        {!! \Blackcube\Ssr\Helpers\Quill::cleanHtml($headerDescription) !!}
    </div>
@endif
@else
    <p class="text-xl font-bold text-primary-900 dark:text-white tracking-tight mb-6">{{ ($locale ?? 'en') === 'fr' ? 'Questions fréquentes' : 'Frequently asked questions' }}</p>
@endif
    <div class="divide-y divide-secondary-200 dark:divide-secondary-700">
@foreach ($elastics as $elastic)
        <details class="group">
            <summary class="flex items-center justify-between py-4 cursor-pointer text-sm font-semibold text-secondary-900 dark:text-white">
                {{ $elastic['title'] ?? '' }}
                <svg class="w-4 h-4 text-secondary-400 shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </summary>
            <div class="pb-4 text-sm text-secondary-600 dark:text-secondary-400 leading-relaxed">{!! \Blackcube\Ssr\Helpers\Quill::cleanHtml($elastic['description'] ?? '') !!}</div>
        </details>
@endforeach
    </div>
</div>
