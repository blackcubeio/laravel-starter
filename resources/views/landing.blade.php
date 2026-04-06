@extends('layout')

@section('body')
@include('partials.header')

<main class="mx-auto max-w-screen-xl px-6 lg:px-10 py-10">

@if ($hero)
    @include('widgets.' . $hero['type'], ['elastic' => $hero['elastic'], 'locale' => $locale ?? 'en'])
@endif

    <div class="mt-8 space-y-6">
@foreach ($blocs as $bloc)
        @include('widgets.' . $bloc['type'], array_merge($bloc, ['locale' => $locale ?? 'en']))
@endforeach
    </div>

</main>

@include('partials.footer')
@endsection
