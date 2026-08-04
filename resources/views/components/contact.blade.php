@props(['profile'])

<section id="contact" class="section-contact" aria-label="Kontak">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Mari Terhubung</span>
            <h2 class="section-title">Contact Me</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="glass-card contact-info-card h-100" data-aos="fade-right">
                    <h3 class="contact-info-title">Informasi Kontak</h3>

                    <div class="contact-info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <span class="info-label">Email</span>
                            <a href="mailto:{{ $profile['email'] }}" class="info-value">{{ $profile['email'] }}</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <span class="info-label">No HP / WhatsApp</span>
                            <a href="https://wa.me/{{ $profile['phone_wa'] }}" target="_blank" rel="noopener noreferrer" class="info-value">{{ $profile['phone'] }}</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <span class="info-label">Lokasi</span>
                            <span class="info-value">{{ $profile['address'] }}</span>
                        </div>
                    </div>

                    <div class="contact-socials">
                        <a href="{{ $profile['socials']['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="Github"><i class="bi bi-github"></i></a>
                        <a href="{{ $profile['socials']['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="{{ $profile['socials']['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>

                    <div class="contact-map-wrap">
                        <iframe
                            src="https://www.google.com/maps?q=Sumenep,Jawa+Timur&output=embed"
                            width="100%" height="220" style="border:0;" allowfullscreen loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Sumenep, Jawa Timur">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="glass-card contact-form-card h-100" data-aos="fade-left">
                    @if (session('contact_success'))
                        <div class="alert-success-custom" role="alert">
                            <i class="bi bi-check-circle-fill"></i> {{ session('contact_success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label-custom">Nama</label>
                                <input type="text" class="form-control-custom @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required aria-required="true">
                                @error('name')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label-custom">Email</label>
                                <input type="email" class="form-control-custom @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required aria-required="true">
                                @error('email')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label-custom">Subject</label>
                                <input type="text" class="form-control-custom @error('subject') is-invalid @enderror"
                                       id="subject" name="subject" value="{{ old('subject') }}" required aria-required="true">
                                @error('subject')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label-custom">Pesan</label>
                                <textarea class="form-control-custom @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="5" required aria-required="true">{{ old('message') }}</textarea>
                                @error('message')<span class="invalid-feedback-custom">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-hero-primary btn-ripple w-100 w-md-auto">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
