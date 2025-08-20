@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Edit Pemenang Arisan</h2>
    <form action="{{ route('pemenang_arisan.update', $pemenang_arisan->id_pemenang) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Arisan</label>
            <select name="arisan_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Pilih Arisan</option>
                @foreach($arisan as $a)
                    <option value="{{ $a->id_arisan }}" {{ $pemenang_arisan->arisan_id == $a->id_arisan ? 'selected' : '' }}>
                        {{ $a->nama_agenda }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Pemenang 1</label>
                    <input type="text" name="pemenang_1_nama" value="{{ $pemenang_arisan->pemenang_1_nama }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nama Pemenang">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nominal Pemenang 1</label>
                    <input type="number" name="pemenang_1_nominal" value="{{ $pemenang_arisan->pemenang_1_nominal }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nominal" min="0">
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Pemenang 2</label>
                    <input type="text" name="pemenang_2_nama" value="{{ $pemenang_arisan->pemenang_2_nama }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nama Pemenang">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nominal Pemenang 2</label>
                    <input type="number" name="pemenang_2_nominal" value="{{ $pemenang_arisan->pemenang_2_nominal }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nominal" min="0">
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Pemenang 3</label>
                    <input type="text" name="pemenang_3_nama" value="{{ $pemenang_arisan->pemenang_3_nama }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nama Pemenang">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nominal Pemenang 3</label>
                    <input type="number" name="pemenang_3_nominal" value="{{ $pemenang_arisan->pemenang_3_nominal }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Nominal" min="0">
                </div>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                Update
            </button>
            <a href="{{ route('pemenang_arisan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection