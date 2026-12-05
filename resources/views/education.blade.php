@extends('app')

@section('title', 'Academic History & Awards — AIN AMIRA')

@section('content')
<section id="education" class="education-section page-section" aria-labelledby="education-heading">
    <div class="container">
        <div class="education-header">
            <h2 id="education-heading" class="education-main-title">Academic History</h2>
            <p class="education-subtitle">
                A summary of my education journey from secondary school to higher education.
            </p>
            <p class="education-note">
                Click <strong>View Details</strong> on any institution to explore academic awards, certificates, and involvements.
            </p>
        </div>

        <div class="education-grid">
            <!-- Current / Degree Card (UTeM) -->
            <article class="edu-card edu-reveal" style="--edu-delay: 0.06s;">
                <div class="edu-logo-box">
                    <img src="{{ asset('images/journey/utem.png') }}" alt="Universiti Teknikal Malaysia Melaka Logo">
                </div>
                <span class="tag">Degree</span>
                <h3 class="edu-title">Universiti Teknikal Malaysia Melaka</h3>
                <p class="edu-program">Bachelor of Computer Science (Software Development) with Honours · Faculty of Information and Communication Technology</p>
                <p class="edu-period">Current Education</p>
                <button type="button"
                    class="btn btn-primary edu-details-btn"
                    data-edu-modal="degree"
                    data-title="Universiti Teknikal Malaysia Melaka (UTeM)"
                    data-badge="Bachelor of Computer Science (Software Development) with Honours · Faculty of Information and Communication Technology"
                    data-summary="Current Education | Faculty of Information and Communication Technology (FTMK)"
                    data-achievement="Dean's List Award (Dean's Award) · Excellent Academic Achievement"
                    data-details="Pursuing a Bachelor of Computer Science (Software Development) with Honours at FTMK, UTeM building core software engineering skills, collaborating on team systems, and applying practical computing methods."
                    data-certs='[
                        {
                            "label": "Dean\u0027s List Award — Bachelor of Computer Science (Software Development) with Honours",
                            "type": "pdf",
                            "src": "{{ asset('certificates/dekan%20utem.pdf') }}"
                        }
                    ]'
                    data-involvement='[]'>
                    View Details
                </button>
            </article>

            <!-- Diploma: Politeknik Mersing Johor (PMJ) -->
            <article class="edu-card edu-reveal" style="--edu-delay: 0.14s;">
                <div class="edu-logo-box">
                    <img src="{{ asset('images/journey/poli.png') }}" alt="Politeknik Mersing Johor Logo">
                </div>
                <span class="tag">Diploma</span>
                <h3 class="edu-title">Politeknik Mersing Johor</h3>
                <p class="edu-program">Diploma in Information Technology (Digital Technology) · Software &amp; Application Development Track</p>
                <p class="edu-period">2022 – 2025 · HPNM 3.68</p>
                <button type="button"
                    class="btn btn-primary edu-details-btn"
                    data-edu-modal="diploma"
                    data-title="Politeknik Mersing Johor (PMJ)"
                    data-badge="Diploma in Information Technology (Digital Technology) · Software &amp; Application Development Track"
                    data-summary="2022 – 2025 | Current HPNM: 3.68"
                    data-achievement="HPNM 3.68 · Dean's List (Sem 2, Sem 3, Sem 4) · Outstanding Student Award (Anugerah Pelajar) · Pelajar Cemerlang · Ketua Jabatan"
                    data-details="Developed the front-end for HR-PriMS (Human Resources Prison Management System) for Jabatan Penjara Malaysia. Created UI/UX mockups and process flowcharts, streamlined data entry, validation, and retrieval, and improved everyday HR workflows."
                    data-certs='[
                        {"label": "PIEx — Best Booth (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20BEST%20BOOTH%20PIEX.pdf') }}"},
                        {"label": "PIEx — Best Project (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20BEST%20PROJECT%20PIEX.pdf') }}"},
                        {"label": "PIEx — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20PIEX.pdf') }}"},
                        {"label": "PIEx — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20PIEX.pdf') }}"},
                        {"label": "iRISE — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20AWARD%20IRISE.pdf') }}"},
                        {"label": "iRISE — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20IRISE.pdf') }}"},
                        {"label": "ICIIC — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20AWARD%20ICIIC.pdf') }}"},
                        {"label": "ICIIC — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20ICIIC.pdf') }}"},
                        {"label": "VIC 2025 — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20VIC%202025.pdf') }}"},
                        {"label": "VIC 2025 — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20VIC%202025.pdf') }}"},
                        {"label": "iDRIVE — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20iDRIVE.pdf') }}"},
                        {"label": "NCIS — 2nd Runner-Up (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/2ND%20RUNNER%20NCIS.pdf') }}"},
                        {"label": "CHIEF\u002724 — Bronze Award / Gangsa (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20CHIEF%2024%20GANGSA.pdf') }}"},
                        {"label": "Green Next — HR Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GREEN%20NEXT%20HR.pdf') }}"},
                        {"label": "Green Next — Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GREEN%20NEXT.pdf') }}"},
                        {"label": "CIEF 2023 — Best Pitching", "type": "pdf", "src": "{{ asset('certificates/CIEF2023%202.pdf') }}"},
                        {"label": "CIEF 2023 — Certificate", "type": "pdf", "src": "{{ asset('certificates/CIEF2023.pdf') }}"},
                        {"label": "Anugerah Pelajar Cemerlang (Outstanding Student Award)", "type": "pdf", "src": "{{ asset('certificates/PELAJAR%20CEMERLANG.pdf') }}"},
                        {"label": "Anugerah Ketua Jabatan", "type": "pdf", "src": "{{ asset('certificates/KETUA%20JABATAN.pdf') }}"},
                        {"label": "Dean\u0027s List — Semester 2 (DEKAN SEM2)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM2.pdf') }}"},
                        {"label": "Dean\u0027s List — Semester 3 (DEKAN SEM3)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM3.pdf') }}"},
                        {"label": "Dean\u0027s List — Semester 4 (DEKAN SEM4)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM4.pdf') }}"},
                        {"label": "CompTIA Certificate", "type": "pdf", "src": "{{ asset('certificates/CompTIA.pdf') }}"},
                        {"label": "CompTIA Certificate 2", "type": "pdf", "src": "{{ asset('certificates/COMPTIA2.pdf') }}"},
                        {"label": "CISCO Certificate", "type": "pdf", "src": "{{ asset('certificates/CISCO.pdf') }}"},
                        {"label": "Cybersecurity Explorace 2023", "type": "pdf", "src": "{{ asset('certificates/cybersecurity-explorace-2023.pdf') }}"},
                        {"label": "AWS Flash", "type": "pdf", "src": "{{ asset('certificates/AWS%20FLASH.pdf') }}"},
                        {"label": "MY5G Ericsson Malaysia — Module 02", "type": "pdf", "src": "{{ asset('certificates/MY5G-Ericsson_Malaysia_PP_Module%2002.pdf') }}"},
                        {"label": "MY5G Ericsson Malaysia — Module 03", "type": "pdf", "src": "{{ asset('certificates/MY5G-Ericsson_Malaysia_PP_Module%2003.pdf') }}"},
                        {"label": "PDTI AI", "type": "pdf", "src": "{{ asset('certificates/PDTI%20AI.pdf') }}"}
                    ]'
                    data-involvement='[
                        {"label": "Pengarah Program (Program Director)", "type": "pdf", "src": "{{ asset('certificates/PENGARAH%20PROGRAM.pdf') }}"},
                        {"label": "Penyelaras PolyCC STEM", "type": "pdf", "src": "{{ asset('certificates/PENYELARASPOLYCCSTEM.pdf') }}"},
                        {"label": "AJK Pendaftaran SPEx", "type": "pdf", "src": "{{ asset('certificates/AJK%20PENDAFTARAN%20SPEX.pdf') }}"},
                        {"label": "AJK Kem Peningkatan", "type": "pdf", "src": "{{ asset('certificates/AJKKem%20Peningkatan.pdf') }}"},
                        {"label": "Sijil Kem Asas Bimbingan", "type": "pdf", "src": "{{ asset('certificates/SIJIL%20KEM%20ASAS%20BIMBINGAN.pdf') }}"},
                        {"label": "Graduan Ke-12", "type": "pdf", "src": "{{ asset('certificates/GRADUANKE-12.pdf') }}"},
                        {"label": "AJK Majlis Sekalung Budi", "type": "pdf", "src": "{{ asset('certificates/AJK%20MAJLIS%20SEKALUNG%20BUDI.pdf') }}"},
                        {"label": "Penyertaan Majlis Sekalung Budi", "type": "pdf", "src": "{{ asset('certificates/PENYERTAAN%20MAJLIS%20SEKALUNG.pdf') }}"},
                        {"label": "Ahli Brute Force", "type": "pdf", "src": "{{ asset('certificates/AHLI%20BRUTE%20FORCE.pdf') }}"},
                        {"label": "Ahli PRS (Peer Mentor Club)", "type": "pdf", "src": "{{ asset('certificates/AHLI%20PRS.pdf') }}"},
                        {"label": "Pencegahan Gangguan Seksual", "type": "pdf", "src": "{{ asset('certificates/PENCEGAHAN%20GANGGUAN%20SEKSUAL.pdf') }}"},
                        {"label": "Mental Rehatkan Diri", "type": "pdf", "src": "{{ asset('certificates/MENTAL%20REHATKAN%20DIRI.pdf') }}"},
                        {"label": "Together We Learn", "type": "pdf", "src": "{{ asset('certificates/TOGETHER%20WE%20LEARN.pdf') }}"},
                        {"label": "Kendarat", "type": "pdf", "src": "{{ asset('certificates/KENDARAT.pdf') }}"},
                        {"label": "Sijil Sukarelawan Kendarat", "type": "pdf", "src": "{{ asset('certificates/SIJIL%20SUKARELAWAN%20KENDARAT.pdf') }}"}
                    ]'>
                    View Details
                </button>
            </article>

            <!-- Secondary: SMK Sultan Abdul Samad -->
            <article class="edu-card edu-reveal" style="--edu-delay: 0.22s;">
                <div class="edu-logo-box">
                    <img src="{{ asset('images/journey/smksas.png') }}" alt="SMK Sultan Abdul Samad Logo">
                </div>
                <span class="tag">Secondary School</span>
                <h3 class="edu-title">SMK Sultan Abdul Samad</h3>
                <p class="edu-program">Sijil Pelajaran Malaysia (SPM) Secondary School · Business and Arts Stream</p>
                <p class="edu-period">2018 – 2022</p>
                <button type="button"
                    class="btn btn-primary edu-details-btn"
                    data-edu-modal="secondary"
                    data-title="SMK Sultan Abdul Samad, Klang"
                    data-badge="Sijil Pelajaran Malaysia (SPM) · Secondary School (2018 – 2022)"
                    data-summary="Completed secondary education at SMK Sultan Abdul Samad, Klang (SPM 2021), building foundational discipline, teamwork, and co-curricular involvement."
                    data-achievement="Anugerah Super Aktif VIP 2021 · Anugerah Gangsa Suasa · SPM (2021)"
                    data-details="Developed core study habits, leadership, and team collaboration skills across uniform body camps, fitness events, religious programs, and online competitions."
                    data-certs='[
                        {"label": "Anugerah Super Aktif VIP 2021 — Secondary Co-Curricular Award", "type": "pdf", "src": "{{ asset('certificates/S%20ANUGERAH%20SUPER%20AKTIF%20VIP%202021.pdf') }}"},
                        {"label": "Anugerah Gangsa Suasa — Secondary Award Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20ANUGERAH%20GANGSA%20SUASA.pdf') }}"},
                        {"label": "Ke-4 Virtual Run 2021 — Secondary Participation Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KE-4%20VITUAL%20RUN%202021.pdf') }}"},
                        {"label": "Kem PBSM Daerah — District Level Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20PBSM%20DAERAH.pdf') }}"},
                        {"label": "Kem PBSM — Persatuan Bulan Sabit Merah Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20PBSM.pdf') }}"},
                        {"label": "Kem Remaja Wawasan 2017 — Youth Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20REMAJA%20WAWASAN%202017.pdf') }}"},
                        {"label": "Pentadarus Bulan Ramadhan — School Program Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20PENTADARUS%20BULAN%20RAMADHAN.pdf') }}"},
                        {"label": "Penyertaan Pertandingan (Online) — Online Competition Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20PENYERTAAN%20PERTANDINGAN%20%28ONLINE%29.pdf') }}"}
                    ]'
                    data-involvement='[]'>
                    View Details
                </button>
            </article>
        </div>
    </div>

    <!-- Single Education Details Modal -->
    <div id="eduModal" class="edu-modal" hidden role="dialog" aria-modal="true" aria-labelledby="eduModalTitle">
        <div class="edu-modal-backdrop" data-close-edu-modal></div>
        <div class="edu-modal-dialog">
            <div class="edu-modal-header">
                <div>
                    <h3 id="eduModalTitle" class="edu-modal-title"></h3>
                    <p id="eduModalBadge" class="edu-modal-badge"></p>
                </div>
                <button type="button" class="edu-modal-close" data-close-edu-modal aria-label="Close modal">&times;</button>
            </div>

            <p id="eduModalSummary" class="edu-modal-summary"></p>

            <div class="edu-modal-highlight">
                <div class="edu-modal-highlight-label">Academic Achievement</div>
                <div id="eduModalAchievement" class="edu-modal-highlight-value"></div>
            </div>

            <div class="edu-modal-block">
                <h4>Details</h4>
                <p id="eduModalDetails"></p>
            </div>

            <div class="edu-dropdown-group">
                <button type="button" id="eduCertToggle" class="edu-cert-toggle" aria-expanded="true" aria-controls="eduCertPanel">
                    <span class="edu-toggle-left">
                        <span class="edu-toggle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                        </span>
                        <span>Achievement</span>
                        <span id="eduCertCount" class="edu-toggle-count"></span>
                    </span>
                    <span id="eduCertChevron" class="edu-toggle-chevron">&#9662;</span>
                </button>
                <div id="eduCertPanel" class="edu-cert-panel"></div>

                <button type="button" id="eduInvolvementToggle" class="edu-cert-toggle" aria-expanded="false" aria-controls="eduInvolvementPanel">
                    <span class="edu-toggle-left">
                        <span class="edu-toggle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <span>Involve</span>
                        <span id="eduInvolvementCount" class="edu-toggle-count"></span>
                    </span>
                    <span id="eduInvolvementChevron" class="edu-toggle-chevron">&#9662;</span>
                </button>
                <div id="eduInvolvementPanel" class="edu-cert-panel is-collapsed"></div>
            </div>
        </div>
    </div>
</section>

<!-- Auto-Moving Achievement Gallery at End of Academic History -->
<div class="edu-gallery-block edu-gallery-block--flush" aria-label="Achievement photo gallery">
    <div class="edu-gallery-head">
        <div>
            <div class="section-label">// JOURNEY GALLERY</div>
            <h3 class="edu-gallery-title">Moments &amp; Highlights</h3>
        </div>
        <p class="edu-gallery-sub">Hover to pause &bull; Use arrows to step</p>
    </div>

    <div class="edu-gallery-wrapper">
        <button type="button" class="edu-gallery-arrow edu-gallery-prev" aria-label="Scroll photos left">&#8249;</button>

        <div class="edu-gallery-viewport">
            <div class="edu-gallery-track edu-gallery-track--fast">
                @php
                    $memoryFiles = [];
                    for ($i = 1; $i <= 37; $i++) {
                        $filename = $i === 1 ? "{$i}.jpg" : "{$i}.jpeg";
                        $memoryFiles[] = [
                            'src' => asset("images/memories/{$filename}"),
                            'alt' => "Memory {$i}",
                        ];
                    }
                @endphp

                <!-- Group 1 -->
                <div class="edu-gallery-group">
                    @foreach ($memoryFiles as $file)
                        <figure class="edu-photo-card edu-photo-card--clean">
                            <div class="edu-photo-frame">
                                <img src="{{ $file['src'] }}" alt="{{ $file['alt'] }}" loading="lazy">
                            </div>
                        </figure>
                    @endforeach
                </div>

                <!-- Group 2 (Duplicate for seamless infinite loop) -->
                <div class="edu-gallery-group" aria-hidden="true">
                    @foreach ($memoryFiles as $file)
                        <figure class="edu-photo-card edu-photo-card--clean">
                            <div class="edu-photo-frame">
                                <img src="{{ $file['src'] }}" alt="" loading="lazy">
                            </div>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>

        <button type="button" class="edu-gallery-arrow edu-gallery-next" aria-label="Scroll photos right">&#8250;</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('eduModal');
    if (!modal) return;

    const dialog = modal.querySelector('.edu-modal-dialog');
    const titleEl = document.getElementById('eduModalTitle');
    const badgeEl = document.getElementById('eduModalBadge');
    const summaryEl = document.getElementById('eduModalSummary');
    const achievementEl = document.getElementById('eduModalAchievement');
    const detailsEl = document.getElementById('eduModalDetails');
    const certsPanel = document.getElementById('eduCertPanel');
    const involvementPanel = document.getElementById('eduInvolvementPanel');
    const certCountEl = document.getElementById('eduCertCount');
    const involvementCountEl = document.getElementById('eduInvolvementCount');

    const certToggle = document.getElementById('eduCertToggle');
    const involvementToggle = document.getElementById('eduInvolvementToggle');

    let lastFocused = null;

    function decodeHtml(value) {
        const helper = document.createElement('textarea');
        helper.innerHTML = String(value || '');
        return helper.value;
    }

    function parseItems(raw) {
        if (!raw) return [];
        try {
            const parsed = JSON.parse(decodeHtml(raw.trim()));
            return Array.isArray(parsed) ? parsed : [];
        } catch (err) {
            return [];
        }
    }

    function getType(item, src) {
        const explicit = item && typeof item === 'object' && item.type ?
            String(item.type).toLowerCase() :
            '';
        if (explicit === 'pdf' || explicit === 'heic' || explicit === 'image') {
            return explicit;
        }
        const cleanSrc = src.toLowerCase().split('?')[0];
        if (cleanSrc.endsWith('.pdf')) return 'pdf';
        if (cleanSrc.endsWith('.heic')) return 'heic';
        return 'image';
    }

    function getBadgeText(type) {
        if (type === 'pdf') return 'PDF';
        if (type === 'heic') return 'HEIC';
        return 'IMG';
    }

    function setAccordion(toggleBtn, panelEl, open) {
        if (!toggleBtn || !panelEl) return;
        toggleBtn.setAttribute('aria-expanded', String(open));
        panelEl.classList.toggle('is-collapsed', !open);
    }

    function bindAccordion(toggleBtn, panelEl) {
        if (!toggleBtn || !panelEl) return;
        toggleBtn.addEventListener('click', function() {
            const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
            setAccordion(toggleBtn, panelEl, !isOpen);
        });
    }

    function createRow(item) {
        const isObj = typeof item === 'object' && item !== null;
        const label = decodeHtml(isObj ? item.label : item);
        const src = isObj && item.src ? String(item.src).trim() : '';
        const type = getType(item, src);

        const row = document.createElement('div');
        row.className = 'edu-cert-row';

        if (!src) {
            const staticItem = document.createElement('div');
            staticItem.className = 'edu-cert-item';
            staticItem.textContent = label;
            return staticItem;
        }

        const link = document.createElement('a');
        link.href = src;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.className = 'edu-cert-link';

        const main = document.createElement('div');
        main.className = 'edu-cert-main';

        const badge = document.createElement('span');
        badge.className = 'edu-cert-badge';
        badge.textContent = getBadgeText(type);

        const text = document.createElement('span');
        text.className = 'edu-cert-title';
        text.textContent = label;

        const arrow = document.createElement('span');
        arrow.className = 'edu-cert-status';
        arrow.setAttribute('aria-hidden', 'true');
        arrow.textContent = '↗';

        main.appendChild(badge);
        main.appendChild(text);
        link.appendChild(main);
        link.appendChild(arrow);
        row.appendChild(link);

        return row;
    }

    function renderList(panelEl, countEl, items) {
        if (!panelEl) return;
        if (countEl) countEl.textContent = items.length + (items.length === 1 ? ' item' : ' items');

        let inner = panelEl.querySelector('.edu-cert-panel-inner');
        if (!inner) {
            panelEl.innerHTML = '';
            inner = document.createElement('div');
            inner.className = 'edu-cert-panel-inner';
            panelEl.appendChild(inner);
        }
        inner.innerHTML = '';

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'edu-cert-item';
            empty.textContent = 'No records listed.';
            inner.appendChild(empty);
            return;
        }

        const frag = document.createDocumentFragment();
        items.forEach(function(item) {
            frag.appendChild(createRow(item));
        });
        inner.appendChild(frag);
    }

    function openModal(btn) {
        lastFocused = btn;

        if (titleEl) titleEl.textContent = btn.dataset.title || '';
        if (badgeEl) badgeEl.textContent = btn.dataset.badge || '';
        if (summaryEl) summaryEl.textContent = btn.dataset.summary || '';
        if (achievementEl) achievementEl.textContent = btn.dataset.achievement || '';
        if (detailsEl) detailsEl.textContent = btn.dataset.details || '';

        const certs = parseItems(btn.dataset.certs);
        const involvement = parseItems(btn.dataset.involvement);

        renderList(certsPanel, certCountEl, certs);
        renderList(involvementPanel, involvementCountEl, involvement);

        setAccordion(certToggle, certsPanel, true);
        setAccordion(involvementToggle, involvementPanel, false);

        modal.hidden = false;
        if (dialog) dialog.scrollTop = 0;
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastFocused) lastFocused.focus();
    }

    document.querySelectorAll('.edu-details-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            openModal(btn);
        });
    });

    modal.querySelectorAll('[data-close-edu-modal]').forEach(function(el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
    });

    bindAccordion(certToggle, certsPanel);
    bindAccordion(involvementToggle, involvementPanel);

    const track = document.querySelector('.edu-gallery-track');
    const prevBtn = document.querySelector('.edu-gallery-prev');
    const nextBtn = document.querySelector('.edu-gallery-next');
    if (track) {
        let offset = 0;
        function nudge(delta) {
            offset += delta;
            track.style.setProperty('--edu-manual-offset', `${offset}px`);
        }
        prevBtn?.addEventListener('click', () => nudge(266));
        nextBtn?.addEventListener('click', () => nudge(-266));
    }
});
</script>
@endpush