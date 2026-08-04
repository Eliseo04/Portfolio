@props(['educations'])

<section id="education" class="section-education" aria-label="Pendidikan">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Riwayat Akademik</span>
            <h2 class="section-title">Pendidikan</h2>
        </div>

        <div class="timeline">
            @foreach ($educations as $edu)
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="timeline-marker"><i class="bi {{ $edu['icon'] }}"></i></div>
                    <div class="glass-card timeline-card">
                        <span class="timeline-period">{{ $edu['period'] }}</span>
                        <h3 class="timeline-title">{{ $edu['institution'] }}</h3>
                        <h4 class="timeline-subtitle">{{ $edu['program'] }}</h4>
                        <p class="timeline-desc">{{ $edu['note'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
