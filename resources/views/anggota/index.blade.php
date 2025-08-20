@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-emerald-700">Data Anggota</h1>
        <a href="{{ route('anggota.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Tambah Anggota</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full divide-y divide-gray-200 border">
        <thead class="bg-emerald-50">
            <tr>
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Nama Lengkap</th>
                <th class="px-4 py-2">Username</th>
                <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($anggota as $a)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">{{ $a->nama_lengkap }}</td>
                    <td class="px-4 py-2">{{ $a->username }}</td>
                    <td class="px-4 py-2">{{ $a->role }}</td>
                    <td class="px-4 py-2 flex space-x-2">
                        <a href="{{ route('anggota.show', $a->id_anggota) }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Detail</a>
                        <a href="{{ route('anggota.edit', $a->id_anggota) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('anggota.destroy', $a->id_anggota) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
