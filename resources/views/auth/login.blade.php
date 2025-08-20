@extends('layouts.guest')

@section('content')
<div class="space-y-6">
    <h2 class="text-xl font-bold text-center">Masuk ke Akun Anda</h2>
    
    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-4">
            <div>
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" required autofocus
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-gray-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" 
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="remember" class="ml-2 text-gray-700">Ingat saya</label>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg font-medium transition">
                Masuk
            </button>
        </div>
    </form>

    <div class="text-center text-sm mt-4">
        Belum punya akun? 
        <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">
            Daftar sekarang
        </a>
    </div>
</div>
@endsection