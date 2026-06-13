<x-layout>

    <x-slot:judul>{{ $title }}</x-slot:judul>

    <h3 class="text-xl">
        Ini adalah halaman About
    </h3>
    <h1>Ini adalah halaman About</h1>
    <p>Nama Developer: {{ $nama }}</p>
    <p>NIM: {{ $nim }}</p>
    <p>Matakuliah: {{ $matakuliah }}</p>
    <p>Framwork: {{ $framework }}</p>

    <img src="/img/Viral stories.jpg" alt="Laravel" style="width: 400px; height: 200px;">
</x-layout>