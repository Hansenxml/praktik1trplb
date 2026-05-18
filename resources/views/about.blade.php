@extends('layouts.app')

@section('content')

<div class="bg-gray-800 p-6 rounded-xl shadow-lg max-w-md">

    <h1 class="text-2xl font-bold mb-4">Profil Saya</h1>

    <img src="{{ asset('img/biodata.jpeg') }}"
         class="w-32 h-32 rounded-full mb-4 object-cover">

    <p><b>Nama:</b> {{ $nama }}</p>
    <p><b>Hobi:</b> {{ $hobi }}</p>
    <p><b>Keahlian:</b> Troubleshooting Jaringan FTTH</p>
</div>

@endsection