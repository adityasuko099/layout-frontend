@extends('layouts.app')

@section('content')

<div class="text-center mb-5">
    <h2 class="text-2xl font-bold mb-2">Selamat Datang di Departemen Teknik Elektro</h2>
    <p class="text-gray-600">Platform portal mahasiswa berbasis Laravel Blade.</p>
</div>

<div class="grid grid-cols-3 gap-4">
    <x-card title="Akademik" body="Informasi jadwal dan nilai mahasiswa." />
    <x-card title="Berita Kampus" body="Kegiatan dan pengumuman terbaru." />
    <x-card title="Organisasi" body="Daftar UKM dan komunitas aktif di kampus." />
</div>

@endsection
