@props(['certificates'])

<section id="certificates" class="section-certificates" aria-label="Sertifikat">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Pencapaian</span>
            <h2 class="section-title">Certificates</h2>
        </div>

        <div class="row g-4">
            @foreach ($certificates as $cert)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="glass-card certificate-card">
                        <div class="certificate-icon"><i class="bi {{ $cert['icon'] }}"></i></div>
                        <h3 class="certificate-name">{{ $cert['name'] }}</h3>
                        <p class="certificate-issuer">{{ $cert['issuer'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
