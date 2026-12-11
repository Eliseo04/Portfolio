@props(['profile'])

<section id="home" class="section-hero" aria-label="Hero">
    <div class="hero-bg-glow hero-bg-glow-1"></div>
    <div class="hero-bg-glow hero-bg-glow-2"></div>
    <div class="hero-grid-overlay"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 order-2 order-lg-1">
                <p class="hero-greeting" data-aos="fade-up">{{ $profile['greeting'] }}</p>

                <h1 class="hero-name" data-aos="fade-up" data-aos-delay="100">
                    {{ $profile['name'] }}
                </h1>

                <h2 class="hero-typed" data-aos="fade-up" data-aos-delay="200">
                    <span id="typedRoles" data-roles='@json($profile['roles'])'></span><span
                        class="typed-cursor">|</span>
                </h2>

                <p class="hero-desc" data-aos="fade-up" data-aos-delay="300">
                    {{ $profile['tagline'] }}
                </p>

                <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ asset('files/CV-Moh-Eka-Ardiansyah.pdf') }}" target="_blank" rel="noopener noreferrer"
                        class="btn btn-hero-primary magnetic">
                        <i class="bi bi-eye"></i> View CV
                    </a>
                    <a href="#contact" class="btn btn-hero-outline">
                        <i class="bi bi-chat-dots"></i> Hubungi Saya
                    </a>
                    <a href="#projects" class="btn btn-hero-ghost">
                        Lihat Project <i class="bi bi-arrow-down-short"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5 order-1 order-lg-2 text-center">
                <div class="hero-photo-wrap" data-aos="zoom-in" data-aos-delay="150">
                    <div class="hero-photo-ring"></div>
                    <img src="{{ asset($profile['photo']) }}" alt="Foto profil {{ $profile['name'] }}"
                        class="hero-photo" width="360" height="360" loading="eager"
                        onerror="this.src='https://ui-avatars.com/api/?name=Eka+Ardiansyah&background=3B82F6&color=fff&size=360&bold=true'">
                </div>
            </div>
        </div>

        <a href="#about" class="scroll-indicator" aria-label="Scroll ke bawah">
            <span></span>
        </a>
    </div>
</section>
