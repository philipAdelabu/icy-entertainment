@extends('layouts.app')

@section('title', 'Events | SoundWave')

@section('content')

{{-- Page Hero --}}
<section class="relative pt-40 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-purple-900/20 to-neutral-950"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6">
        <p class="text-[--color-accent] uppercase tracking-widest text-sm mb-4 font-semibold">What's On</p>
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6">
            Upcoming <span class="text-[--color-accent]">Events</span>
        </h1>
        <p class="text-neutral-300 text-lg max-w-2xl">
            Experience live music, workshops, and unforgettable nights. Find your next event below.
        </p>
    </div>
</section>

{{-- Events Grid --}}
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($events as $event)
         <div x-data="{ shown: false }"  x-intersect.once="shown = true"  :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
      class="glass rounded-2xl overflow-hidden group flex flex-col transition-all duration-700 ease-out">
            {{-- Cover Image --}}
            <div class="relative h-56 bg-gradient-to-br from-purple-600/30 to-neutral-800 overflow-hidden">
                 <img src="{{ $event->cover_image ? Storage::url($event->cover_image) : 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=1000&auto=format&fit=crop' }}" 
     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                
                {{-- Date Badge --}}
                <div class="absolute top-4 left-4 glass rounded-xl px-3 py-2 text-center">
                    <p class="text-xs uppercase text-[--color-accent] font-bold">{{ $event->starts_at->format('M') }}</p>
                    <p class="text-xl font-extrabold leading-none">{{ $event->starts_at->format('d') }}</p>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="text-xl font-bold mb-2 group-hover:text-[--color-accent] transition">{{ $event->title }}</h3>
                <p class="text-sm text-neutral-400 mb-4 line-clamp-2">{{ Str::limit($event->description, 120) }}</p>
                
                <div class="mt-auto space-y-2 text-sm text-neutral-400">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[--color-accent]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $event->venue ?? 'Venue TBA' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[--color-accent]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $event->starts_at->format('g:i A') }}</span>
                    </div>
                </div>

                <a href="#" class="mt-6 block text-center py-2 rounded-full border border-white/20 hover:border-[--color-accent] hover:text-[--color-accent] text-sm font-semibold transition">
                    Get Tickets
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-20">
            <p class="text-neutral-500 text-lg">No events scheduled yet. Check back soon!</p>
        </div>
        @endforelse
    </div>
</section>

@endsection