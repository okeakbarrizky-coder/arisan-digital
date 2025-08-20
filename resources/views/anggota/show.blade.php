@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-lg mx-auto">
    <h1 class="text-xl font-bold text-emerald-700 mb-4">Detail Anggota</h1>
    <p><strong>Nama Lengkap:</strong> {{ $anggota->nama_lengkap }}</p>
    <p><strong>Username:</strong> {{ $anggota->username }}</p>
    <p><strong>Role:</strong> {{ $anggota->role }}</p>
    <div class="mt-4">
        <a href="{{ route('anggota.index') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Kembali</a>
    </div>
</div>
@endsection
