@extends('app')

@section('title', 'Contact — AIN AMIRA')

@section('content')
<section id="contact" class="page-section">
    <div class="container">
        <div class="contact-header">
            <div class="section-label">// CONTACT</div>
            <h2 class="section-title">Contact Me</h2>
            <p class="contact-subtitle">
                Feel free to reach out for software development collaborations, front-end/mobile UI work, or internship opportunities.
            </p>
        </div>

        <div class="contact-grid contact-grid--centered">
            <div class="card contact-card contact-card--featured">
                <div class="contact-icon-badge" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                </div>

                <h3>Direct Channels</h3>

                <div class="contact-item">
                    <span class="contact-label">Email</span>
                    <div class="contact-value-row">
                        <a href="mailto:nurulainamira004@gmail.com" class="contact-link">
                            nurulainamira004@gmail.com
                        </a>
                        <button
                            type="button"
                            class="copy-btn"
                            data-copy="nurulainamira004@gmail.com"
                            aria-label="Copy email address"
                        >
                            Copy
                        </button>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-label">Phone / WhatsApp</span>
                    <div class="contact-value-row">
                        <a href="tel:+601139988965" class="contact-link">
                            +60 11-3998 8965
                        </a>
                        <button
                            type="button"
                            class="copy-btn"
                            data-copy="+601139988965"
                            aria-label="Copy phone number"
                        >
                            Copy
                        </button>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-label">Location</span>
                    <div class="contact-address">
                        Klang, Selangor, Malaysia
                    </div>
                </div>

                <div class="hero-actions">
                    <a
                        href="mailto:nurulainamira004@gmail.com?subject=Portfolio%20Inquiry%20-%20Nurul%20Ain%20Amira"
                        class="btn btn-primary"
                    >
                        Email Me <span class="btn-arrow">&rarr;</span>
                    </a>
                    <a
                        href="https://github.com/miemieowww"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline"
                    >
                        GitHub Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection