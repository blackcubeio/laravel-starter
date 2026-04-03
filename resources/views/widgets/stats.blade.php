@php
    $count = count($elastics);
    $cols = $count <= 2 ? 'grid-cols-' . $count : ($count === 3 ? 'grid-cols-3' : 'grid-cols-2 md:grid-cols-4');
@endphp
<div class="relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] w-screen bg-primary-900 dark:bg-primary-800 px-6 py-16">
    <div class="mx-auto max-w-screen-xl">
        <div class="grid {{ $cols }} gap-8 text-center">
@foreach ($elastics as $elastic)
            <div>
                <p class="text-3xl md:text-4xl font-extrabold text-white mb-1">{{ $elastic['title'] ?? '' }}</p>
                <p class="text-sm text-primary-200">{{ $elastic['description'] ?? '' }}</p>
            </div>
@endforeach
        </div>
    </div>
</div>
