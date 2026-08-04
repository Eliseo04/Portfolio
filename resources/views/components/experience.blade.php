@props(['experiences'])

<section id="experience" class="section-experience" aria-label="Pengalaman">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Perjalanan Karir</span>
            <h2 class="section-title">Pengalaman</h2>
        </div>

        <div class="timeline">
            @foreach ($experiences as $exp)
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="timeline-marker"><i class="bi {{ $exp['icon'] }}"></i></div>
                    <div class="glass-card timeline-card">
                        <span class="timeline-period">{{ $exp['period'] }}</span>
                        <h3 class="timeline-title">{{ $exp['position'] }}</h3>
                        <h4 class="timeline-subtitle">{{ $exp['company'] }}</h4>
                        <p class="timeline-desc">{{ $exp['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
