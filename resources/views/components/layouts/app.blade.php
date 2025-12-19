<?php>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio Saya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800">Portfolio</a>
                <div class="space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-600 hover:text-gray-900">About</a>
                    <a href="{{ route('contact') }}" class="text-gray-600 hover:text-gray-900">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>&copy; 2024 Portfolio. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

<?php
// ============================================
// VIEW: resources/views/portfolio/index.blade.php
// ============================================
?>
@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-20">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Halo, Saya [Nama Anda]</h1>
        <p class="text-xl mb-8">Full Stack Developer | Laravel Enthusiast</p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
            Hubungi Saya
        </a>
    </div>
</div>

<!-- Projects Section -->
<div class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Proyek Saya</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($projects as $project)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
            @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <i class="fas fa-image text-4xl text-gray-400"></i>
            </div>
            @endif

            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">{{ $project->title }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($project->description, 100) }}</p>

                @if($project->technologies)
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($project->technologies as $tech)
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $tech }}</span>
                    @endforeach
                </div>
                @endif

                <div class="flex gap-4">
                    @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-external-link-alt"></i> Demo
                    </a>
                    @endif
                    @if($project->github)
                    <a href="{{ $project->github }}" target="_blank" class="text-gray-600 hover:text-gray-800">
                        <i class="fab fa-github"></i> GitHub
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-500 py-12">
            <p>Belum ada proyek yang ditampilkan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
