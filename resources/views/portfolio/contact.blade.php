{{-- resources/views/portfolio/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Contact - Portfolio')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-16">
    <h1 class="text-5xl font-bold text-center text-gray-900 mb-16 text-shadow">Hubungi Saya</h1>

    @if(session('success'))
    <div class="glass-strong rounded-2xl px-6 py-4 mb-8 border-2 border-green-500">
        <p class="text-green-700 font-semibold">{{ session('success') }}</p>
    </div>
    @endif

    <div class="glass-strong rounded-3xl p-10">
        <form action="{{ route('contact.send') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-gray-900 font-semibold mb-3">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="glass w-full px-5 py-4 rounded-2xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-400"
                       placeholder="Nama Anda"
                       required>
                @error('name')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-gray-900 font-semibold mb-3">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="glass w-full px-5 py-4 rounded-2xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-400"
                       placeholder="email@example.com"
                       required>
                @error('email')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label for="message" class="block text-gray-900 font-semibold mb-3">Pesan</label>
                <textarea id="message" name="message" rows="5"
                          class="glass w-full px-5 py-4 rounded-2xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-400"
                          placeholder="Tulis pesan Anda..."
                          required>{{ old('message') }}</textarea>
                @error('message')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="glass-strong w-full text-gray-900 py-4 rounded-2xl font-semibold hover:bg-white/70 transition">
                Kirim Pesan
            </button>
        </form>

        <div class="mt-10 pt-10 border-t border-gray-200">
            <h3 class="text-xl font-bold mb-6 text-gray-900">Informasi Kontak</h3>
            <div class="space-y-4">
                <p class="flex items-center gap-3 text-gray-700">
                    <i class="fas fa-envelope text-gray-900 w-5"></i>
                    danz@example.com
                </p>
                <p class="flex items-center gap-3 text-gray-700">
                    <i class="fab fa-github text-gray-900 w-5"></i>
                    github.com/danz
                </p>
                <p class="flex items-center gap-3 text-gray-700">
                    <i class="fab fa-linkedin text-gray-900 w-5"></i>
                    linkedin.com/in/danz
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
