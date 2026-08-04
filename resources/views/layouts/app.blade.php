<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">

    {{-- ==================== SEO META ==================== --}}
    <title>@yield('title', 'Moh. Eka Ardiansyah | Web & Laravel Developer Portfolio')</title>
    <meta name="description" content="@yield('description', 'Portfolio resmi Moh. Eka Ardiansyah, Web Developer & Laravel Developer. Berpengalaman membangun sistem informasi, e-commerce, WhatsApp Blast API, dan sistem QR Code Ordering.')">
    <meta name="keywords" content="Moh Eka Ardiansyah, Web Developer, Laravel Developer, Backend Developer, Portfolio, Universitas Wiraraja, Full Stack Developer">
    <meta name="author" content="Moh. Eka Ardiansyah">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- ==================== OPEN GRAPH ==================== --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Moh. Eka Ardiansyah | Web & Laravel Developer Portfolio')">
    <meta property="og:description" content="@yield('description', 'Portfolio resmi Moh. Eka Ardiansyah, Web Developer & Laravel Developer.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Moh. Eka Ardiansyah Portfolio">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:locale" content="id_ID">

    {{-- ==================== TWITTER CARD ==================== --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Moh. Eka Ardiansyah | Web & Laravel Developer Portfolio')">
    <meta name="twitter:description" content="@yield('description', 'Portfolio resmi Moh. Eka Ardiansyah, Web Developer & Laravel Developer.')">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    {{-- ==================== FAVICON ==================== --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    {{-- ==================== FONTS ==================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- ==================== AOS ANIMATION CSS ==================== --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    {{-- ==================== BOOTSTRAP ICONS ==================== --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    {{-- ==================== VITE ASSETS ==================== --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>
    <div id="particles-js"></div>

    {{-- Skip to content for accessibility --}}
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    @include('partials.navbar')

    <main id="main-content">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @include('partials.footer')

    <button id="backToTop" class="back-to-top" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    @stack('scripts')
    
    {{-- Particles.js & Interactive Effects --}}
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.2/dist/vanilla-tilt.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Particles Background
            if (typeof tsParticles !== 'undefined') {
                tsParticles.load('particles-js', {
                    fpsLimit: 60,
                    particles: {
                        number: { value: 80, density: { enable: true, area: 800 } },
                        color: { value: ['#3B82F6', '#06B6D4', '#8B5CF6'] },
                        shape: { type: 'circle' },
                        opacity: { value: 0.3, random: true },
                        size: { value: { min: 1, max: 3 } },
                        move: { 
                            enable: true, 
                            speed: 1, 
                            direction: 'none', 
                            random: true, 
                            straight: false, 
                            outModes: { default: 'out' } 
                        },
                    },
                    interactivity: {
                        events: { 
                            onHover: { enable: true, mode: 'repulse' }, 
                            onClick: { enable: true, mode: 'push' },
                            resize: true 
                        },
                        modes: { 
                            repulse: { distance: 100, duration: 0.4 },
                            push: { quantity: 4 }
                        }
                    },
                    detectRetina: true,
                });
            }

            // Magnetic Effect for Buttons
            document.querySelectorAll('.magnetic').forEach(el => {
                const strength = 20;
                el.addEventListener('mousemove', (e) => {
                    const rect = el.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;
                    el.style.transform = `translate(${x / strength}px, ${y / strength}px)`;
                });
                el.addEventListener('mouseleave', () => {
                    el.style.transform = '';
                });
            });

            // 3D Tilt Effect on Cards
            if (typeof VanillaTilt !== 'undefined') {
                VanillaTilt.init(document.querySelectorAll('.glass-card'), {
                    max: 8,
                    speed: 400,
                    glare: true,
                    "max-glare": 0.2,
                });
            }
        });
    </script>
</body>
</html>
