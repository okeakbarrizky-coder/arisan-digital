<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-indigo-700 text-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold flex items-center">
                <i class="fas fa-users mr-2"></i>
                Sistem Arisan
            </a>
            
            <div class="flex items-center space-x-4">
                <!-- Menu navigasi -->
                <div class="hidden md:flex space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:bg-indigo-600 px-3 py-1 rounded transition">
                        Dashboard
                    </a>
                    <a href="{{ route('arisan.index') }}" class="hover:bg-indigo-600 px-3 py-1 rounded transition">
                        Arisan
                    </a>
                    <a href="{{ route('bayar_arisan.index') }}" class="hover:bg-indigo-600 px-3 py-1 rounded transition">
                        Pembayaran
                    </a>
                    <a href="{{ route('pemenang_arisan.index') }}" class="hover:bg-indigo-600 px-3 py-1 rounded transition">
                        Pemenang
                    </a>
                    <a href="{{ route('riwayat.index') }}" class="hover:bg-indigo-600 px-3 py-1 rounded transition">
                        Riwayat
                    </a>
                </div>
                
                <!-- Container untuk notifikasi dan user -->
                <div class="flex items-center space-x-3">
                    <!-- Tombol Notifikasi -->
                    <div class="relative">
                        <button id="notification-button" class="p-1 rounded-full text-white hover:text-gray-200 focus:outline-none relative">
                            <span class="sr-only">View notifications</span>
                            <i class="fas fa-bell text-lg"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg py-1 z-50">
                            <div class="px-4 py-2 border-b">
                                <p class="text-sm font-medium text-gray-700">Notifikasi</p>
                            </div>
                            <div class="max-h-60 overflow-y-auto">
                                @forelse(auth()->user()->notifications as $notification)
                                    <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <div class="flex justify-between">
                                            <div>
                                                <p>{{ $notification->data['message'] ?? 'Notifikasi' }}</p>
                                                <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                            @if($notification->unread())
                                                <span class="bg-blue-500 w-3 h-3 rounded-full self-center"></span>
                                            @endif
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-2 text-sm text-gray-500">Tidak ada notifikasi</div>
                                @endforelse
                            </div>
                            <div class="px-4 py-2 border-t">
                                <a href="{{ route('notifications.markAsRead') }}" class="text-xs text-blue-600">Tandai sudah dibaca</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dropdown user -->
                    <div class="relative">
                        <button id="user-menu" class="flex items-center space-x-2 focus:outline-none">
                            <div class="bg-indigo-500 w-8 h-8 rounded-full flex items-center justify-center">
                                <i class="fas fa-user"></i>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                            <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i> Profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div class="md:hidden bg-indigo-600 p-2">
        <div class="flex justify-around">
            <a href="{{ route('dashboard') }}" class="text-white p-2">
                <i class="fas fa-home"></i>
            </a>
            <a href="{{ route('arisan.index') }}" class="text-white p-2">
                <i class="fas fa-users"></i>
            </a>
            <a href="{{ route('bayar_arisan.index') }}" class="text-white p-2">
                <i class="fas fa-money-bill"></i>
            </a>
            <a href="{{ route('pemenang_arisan.index') }}" class="text-white p-2">
                <i class="fas fa-trophy"></i>
            </a>
            <a href="{{ route('riwayat.index') }}" class="text-white p-2">
                <i class="fas fa-history"></i>
            </a>
        </div>
    </div>

    <!-- Konten Utama -->
    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Sistem Arisan. All rights reserved.</p>
        </div>
    </footer>

    <!-- Script untuk dropdown -->
    <script>
        // User dropdown
        document.getElementById('user-menu').addEventListener('click', function() {
            const dropdown = document.getElementById('user-dropdown');
            dropdown.classList.toggle('hidden');
        });

        // Notification dropdown
        document.getElementById('notification-button').addEventListener('click', function() {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            // User dropdown
            const userMenu = document.getElementById('user-menu');
            const userDropdown = document.getElementById('user-dropdown');
            if (!userMenu.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.classList.add('hidden');
            }
            
            // Notification dropdown
            const notificationButton = document.getElementById('notification-button');
            const notificationDropdown = document.getElementById('notification-dropdown');
            if (!notificationButton.contains(event.target) && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>