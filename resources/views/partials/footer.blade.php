<footer class="border-t border-white/10 mt-24">
    <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-8 text-sm text-neutral-400">
        <div>
            <p class="text-lg font-extrabold text-white mb-2">Sound<span class="text-[--color-accent]">Wave</span></p>
            <p>Sound & musical entertainment for every moment.</p>
        </div>
        <div>
            <p class="font-semibold text-white mb-2">Explore</p>
            <ul class="space-y-1">
                <li><a href="{{ route('services') }}" class="hover:text-[--color-accent]">Services</a></li>
                <li><a href="{{ route('events') }}" class="hover:text-[--color-accent]">Events</a></li>
                <li><a href="{{ route('artists') }}" class="hover:text-[--color-accent]">Artists</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white mb-2">Contact</p>
            <p>info@icy-entertainment.com</p>
            <p>+234 000 000 0000</p>
        </div>
    </div>
    <div class="text-center text-xs text-neutral-600 pb-6">© {{ date('Y') }} SoundWave. All rights reserved.</div>
</footer>