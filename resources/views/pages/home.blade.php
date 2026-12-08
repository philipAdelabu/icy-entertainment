@extends('layouts.app')

@section('title', 'SoundWave | Feel the Music')

@section('content')

{{-- Hero --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    {{-- Background Image with Gradient Overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=2070&auto=format&fit=crop" 
             class="w-full h-full object-cover opacity-40 scale-105 animate-[pulse_10s_ease-in-out_infinite_alternate]" 
             alt="Concert Background">
        <div class="absolute inset-0 bg-gradient-to-b from-neutral-950/80 via-neutral-950/60 to-neutral-950"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-purple-900/30 to-transparent mix-blend-overlay"></div>
    </div>

    {{-- Floating Decorative Orbs --}}
    <div class="absolute top-1/4 left-10 w-32 h-32 bg-[--color-accent]/20 rounded-full blur-2xl animate-float"></div>
    <div class="absolute bottom-1/4 right-10 w-48 h-48 bg-purple-600/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>

    <div class="relative z-10 text-center px-6 max-w-4xl mx-auto mt-20">
        <p class="text-[--color-accent] uppercase tracking-widest text-sm mb-4 font-semibold animate-[fade-in_1s_ease-out]">
            Sound & Musical Entertainment
        </p>
        <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight leading-tight mb-6 drop-shadow-2xl">
            Feel the <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Music</span>.<br>Live the Moment.
        </h1>
        <p class="text-neutral-300 text-lg md:text-xl mb-10 max-w-2xl mx-auto drop-shadow-lg">
            World-class sound, unforgettable events, and the artists that make them happen.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('events') }}" class="px-8 py-4 rounded-full bg-[--color-accent] hover:bg-[--color-accent-hover] font-bold transition duration-300 glow animate-pulse-glow">
                Explore Events
            </a>
            <a href="{{ route('services') }}" class="px-8 py-4 rounded-full glass hover:bg-white/10 font-bold transition duration-300">
                Our Services
            </a>
        </div>
    </div>
</section>

{{-- Ticker --}}
<div class="border-y border-white/10 bg-[--color-surface] py-4 overflow-hidden flex whitespace-nowrap">
    <div class="animate-marquee flex gap-8 items-center text-sm font-bold uppercase tracking-widest text-neutral-400">
        <span>Live Sound Engineering</span> <span class="text-[--color-accent]">•</span>
        <span>Studio Recording</span> <span class="text-[--color-accent]">•</span>
        <span>DJ Equipment Rental</span> <span class="text-[--color-accent]">•</span>
        <span>Event Production</span> <span class="text-[--color-accent]">•</span>
        <span>Artist Management</span> <span class="text-[--color-accent]">•</span>
        <span>Live Sound Engineering</span> <span class="text-[--color-accent]">•</span>
        <span>Studio Recording</span> <span class="text-[--color-accent]">•</span>
        <span>DJ Equipment Rental</span> <span class="text-[--color-accent]">•</span>
        <span>Event Production</span> <span class="text-[--color-accent]">•</span>
        <span>Artist Management</span> <span class="text-[--color-accent]">•</span>
    </div>
</div>

{{-- Services Preview --}}
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="flex items-end justify-between mb-12">
        <div>
            <p class="text-[--color-accent] uppercase tracking-widest text-xs mb-2">What We Do</p>
            <h2 class="text-4xl font-extrabold">Our Services</h2>
        </div>
        <a href="{{ route('services') }}" class="text-sm text-neutral-400 hover:text-[--color-accent]">View all →</a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        @foreach($services as $service)
        <div class="glass rounded-2xl p-8 hover:border-[--color-accent]/50 transition">
            <div class="w-12 h-12 rounded-xl bg-[--color-accent]/20 flex items-center justify-center mb-6">
                <svg class="w-6 h-6 text-[--color-accent]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-3">{{ $service->title }}</h3>
            <p class="text-neutral-400 text-sm leading-relaxed">{{ Str::limit($service->description, 100) }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- Upcoming Events --}}
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="flex items-end justify-between mb-12">
        <div>
            <p class="text-[--color-accent] uppercase tracking-widest text-xs mb-2">What's On</p>
            <h2 class="text-4xl font-extrabold">Upcoming Events</h2>
        </div>
        <a href="{{ route('events') }}" class="text-sm text-neutral-400 hover:text-[--color-accent]">View all →</a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($events as $event)
        <<div x-data="{ shown: false }"  x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
     class="glass rounded-2xl overflow-hidden group flex flex-col transition-all duration-700 ease-out">
            <div class="h-48 bg-gradient-to-br from-purple-600/30 to-neutral-800 relative">
                <img src="{{ $event->cover_image ? Storage::url($event->cover_image) : 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=1000&auto=format&fit=crop' }}" 
     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <div class="p-6">
                <p class="text-xs text-[--color-accent] font-semibold mb-2">{{ $event->starts_at->format('M d, Y') }}</p>
                <h3 class="text-lg font-bold mb-2">{{ $event->title }}</h3>
                <p class="text-sm text-neutral-400">{{ $event->venue }}</p>
            </div>
        </div>
        @empty
        <p class="text-neutral-500 col-span-3">No events scheduled yet. Check back soon!</p>
        @endforelse
    </div>
</section>

{{-- Artists --}}
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="mb-12">
        <p class="text-[--color-accent] uppercase tracking-widest text-xs mb-2">The Talent</p>
        <h2 class="text-4xl font-extrabold">Featured Artists</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($artists as $artist)
           <div x-data="{ shown: false }" x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
           class="group cursor-pointer transition-all duration-700 ease-out">
            <div class="aspect-square rounded-full bg-gradient-to-br from-purple-600/40 to-neutral-800 mb-4 overflow-hidden">
                <img src="{{ $artist->photo ? Storage::url($artist->photo) : 'https://images.unsplash.com/photo-1516280440502-8728c4a119c5?q=80&w=500&auto=format&fit=crop' }}" 
     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <h3 class="font-bold">{{ $artist->name }}</h3>
            <p class="text-sm text-neutral-500">{{ $artist->genre }}</p>
        </div>
        @endforeach
    </div>
</section>

@endsection