{{-- resources/views/portfolio/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
<!-- Hero Section -->
<div class="py-24 px-6">
    <div class="max-w-5xl mx-auto text-center">
        <h1 class="text-7xl font-bold mb-6 text-gray-900 text-shadow leading-tight">
            Halo, Saya <span class="bg-gradient-to-r from-orange-400 to-pink-400 bg-clip-text text-transparent">Danz</span>
        </h1>
        <p class="text-2xl mb-10 text-gray-700 text-shadow">Full Stack Developer | Laravel Enthusiast</p>
        <a href="{{ route('contact') }}" class="glass inline-block px-10 py-4 rounded-full font-semibold text-gray-900 hover:bg-white/60 transition text-shadow">
            Hubungi Saya
        </a>
    </div>
</div>

<!-- Projects Section -->
<div class="max-w-6xl mx-auto px-6 py-16">
    <h2 class="text-4xl font-bold text-center text-gray-900 mb-16 text-shadow">Proyek Saya</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $project)
        <div class="glass glass-card rounded-3xl overflow-hidden">
            @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-56 object-cover">
            @else
            <div class="w-full h-56 bg-gradient-to-br from-blue-200 via-purple-200 to-pink-200 flex items-center justify-center">
                <i class="fas fa-image text-6xl text-white/40"></i>
            </div>
            @endif

            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-gray-900">{{ $project->title }}</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($project->description, 100) }}</p>

                @if($project->technologies)
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach($project->technologies as $tech)
                    <span class="glass px-3 py-1 rounded-full text-gray-700 text-xs font-medium">{{ $tech }}</span>
                    @endforeach
                </div>
                @endif

                <div class="flex gap-4 pt-3 border-t border-gray-200">
                    @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="text-gray-700 hover:text-gray-900 transition font-medium text-sm">
                        <i class="fas fa-external-link-alt mr-1"></i> Demo
                    </a>
                    @endif
                    @if($project->github)
                    <a href="{{ $project->github }}" target="_blank" class="text-gray-700 hover:text-gray-900 transition font-medium text-sm">
                        <i class="fab fa-github mr-1"></i> GitHub
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="glass-strong rounded-3xl p-16 text-center">
                <i class="fas fa-folder-open text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg">Belum ada proyek yang ditampilkan.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
