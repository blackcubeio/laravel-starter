@extends('layout')

@section('body')
@include('partials.header')

<main class="mx-auto max-w-screen-xl px-6 lg:px-10 py-10">

@if ($hero)
    @include('widgets.' . $hero['type'], ['elastic' => $hero['elastic']])
@endif

    <div class="mt-8 space-y-6">
@foreach ($blocs as $bloc)
        @include('widgets.' . $bloc['type'], $bloc)
@endforeach
    </div>

</main>

@include('partials.footer')
@endsection
