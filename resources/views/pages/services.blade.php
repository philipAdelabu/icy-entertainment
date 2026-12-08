@extends('layouts.app')

@section('title', 'Our Services | SoundWave')

@section('content')

{{-- Page Hero --}}
<section class="relative pt-40 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-purple-900/20 to-neutral-950"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6">
        <p class="text-[--color-accent] uppercase tracking-widest text-sm mb-4 font-semibold">What We Offer</p>
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6">
            Premium Sound <span class="text-[--color-accent]">Services</span>
        </h1>
        <p class="text-neutral-300 text-lg max-w-2xl">
            From studio recording to live event production, we provide end-to-end audio solutions tailored to your needs.
        </p>
    </div>
</section>

{{-- Services Grid --}}
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($services as $loop_index => $service)
        <div x-data="{ shown: false }" 
            x-intersect.once="shown = true"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
            class="glass rounded-2xl p-8 hover:border-[--color-accent]/50 transition-all duration-700 ease-out group">
            
            <div class="w-12 h-12 rounded-xl bg-[--color-accent]/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition duration-300">
                <svg class="w-6 h-6 text-[--color-accent]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 group-hover:text-[--color-accent] transition">{{ $service->title }}</h3>
            <p class="text-neutral-400 text-sm leading-relaxed">{{ Str::limit($service->description, 100) }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA Section --}}
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="glass rounded-3xl p-12 md:p-16 text-center relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-purple-600/20 rounded-full blur-3xl"></div>
        <h2 class="text-3xl md:text-4xl font-extrabold mb-4 relative z-10">Ready to Elevate Your Sound?</h2>
        <p class="text-neutral-400 mb-8 max-w-xl mx-auto relative z-10">Let's discuss your project and craft the perfect audio experience together.</p>
        <a href="#" class="inline-block px-8 py-3 rounded-full bg-[--color-accent] hover:bg-[--color-accent-hover] font-semibold transition glow relative z-10">
            Get in Touch
        </a>
    </div>
</section>

@endsection