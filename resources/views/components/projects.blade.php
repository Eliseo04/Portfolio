@props(['projects'])

<section id="projects" class="section-projects" aria-label="Project">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Karya Terbaik</span>
            <h2 class="section-title">Projects</h2>
        </div>

        <div class="row g-4">
            @foreach ($projects as $project)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="project-card">
                        <div class="project-image-wrap">
                            <img src="{{ asset($project['image']) }}"
                                 alt="Tampilan project {{ $project['name'] }}"
                                 class="project-image"
                                 loading="lazy"
                                 onerror="this.src='https://placehold.co/600x400/111827/38BDF8?text={{ urlencode($project['name']) }}'">
                            <div class="project-overlay">
                                <div class="project-overlay-actions" >
                                    <a href="{{ $project['github'] }}" target= "_blank" class="project-icon-btn" aria-label="Lihat kode {{ $project['name'] }} di Github">
                                        <i class="bi bi-github"></i>
                                    </a>
                                    
                                    
                                </div>
                            </div>
                        </div>

                        <div class="project-body">
                            <h3 class="project-name">{{ $project['name'] }}</h3>
                            <div class="project-tech-list">
                                @foreach ($project['technologies'] as $tech)
                                    <span class="tech-badge">{{ $tech }}</span>
                                @endforeach
                            </div>
                            <p class="project-desc">{{ $project['description'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Detail Modal --}}
                <div class="modal fade" id="projectModal{{ $loop->index }}" tabindex="-1" aria-labelledby="projectModalLabel{{ $loop->index }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="projectModalLabel{{ $loop->index }}">{{ $project['name'] }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <img src="{{ asset($project['image']) }}" class="img-fluid rounded mb-3" alt="{{ $project['name'] }}"
                                     onerror="this.src='https://placehold.co/600x400/111827/38BDF8?text={{ urlencode($project['name']) }}'">
                                <p>{{ $project['description'] }}</p>
                                <div class="project-tech-list mb-2">
                                    @foreach ($project['technologies'] as $tech)
                                        <span class="tech-badge">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ $project['github'] }}" target= "_blank" class="btn btn-hero-outline btn-sm"><i class="bi bi-github"></i> Github</a>
                               
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
