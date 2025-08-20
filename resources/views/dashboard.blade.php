@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header Section dengan gradient dan animasi -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 rounded-xl shadow-lg transform transition duration-500 hover:scale-[1.02]">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p class="mt-1 text-indigo-100 text-sm md:text-base">Kelola semua data arisan Anda dengan mudah dan efisien</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-users text-4xl opacity-20"></i>
            </div>
        </div>
        <div class="mt-4 flex space-x-2">
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">Dashboard</span>
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">Sistem Arisan</span>
        </div>
    </div>

    <!-- Statistik Cards dengan ikon dan animasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-5 rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center">
                <div class="bg-indigo-100 p-3 rounded-lg">
                    <i class="fas fa-users text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-sm font-medium text-gray-500">Total Anggota</h2>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalAnggota }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center text-sm text-green-600">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>5% dari bulan lalu</span>
            </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-sm font-medium text-gray-500">Total Arisan</h2>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalArisan }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Aktif</span>
                    <span class="font-medium">{{ $totalArisan - 2 }} / {{ $totalArisan }}</span>
                </div>
                <div class="mt-1 w-full bg-gray-200 rounded-full h-1.5">
                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: 85%"></div>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-sm font-medium text-gray-500">Bayar Arisan</h2>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $persentaseBayar }}%</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Lunas</span>
                    <span class="font-medium">{{ $persentaseBayar }}%</span>
                </div>
                <div class="mt-1 w-full bg-gray-200 rounded-full h-1.5">
                    <div class="bg-green-600 h-1.5 rounded-full" style="width: {{ $persentaseBayar }}%"></div>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-trophy text-amber-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-sm font-medium text-gray-500">Pemenang</h2>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalPemenang }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center">
                <div class="flex -space-x-2">
                    <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs">A</div>
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">B</div>
                    <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-white text-xs">C</div>
                </div>
                <span class="ml-3 text-sm text-gray-500">3 pemenang bulan ini</span>
            </div>
        </div>
    </div>

    <!-- Grafik dan Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Statistik -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Statistik Pembayaran</h2>
                <div class="flex space-x-2">
                    <button class="text-xs px-3 py-1 bg-gray-100 rounded-full">Bulanan</button>
                    <button class="text-xs px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full">Tahunan</button>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-end h-40 gap-2 mt-4">
                    <!-- Bar chart items -->
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Jan</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 30%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Feb</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 50%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Mar</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 70%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Apr</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 90%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Mei</div>
                        <div class="w-full bg-indigo-400 rounded-t hover:bg-indigo-500 transition-all" style="height: 100%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Jun</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 80%"></div>
                    </div>
                    <div class="flex flex-col items-center flex-1">
                        <div class="text-xs text-gray-500 mb-1">Jul</div>
                        <div class="w-full bg-indigo-200 rounded-t hover:bg-indigo-300 transition-all" style="height: 95%"></div>
                    </div>
                </div>
                <div class="mt-6 flex justify-center">
                    <div class="flex items-center mr-4">
                        <div class="w-3 h-3 bg-indigo-400 rounded-full mr-2"></div>
                        <span class="text-xs text-gray-600">Pembayaran Tepat Waktu</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-indigo-200 rounded-full mr-2"></div>
                        <span class="text-xs text-gray-600">Pembayaran Terlambat</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('arisan.index') }}" class="group bg-gradient-to-br from-indigo-50 to-purple-50 hover:from-indigo-100 hover:to-purple-100 p-4 rounded-xl text-center transition-all duration-300 border border-indigo-100 hover:border-indigo-300 transform hover:-translate-y-1">
                    <div class="bg-indigo-600 text-white p-3 rounded-lg inline-block group-hover:bg-indigo-700">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <p class="mt-2 font-medium text-gray-700">Kelola Arisan</p>
                    <span class="text-xs text-gray-500 mt-1 block">Buat/edit arisan</span>
                </a>
                
                <a href="{{ route('bayar_arisan.index') }}" class="group bg-gradient-to-br from-blue-50 to-cyan-50 hover:from-blue-100 hover:to-cyan-100 p-4 rounded-xl text-center transition-all duration-300 border border-blue-100 hover:border-blue-300 transform hover:-translate-y-1">
                    <div class="bg-blue-600 text-white p-3 rounded-lg inline-block group-hover:bg-blue-700">
                        <i class="fas fa-money-bill-wave text-xl"></i>
                    </div>
                    <p class="mt-2 font-medium text-gray-700">Pembayaran</p>
                    <span class="text-xs text-gray-500 mt-1 block">Catat pembayaran</span>
                </a>
                
                <a href="{{ route('pemenang_arisan.index') }}" class="group bg-gradient-to-br from-amber-50 to-yellow-50 hover:from-amber-100 hover:to-yellow-100 p-4 rounded-xl text-center transition-all duration-300 border border-amber-100 hover:border-amber-300 transform hover:-translate-y-1">
                    <div class="bg-amber-600 text-white p-3 rounded-lg inline-block group-hover:bg-amber-700">
                        <i class="fas fa-trophy text-xl"></i>
                    </div>
                    <p class="mt-2 font-medium text-gray-700">Pemenang</p>
                    <span class="text-xs text-gray-500 mt-1 block">Tentukan pemenang</span>
                </a>
                
                <a href="{{ route('riwayat.index') }}" class="group bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 p-4 rounded-xl text-center transition-all duration-300 border border-green-100 hover:border-green-300 transform hover:-translate-y-1">
                    <div class="bg-green-600 text-white p-3 rounded-lg inline-block group-hover:bg-green-700">
                        <i class="fas fa-history text-xl"></i>
                    </div>
                    <p class="mt-2 font-medium text-gray-700">Riwayat</p>
                    <span class="text-xs text-gray-500 mt-1 block">Lihat riwayat</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Arisan Mendatang</h2>
            <a href="{{ route('arisan.index') }}" class="text-indigo-600 text-sm hover:underline">Lihat semua</a>
        </div>
        
        <div class="space-y-4">
            <div class="flex items-start p-4 border border-gray-200 rounded-lg hover:border-indigo-300 transition-all">
                <div class="bg-indigo-100 text-indigo-800 p-2 rounded-lg">
                    <div class="text-center font-bold text-lg">15</div>
                    <div class="text-center text-xs">AGU</div>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="font-medium">Arisan Bulanan Keluarga</h3>
                    <p class="text-sm text-gray-500 mt-1">Rumah Pak Budi, Jl. Mawar No. 10</p>
                    <div class="flex items-center mt-2 text-sm text-gray-500">
                        <i class="far fa-clock mr-2"></i>
                        <span>10:00 - 12:00 WIB</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full text-xs">20 Anggota</span>
                </div>
            </div>
            
            <div class="flex items-start p-4 border border-gray-200 rounded-lg hover:border-indigo-300 transition-all">
                <div class="bg-blue-100 text-blue-800 p-2 rounded-lg">
                    <div class="text-center font-bold text-lg">22</div>
                    <div class="text-center text-xs">AGU</div>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="font-medium">Arisan RT 05</h3>
                    <p class="text-sm text-gray-500 mt-1">Balai RT 05, Jl. Melati No. 5</p>
                    <div class="flex items-center mt-2 text-sm text-gray-500">
                        <i class="far fa-clock mr-2"></i>
                        <span>14:00 - 16:00 WIB</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">15 Anggota</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection