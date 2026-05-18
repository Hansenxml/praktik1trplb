@extends('layouts.app')

@section('content')

<div class="bg-gray-800 p-6 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Selamat Datang</h1>

    <img src="{{ asset('img/image.png') }}" class="w-40 rounded-lg mb-4">

    <p class="text-gray-300">
        Halo, nama saya <b>{{ $nama }}</b>.
        Saya mahasiswa Politeknik Manufaktur Negeri Bangka Belitung dan sedang belajar Laravel.
    </p>
</div>

<script>
function pesan(){
    alert("Selamat datang di website Laravel!");
}
</script>

@endsection