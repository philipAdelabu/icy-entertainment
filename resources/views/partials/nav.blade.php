<nav x-data="{ open: false }" class="fixed top-0 inset-x-0 z-50 glass">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight">
            Icy<span class="text-[--color-accent]">-Entertainment</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-[--color-accent] transition">Home</a>
            <a href="{{ route('services') }}" class="hover:text-[--color-accent] transition">Services</a>
            <a href="{{ route('events') }}" class="hover:text-[--color-accent] transition">Events</a>
            <a href="{{ route('artists') }}" class="hover:text-[--color-accent] transition">Artists</a>
            <a href="#" class="px-4 py-2 rounded-full bg-[--color-accent] hover:bg-[--color-accent-hover] transition glow">
                Book Now
            </a>
        </div>

        <button @click="open = !open" class="md:hidden">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <div x-show="open" x-transition class="md:hidden px-6 pb-4 space-y-3">
        <a href="{{ route('home') }}" class="block">Home</a>
        <a href="{{ route('services') }}" class="block">Services</a>
        <a href="{{ route('events') }}" class="block">Events</a>
        <a href="{{ route('artists') }}" class="block">Artists</a>
    </div>
</nav>