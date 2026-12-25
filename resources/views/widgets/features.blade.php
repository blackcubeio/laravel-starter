<div class="flex flex-wrap gap-8">
@foreach ($elastics as $elastic)
    <div class="w-full md:w-[calc(50%-1rem)]">
        @include('widgets.feature', ['elastic' => $elastic, 'locale' => $locale ?? 'en'])
    </div>
@endforeach
</div>
