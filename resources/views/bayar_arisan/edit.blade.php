@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Edit Pembayaran</h2>
    <form action="{{ route('bayar_arisan.update', $bayar_arisan->id_bayar) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf @method('PUT')
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Pilih Arisan</label>
            <select name="arisan_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">-- Pilih Arisan --</option>
                @foreach($arisan as $a)
                    <option value="{{ $a->id_arisan }}" {{ $bayar_arisan->arisan_id == $a->id_arisan ? 'selected' : '' }}>
                        {{ $a->nama_agenda }} ({{ $a->tanggal }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Nama Pembayar</label>
            <input type="text" name="nama_lengkap" value="{{ $bayar_arisan->nama_lengkap }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="Masukkan nama pembayar" required>
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Jumlah Pembayaran (Rp)</label>
            <input type="number" name="nominal_bayar" value="{{ $bayar_arisan->nominal_bayar }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="Masukkan jumlah" required min="1000">
        </div>
        
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                Update Pembayaran
            </button>
            <a href="{{ route('bayar_arisan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection