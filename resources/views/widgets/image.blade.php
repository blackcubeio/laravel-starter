@php $imageSrc = !empty($elastic['image']) ? \Blackcube\FileProvider\CacheFile::from($elastic['image'])->scale(1024) : '' @endphp
<div class="p-8 rounded-xl bg-secondary-50 dark:bg-secondary-800/30">
    <figure>
        @if ($imageSrc)
        <img src="{{ $imageSrc }}" alt="{{ $elastic['alt'] ?? '' }}" class="w-full object-cover rounded-lg">
        @else
        <div class="w-full aspect-video rounded-lg bg-secondary-200 dark:bg-secondary-700 flex items-center justify-center">
            <span class="text-sm text-secondary-400 dark:text-secondary-500">{{ $elastic['alt'] ?? 'Image' }}</span>
        </div>
        @endif
        @if (!empty($elastic['description']))
        <figcaption class="mt-3 text-sm text-secondary-500 dark:text-secondary-400">
            {{ $elastic['description'] }}
        </figcaption>
        @endif
    </figure>
</div>
