@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Data Pemenang Arisan</h2>
        <a href="{{ route('pemenang_arisan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
            + Tambah Pemenang
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Arisan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemenang 1</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nominal 1</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemenang 2</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nominal 2</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemenang 3</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nominal 3</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($pemenang_arisan as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $item->id_pemenang }}</td>
                    <td class="px-6 py-4">{{ $item->arisan->nama_agenda ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_1_nama ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_1_nominal ? number_format($item->pemenang_1_nominal,0,',','.') : '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_2_nama ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_2_nominal ? number_format($item->pemenang_2_nominal,0,',','.') : '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_3_nama ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $item->pemenang_3_nominal ? number_format($item->pemenang_3_nominal,0,',','.') : '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex space-x-2">
                            <a href="{{ route('pemenang_arisan.edit', $item->id_pemenang) }}" class="text-yellow-600 hover:text-yellow-900">
                                Edit
                            </a>
                            <form action="{{ route('pemenang_arisan.destroy', $item->id_pemenang) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')" 
                                        class="text-red-600 hover:text-red-900">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection