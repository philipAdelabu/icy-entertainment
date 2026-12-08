@extends('layouts.app')

@section('title', 'Artists | SoundWave')

@section('content')

{{-- Page Hero --}}
<section class="relative pt-40 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-purple-900/20 to-neutral-950"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6">
        <p class="text-[--color-accent] uppercase tracking-widest text-sm mb-4 font-semibold">The Talent</p>
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6">
            Our <span class="text-[--color-accent]">Artists</span>
        </h1>
        <p class="text-neutral-300 text-lg max-w-2xl">
            Meet the voices and creators behind the sound. A collective of passionate musicians and performers.
        </p>
    </div>
</section>

{{-- Artists Grid --}}
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
        @forelse($artists as $artist)
        <div x-data="{ shown: false }" 
     x-intersect.once="shown = true"
     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
     class="group cursor-pointer transition-all duration-700 ease-out">
            {{-- Photo --}}
            <div class="aspect-square rounded-full bg-gradient-to-br from-purple-600/40 to-neutral-800 mb-5 overflow-hidden relative">
                @if($artist->photo)
                    <img src="{{ Storage::url($artist->photo) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                @endif
                
                {{-- Hover Overlay --}}
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                    <div class="w-12 h-12 rounded-full bg-[--color-accent] flex items-center justify-center glow transform scale-75 group-hover:scale-100 transition duration-300">
                        <svg class="w-5 h-5 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Info --}}
            <div class="text-center">
                <h3 class="text-lg font-bold group-hover:text-[--color-accent] transition">{{ $artist->name }}</h3>
                <p class="text-sm text-neutral-500">{{ $artist->genre ?? 'Artist' }}</p>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-20">
            <p class="text-neutral-500 text-lg">Artist profiles coming soon.</p>
        </div>
        @endforelse
    </div>
</section>

{{-- Join CTA --}}
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="glass rounded-3xl p-12 md:p-16 text-center relative overflow-hidden">
        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-purple-600/20 rounded-full blur-3xl"></div>
        <h2 class="text-3xl md:text-4xl font-extrabold mb-4 relative z-10">Want to Perform With Us?</h2>
        <p class="text-neutral-400 mb-8 max-w-xl mx-auto relative z-10">We're always looking for fresh talent. Drop us a demo and let's make some noise.</p>
        <a href="#" class="inline-block px-8 py-3 rounded-full bg-[--color-accent] hover:bg-[--color-accent-hover] font-semibold transition glow relative z-10">
            Submit Your Demo
        </a>
    </div>
</section>

@endsection