@extends('layout')

@section('body')
@include('partials.header')

<div class="mx-auto flex">

    <main class="flex-1 min-w-0 px-6 lg:px-10 py-10">

@if ($hero)
        @include('widgets.' . $hero['type'], ['elastic' => $hero['elastic'], 'locale' => $locale ?? 'en'])
@endif

        <div class="mt-8 space-y-6">
@foreach ($blocs as $bloc)
            @include('widgets.' . $bloc['type'], array_merge($bloc, ['locale' => $locale ?? 'en']))
@endforeach
        </div>

    </main>

    <aside class="hidden xl:block w-56 shrink-0"></aside>

</div>

@include('partials.footer')
@endsection
