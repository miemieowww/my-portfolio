@extends('app')

@section('title', 'Projects — AIN AMIRA')

@section('content')
<section id="projects" class="page-section">
    <div class="container">
        <p class="section-label">// MY PROJECTS</p>
        <h2 class="section-title">Featured Projects</h2>
        <p class="proj-sub">Click any project to view details.</p>

        <div class="proj-grid">
            <button type="button" class="proj-card is-featured" data-modal="modal-hr">
                <div class="proj-thumb">
                    <img src="{{ asset('HRproject/landing.png') }}" alt="HR-PriMS">
                </div>
                <div class="proj-card-title">HR-PriMS (Human Resources Prison Management System)</div>
            </button>

            <button type="button" class="proj-card" data-modal="modal-salon">
                <div class="proj-thumb">
                    <img src="{{ asset('HRproject/salon.png') }}" alt="Salon Management System">
                </div>
                <div class="proj-card-title">Salon Management System</div>
            </button>
        </div>
    </div>

    <dialog id="modal-hr" class="proj-dialog">
        <div class="proj-dialog-top">
            <button type="button" class="proj-close" aria-label="Close">&times;</button>
        </div>
        <div class="proj-dialog-grid">
            <div class="proj-media-col">
                <div class="proj-dialog-img">
                    <img src="{{ asset('HRproject/landing.png') }}" alt="HR-PriMS">
                </div>
                <h3 class="proj-under-title">HR-PriMS (Human Resources Prison Management System)</h3>
            </div>
            <div class="proj-details-col">
                <p class="proj-muted">A human resource management system developed for Jabatan Penjara Malaysia to streamline staff data entry, validation, and retrieval.</p>
                <p class="proj-muted proj-awards-line"><strong>Awards:</strong> Gold at PIEX (Best Project &amp; Best Booth), ICIIC, IRISE, iDRIVE, and VIC 2025; Bronze at CHIEF 24; GREEN NEXT recognition.</p>

                <div class="proj-tech-heading">Technologies Used</div>
                <div class="proj-tech-row">
                    <span class="proj-tech-chip">Laravel</span>
                    <span class="proj-tech-chip">PHP</span>
                    <span class="proj-tech-chip">MySQL</span>
                    <span class="proj-tech-chip">HTML</span>
                    <span class="proj-tech-chip">CSS</span>
                    <span class="proj-tech-chip">JavaScript</span>
                </div>

                <a
                    href="https://youtu.be/fL0TY32xCpo?si=WI0vgQvfWG5IIkjp"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="proj-yt-btn"
                >
                    &#127760; YouTube Demo
                </a>
            </div>
        </div>
    </dialog>

    <dialog id="modal-salon" class="proj-dialog">
        <div class="proj-dialog-top">
            <button type="button" class="proj-close" aria-label="Close">&times;</button>
        </div>
        <div class="proj-dialog-grid">
            <div class="proj-media-col">
                <div class="proj-dialog-img">
                    <img src="{{ asset('HRproject/salon2.png') }}" alt="Salon Management System">
                </div>
                <h3 class="proj-under-title">Salon Management System</h3>
            </div>
            <div class="proj-details-col">
                <p class="proj-muted">A console-based salon management and revenue analysis system that handles payment recording, booking/transaction tracking (RM), and financial reporting.</p>
                <p class="proj-muted proj-awards-line"><strong>Features:</strong> Lifetime and filtered revenue reporting (by year or month &amp; year), recent transaction status logs, and bank transfer payment recording with transaction ID verification.</p>

                <div class="proj-tech-heading">Technologies Used</div>
                <div class="proj-tech-row">
                    <span class="proj-tech-chip">C++</span>
                    <span class="proj-tech-chip">CLI</span>
                    <span class="proj-tech-chip">Revenue Analytics</span>
                    <span class="proj-tech-chip">Payment Tracking</span>
                    <span class="proj-tech-chip">Reporting</span>
                </div>
            </div>
        </div>
    </dialog>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var dialog = document.getElementById(btn.dataset.modal);
        if (dialog && typeof dialog.showModal === 'function') {
            dialog.showModal();
        }
    });
});

document.querySelectorAll('.proj-dialog').forEach(function (dialog) {
    var closeBtn = dialog.querySelector('.proj-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            dialog.close();
        });
    }
    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) {
            dialog.close();
        }
    });
});
</script>
@endpush