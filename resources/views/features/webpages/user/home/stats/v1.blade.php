@if(!empty($statsData))
<section id="stats-section" class="bg-primary py-14 md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="grid grid-cols-2 gap-8 text-center md:grid-cols-4">
            @foreach($statsData as $stat)
            @php
                preg_match('/^(\d+)(.*)$/', $stat['value'], $matches);
                $numericValue = $matches[1] ?? null;
                $suffix = $matches[2] ?? '';
            @endphp
            <div>
                @if($numericValue)
                    <p class="text-3xl font-bold text-primary-foreground md:text-4xl" data-count="{{ $numericValue }}" data-suffix="{{ $suffix }}">0{{ $suffix }}</p>
                @else
                    <p class="text-3xl font-bold text-primary-foreground md:text-4xl">{{ $stat['value'] }}</p>
                @endif
                <p class="mt-1 text-sm text-primary-foreground/80">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </x-container>
</section>

<script>
(function() {
    let started = false;
    const section = document.getElementById('stats-section');
    if (!section) return;

    const observer = new IntersectionObserver(function(entries) {
        if (entries[0].isIntersecting && !started) {
            started = true;
            section.querySelectorAll('[data-count]').forEach(function(el) {
                const target = parseInt(el.dataset.count);
                const suffix = el.dataset.suffix || '';
                const duration = 2000;
                const steps = 60;
                const increment = target / steps;
                let current = 0;
                const interval = setInterval(function() {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(interval);
                    }
                    el.textContent = Math.floor(current) + suffix;
                }, duration / steps);
            });
        }
    }, { threshold: 0.3 });

    observer.observe(section);
})();
</script>
@endif
