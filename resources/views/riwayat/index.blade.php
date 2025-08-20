@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-6">Riwayat Terbaru</h2>
    
    <!-- Riwayat Pemenang -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Riwayat Pemenang</h3>
            <a href="{{ route('pemenang_arisan.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        @if($pemenang->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arisan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemenang</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pemenang as $item)
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-4">
                            {{ $item->arisan->nama_agenda ?? '-' }}
                        </td>
                        <td class="px-4 py-4">
                            <div class="space-y-2">
                                @if($item->pemenang_1_nama)
                                <div class="flex items-center">
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded mr-2">1</span>
                                    {{ $item->pemenang_1_nama }}
                                </div>
                                @endif
                                
                                @if($item->pemenang_2_nama)
                                <div class="flex items-center">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2 py-0.5 rounded mr-2">2</span>
                                    {{ $item->pemenang_2_nama }}
                                </div>
                                @endif
                                
                                @if($item->pemenang_3_nama)
                                <div class="flex items-center">
                                    <span class="bg-amber-100 text-amber-800 text-xs font-medium px-2 py-0.5 rounded mr-2">3</span>
                                    {{ $item->pemenang_3_nama }}
                                </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="space-y-2">
                                @if($item->pemenang_1_nominal)
                                <div>Rp {{ number_format($item->pemenang_1_nominal, 0, ',', '.') }}</div>
                                @endif
                                
                                @if($item->pemenang_2_nominal)
                                <div>Rp {{ number_format($item->pemenang_2_nominal, 0, ',', '.') }}</div>
                                @endif
                                
                                @if($item->pemenang_3_nominal)
                                <div>Rp {{ number_format($item->pemenang_3_nominal, 0, ',', '.') }}</div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-trophy text-3xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Belum ada data pemenang</p>
        </div>
        @endif
    </div>
    
    <!-- Riwayat Pembayaran -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Riwayat Pembayaran</h3>
            <a href="{{ route('bayar_arisan.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        @if($pembayaran->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arisan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pembayaran as $item)
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-4">
                            {{ $item->arisan->nama_agenda ?? '-' }}
                        </td>
                        <td class="px-4 py-4">
                            {{ $item->nama_lengkap }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="bg-green-100 text-green-800 text-sm font-medium px-2.5 py-0.5 rounded">
                                Rp {{ number_format($item->nominal_bayar, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-money-bill-wave text-3xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Belum ada data pembayaran</p>
        </div>
        @endif
    </div>
</div>
@endsection