{{-- resources/views/portfolio/about.blade.php --}}
@extends('layouts.app')

@section('title', 'About - Portfolio')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-5xl font-bold text-center text-gray-900 mb-16 text-shadow">Tentang Saya</h1>

    <div class="glass-strong rounded-3xl p-10">
        <div class="flex flex-col md:flex-row gap-10 items-center mb-10">
            <img src="https://ui-avatars.com/api/?name=Danz&size=200&background=667eea&color=fff"
                 alt="Profile"
                 class="w-52 h-52 rounded-full object-cover ring-8 ring-white/50 shadow-xl">
            <div>
                <h2 class="text-3xl font-bold mb-4 text-gray-900">Hai! Saya Danz</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Saya adalah seorang Full Stack Developer dengan passion dalam mengembangkan aplikasi web modern.
                    Saya memiliki pengalaman dalam Laravel, PHP, JavaScript, dan berbagai teknologi web lainnya.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Saya senang belajar teknologi baru dan selalu mencari tantangan untuk meningkatkan skill saya.
                </p>
            </div>
        </div>

        <div class="mt-10 pt-10 border-t border-gray-200">
            <h3 class="text-2xl font-bold mb-8 text-gray-900">Skills</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">Laravel</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">PHP</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">JavaScript</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">MySQL</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">Tailwind CSS</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">Vue.js</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">Git</div>
                <div class="glass glass-card p-5 rounded-2xl text-center text-gray-800 font-semibold">API Development</div>
            </div>
        </div>
    </div>
</div>
@endsection
