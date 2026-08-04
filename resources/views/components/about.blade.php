@props(['profile', 'stats'])

<section id="about" class="section-about" aria-label="Tentang Saya">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Tentang Saya</span>
            <h2 class="section-title">Mengenal Saya Lebih Dekat</h2>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="glass-card about-bio-card h-100" data-aos="fade-right">
                    <p class="about-paragraph">{{ $profile['about'] }}</p>

                    <div class="about-info-grid">
                        <div class="about-info-item">
                            <i class="bi bi-person-badge"></i>
                            <div>
                                <span class="info-label">Nama</span>
                                <span class="info-value">{{ $profile['name'] }}</span>
                            </div>
                        </div>
                        <div class="about-info-item">
                            <i class="bi bi-envelope-at"></i>
                            <div>
                                <span class="info-label">Email</span>
                                <span class="info-value">{{ $profile['email'] }}</span>
                            </div>
                        </div>
                        <div class="about-info-item">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <span class="info-label">No HP</span>
                                <span class="info-value">{{ $profile['phone'] }}</span>
                            </div>
                        </div>
                        <div class="about-info-item">
                            <i class="bi bi-mortarboard"></i>
                            <div>
                                <span class="info-label">Pendidikan</span>
                                <span class="info-value">{{ $profile['education'] }}</span>
                            </div>
                        </div>
                        <div class="about-info-item about-info-item-full">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <span class="info-label">Alamat</span>
                                <span class="info-value">{{ $profile['address'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="row g-4 h-100">
                    @foreach ($stats as $stat)
                        <div class="col-6" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="glass-card stat-card h-100">
                                <span class="stat-number" data-count="{{ $stat['value'] }}">0</span><span class="stat-suffix">{{ $stat['suffix'] }}</span>
                                <p class="stat-label">{{ $stat['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
