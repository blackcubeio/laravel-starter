@php
    $heroImageSrc = !empty($elastic['image']) ? \Blackcube\FileProvider\CacheFile::from($elastic['image'])->scale(1024) : '';
    $heroUrl = \App\Helpers\ContentHelper::resolveRoute($elastic['route'] ?? '') ?? ($elastic['url'] ?? null);
@endphp
<div class="rounded-xl overflow-hidden relative">
    <div class="absolute inset-0 bg-secondary-300 dark:bg-secondary-600">
        <div class="absolute inset-0 flex items-center justify-center">
            @if ($heroImageSrc)
                <img src="{{ $heroImageSrc }}" alt="{{ $elastic['alt'] ?? 'Hero image' }}" class="w-full h-full object-cover">
            @endif
        </div>
    </div>
    <div class="absolute inset-0 bg-primary-900/75 dark:bg-primary-900/85"></div>
    <div class="relative z-10 px-8 py-20 text-center">
        @if (!empty($elastic['overline']))
        <p class="text-sm font-semibold text-primary-200 uppercase tracking-wider mb-4">
            {{ $elastic['overline'] }}
        </p>
        @endif
        @if (!empty($elastic['title']))
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-6 max-w-2xl mx-auto">
            {{ $elastic['title'] }}
        </h1>
        @endif
        @if (!empty($elastic['description']))
        <div class="text-lg text-primary-100 leading-relaxed max-w-xl mx-auto mb-8">
            {!! \Blackcube\Ssr\Helpers\Quill::cleanHtml($elastic['description']) !!}
        </div>
        @endif
        @if (!empty($elastic['label']))
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ $heroUrl ?? '#' }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-primary-900 bg-white hover:bg-primary-50 rounded-lg transition-colors">
                {{ $elastic['label'] }}
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        @endif
    </div>
</div>
