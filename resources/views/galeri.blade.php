@extends('layouts.app')

@section('content')

<div class="bg-gray-800 p-6 rounded-xl shadow-lg">

    <h1 class="text-2xl font-bold mb-4">Galeri</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

        <img src="{{ asset('img/image.png') }}" class="rounded-lg hover:scale-105 transition">
        <img src="{{ asset('img/biodata.jpeg') }}" class="rounded-lg hover:scale-105 transition">
        <img src="{{ asset('img/image.png') }}" class="rounded-lg hover:scale-105 transition">

    </div>

</div>

@endsection