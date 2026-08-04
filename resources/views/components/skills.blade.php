@props(['skills'])

<section id="skills" class="section-skills" aria-label="Skill">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Kemampuan</span>
            <h2 class="section-title">Skills &amp; Technology</h2>
        </div>

        <div class="row g-4">
            @foreach ($skills as $skill)
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 100 }}">
                    <div class="glass-card skill-card">
                        <div class="skill-icon"><i class="bi {{ $skill['icon'] }}"></i></div>
                        <h3 class="skill-name">{{ $skill['name'] }}</h3>
                        <div class="skill-progress" role="progressbar"
                             aria-valuenow="{{ $skill['level'] }}" aria-valuemin="0" aria-valuemax="100"
                             aria-label="Level {{ $skill['name'] }}">
                            <div class="skill-progress-bar" data-level="{{ $skill['level'] }}"></div>
                        </div>
                        <span class="skill-level">{{ $skill['level'] }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
