<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach ($elastics as $elastic)
    @include('widgets.image', ['elastic' => $elastic])
@endforeach
</div>
