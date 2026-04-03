@php
    $contentImageSrc = !empty($elastic['image']) ? \Blackcube\FileProvider\CacheFile::from($elastic['image'])->scale(1024) : '';
    $position = $elastic['position'] ?? 'left';
@endphp
<div class="p-4 rounded-xl bg-secondary-50 dark:bg-secondary-800/30">
    <div class="flex flex-col md:flex-row gap-6 items-start">
        @if ($contentImageSrc && $position === 'left')
            <div class="md:w-48 shrink-0 rounded-lg overflow-hidden order-first">
                <img src="{{ $contentImageSrc }}" alt="{{ $elastic['alt'] ?? '' }}" class="w-full object-cover">
            </div>
        @endif
        @if (!empty($elastic['description']))
        <div class="flex-1 text-secondary-700 dark:text-secondary-300 leading-relaxed">
            {!! \Blackcube\Ssr\Helpers\Quill::cleanHtml($elastic['description']) !!}
        </div>
        @endif
        @if ($contentImageSrc && $position === 'right')
            <div class="md:w-48 shrink-0 rounded-lg overflow-hidden">
                <img src="{{ $contentImageSrc }}" alt="{{ $elastic['alt'] ?? '' }}" class="w-full object-cover">
            </div>
        @endif
    </div>
</div>
