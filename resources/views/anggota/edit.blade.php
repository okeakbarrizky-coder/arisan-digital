@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-lg mx-auto">
    <h1 class="text-xl font-bold text-emerald-700 mb-4">Edit Anggota</h1>
    <form action="{{ route('anggota.update', $anggota->id_anggota) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-medium">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ $anggota->nama_lengkap }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block font-medium">Username</label>
            <input type="text" name="username" value="{{ $anggota->username }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block font-medium">Role</label>
            <select name="role" class="w-full border rounded px-3 py-2">
                <option value="pengurus" {{ $anggota->role == 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                <option value="anggota" {{ $anggota->role == 'anggota' ? 'selected' : '' }}>Anggota</option>
            </select>
        </div>
        <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Update</button>
        <a href="{{ route('anggota.index') }}" class="px-4 py-2 border rounded">Batal</a>
    </form>
</div>
@endsection
