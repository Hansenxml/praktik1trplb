@extends('layouts.app')

@section('content')

<div class="bg-gray-800 p-6 rounded-xl shadow-lg max-w-md">

    <h1 class="text-2xl font-bold mb-4">Kalkulator Sederhana</h1>

    <input type="number" id="angka1"
        class="w-full p-2 mb-2 rounded bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        placeholder="Angka pertama">

    <input type="number" id="angka2"
        class="w-full p-2 mb-4 rounded bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        placeholder="Angka kedua">

    <div class="flex gap-2 mb-4">
        <button onclick="hitung('+')" class="px-3 py-2 bg-indigo-600 rounded">+</button>
        <button onclick="hitung('-')" class="px-3 py-2 bg-red-600 rounded">-</button>
        <button onclick="hitung('*')" class="px-3 py-2 bg-yellow-600 rounded">×</button>
        <button onclick="hitung('/')" class="px-3 py-2 bg-green-600 rounded">÷</button>
    </div>

    <h2 id="hasil" class="text-lg font-bold">Hasil: </h2>

</div>

<script>
    function hitung(op) {
        let a = parseFloat(document.getElementById('angka1').value);
        let b = parseFloat(document.getElementById('angka2').value);

        let hasil = 0;

        if (op == '+') hasil = a + b;
        if (op == '-') hasil = a - b;
        if (op == '*') hasil = a * b;
        if (op == '/') hasil = a / b;

        document.getElementById('hasil').innerText = "Hasil: " + hasil;
    }
</script>

@endsection