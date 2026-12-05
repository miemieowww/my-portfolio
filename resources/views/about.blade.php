@extends('app')

@section('title', 'About — AIN AMIRA')

@section('content')
<section id="about" class="page-section" style="--about-bg: url('{{ asset('images/ainnn.jpg') }}');">
    <div class="container">
        <div class="section-label">// ABOUT ME</div>
        <h2 class="section-title">Behind the Code</h2>

        <!-- Top Intro: Portrait Left + Bio Right -->
        <div class="about-hero-grid">
            <div class="card about-photo-card">
                <div class="about-portrait-frame">
                    <img src="{{ asset('images/ainnn.jpg') }}" alt="Nurul Ain Amira Binti Zulkifli">
                </div>
            </div>

            <div class="card about-bio-card">
                <span class="tag">About Me</span>
                <h3>Nurul Ain Amira Binti Zulkifli</h3>
                <p class="about-role-sub">IT Student &bull; Web, Mobile, Desktop &amp; Multimedia</p>
                <p>
                    Hello! My name is <strong>Nurul Ain Amira Binti Zulkifli</strong>, an IT student at <strong>Universiti Teknikal Malaysia Melaka (UTeM)</strong> and a Diploma in Information Technology graduate from <strong>Politeknik Mersing Johor</strong>, experienced in web, mobile, and desktop development as well as multimedia editing. I am passionate about software development, problem-solving, and continuously learning new technologies.
                </p>
                <p class="about-bio-last">
                    I enjoy turning ideas into practical solutions and challenging myself to improve both my technical and personal skills. My goal is to grow as a versatile developer and creative contributor who can deliver meaningful and impactful software and digital projects.
                </p>
            </div>
        </div>

        <!-- Quick Information Grid -->
        <div class="about-quick-info-block">
            <h3 class="about-section-subhead">Quick Information</h3>
            <div class="quick-info-grid">
                <div class="quick-info-item">
                    <span class="quick-info-label">Full Name</span>
                    <strong class="quick-info-value">Nurul Ain Amira Binti Zulkifli</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Background</span>
                    <strong class="quick-info-value">Diploma in IT &bull; Degree Student</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Focus Areas</span>
                    <strong class="quick-info-value">Web, Mobile, Desktop &amp; Multimedia</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Work Style</span>
                    <strong class="quick-info-value">Adaptable, Analytical &amp; Collaborative</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Languages</span>
                    <strong class="quick-info-value">Malay, English</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Goal</span>
                    <strong class="quick-info-value">Practical Software &amp; Creative Solutions</strong>
                </div>
            </div>
        </div>

        <!-- Personal Qualities Block -->
        <div class="about-qualities-block">
            <h3 class="about-section-subhead">Personal Qualities</h3>
            <div class="qualities-grid">
                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Analytical Problem-Solving</h4>
                        <span class="quality-badge">Mindset</span>
                    </div>
                    <p class="quality-desc">
                        Breaks complex system bugs and workflow requirements into structured, practical steps to build reliable solutions.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Adaptability &amp; Fast Learning</h4>
                        <span class="quality-badge">Growth</span>
                    </div>
                    <p class="quality-desc">
                        Quickly picks up new frameworks, tools, and environments across web, mobile, desktop, and creative media.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Team Collaboration</h4>
                        <span class="quality-badge">Teamwork</span>
                    </div>
                    <p class="quality-desc">
                        Communicates clearly with teammates, shares code and design assets smoothly, and stays aligned on project goals.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Attention to Detail</h4>
                        <span class="quality-badge">Craft</span>
                    </div>
                    <p class="quality-desc">
                        Cares about clean UI alignment, responsive layouts, accurate database logic, and polished visual presentation.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Self-Discipline &amp; Reliability</h4>
                        <span class="quality-badge">Accountability</span>
                    </div>
                    <p class="quality-desc">
                        Takes ownership of tasks from planning to testing and delivery, staying consistent under deadlines.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Creative &amp; User-Focused</h4>
                        <span class="quality-badge">UX &amp; Media</span>
                    </div>
                    <p class="quality-desc">
                        Combines technical functionality with visual clarity so applications and media feel intuitive and engaging.
                    </p>
                </article>
            </div>
        </div>

        <!-- Moving Skill Images + Full Skill List & Percentage Breakdown -->
        <div class="skill-marquee-block">
            <div class="skill-marquee-head">
                <div>
                    <div class="section-label" style="margin-bottom: 4px;">// SKILL VISUAL SHOWCASE</div>
                    <h3 class="skill-marquee-title">Tools, Languages &amp; Creative Stack</h3>
                </div>

                <div class="skill-controls-row">
                    <div class="skill-filter-bar" role="tablist" aria-label="Filter skill showcase">
                        <button type="button" class="skill-filter-btn is-active" data-filter="all">All (19)</button>
                        <button type="button" class="skill-filter-btn" data-filter="web">Web</button>
                        <button type="button" class="skill-filter-btn" data-filter="app">Mobile &amp; Desktop</button>
                        <button type="button" class="skill-filter-btn" data-filter="tools">DB &amp; Dev Tools</button>
                        <button type="button" class="skill-filter-btn" data-filter="media">Multimedia</button>
                    </div>

                    <button type="button"
                            class="skill-expand-btn"
                            id="toggleSkillsMatrixBtn"
                            aria-expanded="false"
                            aria-controls="skillsMatrixPanel">
                        <span class="expand-label">Show All Skills &amp; %</span>
                        <span class="expand-icon" aria-hidden="true">+</span>
                    </button>
                </div>
            </div>

            <div class="marquee-wrapper">
                <button type="button" class="marquee-arrow marquee-arrow-left" aria-label="Scroll skills left">
                    &#8249;
                </button>

                <div class="marquee-viewport" aria-label="Continuously scrolling skill images from right to left">
                    <div class="marquee-track">
                        {{-- Set 1 --}}
                        <div class="marquee-group">
                            <article class="skill-tile" data-category="app" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/java.jpg') }}" alt="Java"></div>
                                <span class="skill-name">Java</span>
                                <span class="skill-cat">Desktop &amp; OOP</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="92">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/canva.jpg') }}" alt="Canva"></div>
                                <span class="skill-name">Canva</span>
                                <span class="skill-cat">Visual Design</span>
                                <span class="skill-percent-pill">92%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/c.jpg') }}" alt="C#"></div>
                                <span class="skill-name">C#</span>
                                <span class="skill-cat">Desktop &amp; Apps</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="90">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/html5.jpg') }}" alt="HTML"></div>
                                <span class="skill-name">HTML</span>
                                <span class="skill-cat">Web Markup</span>
                                <span class="skill-percent-pill">90%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/css3.jpg') }}" alt="CSS"></div>
                                <span class="skill-name">CSS</span>
                                <span class="skill-cat">UI &amp; Motion</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/bootstrap.jpg') }}" alt="Bootstrap"></div>
                                <span class="skill-name">Bootstrap</span>
                                <span class="skill-cat">Responsive UI</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/ps.png') }}" alt="Adobe Photoshop"></div>
                                <span class="skill-name">Adobe Photoshop</span>
                                <span class="skill-cat">Image Editing</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/pr.png') }}" alt="Adobe Premiere Pro"></div>
                                <span class="skill-name">Adobe Premiere Pro</span>
                                <span class="skill-cat">Video Editing</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/vs.png') }}" alt="Microsoft Visual Studio"></div>
                                <span class="skill-name">Microsoft Visual Studio</span>
                                <span class="skill-cat">IDE</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/mysql.png') }}" alt="MySQL"></div>
                                <span class="skill-name">MySQL</span>
                                <span class="skill-cat">Database</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/Android.png') }}" alt="Android Studio"></div>
                                <span class="skill-name">Android Studio</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/php.png') }}" alt="PHP"></div>
                                <span class="skill-name">PHP</span>
                                <span class="skill-cat">Back-End Web</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/js.png') }}" alt="JavaScript"></div>
                                <span class="skill-name">JavaScript</span>
                                <span class="skill-cat">Interactive Web</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="76">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/flutter.png') }}" alt="Flutter"></div>
                                <span class="skill-name">Flutter</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">76%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laravel.png') }}" alt="Laravel Framework"></div>
                                <span class="skill-name">Laravel Framework</span>
                                <span class="skill-cat">Web Framework</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laragon.png') }}" alt="Laragon"></div>
                                <span class="skill-name">Laragon</span>
                                <span class="skill-cat">Local Server</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="87">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/figma.png') }}" alt="Figma"></div>
                                <span class="skill-name">Figma</span>
                                <span class="skill-cat">UI/UX Design</span>
                                <span class="skill-percent-pill">87%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/git.png') }}" alt="Git"></div>
                                <span class="skill-name">Git</span>
                                <span class="skill-cat">Version Control</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/github.png') }}" alt="GitHub"></div>
                                <span class="skill-name">GitHub</span>
                                <span class="skill-cat">Code Hosting</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>
                        </div>

                        {{-- Set 2 (Exact duplicate of Set 1 for seamless infinite loop) --}}
                        <div class="marquee-group" aria-hidden="true">
                            <article class="skill-tile" data-category="app" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/java.jpg') }}" alt=""></div>
                                <span class="skill-name">Java</span>
                                <span class="skill-cat">Desktop &amp; OOP</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="92">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/canva.jpg') }}" alt=""></div>
                                <span class="skill-name">Canva</span>
                                <span class="skill-cat">Visual Design</span>
                                <span class="skill-percent-pill">92%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/c.jpg') }}" alt=""></div>
                                <span class="skill-name">C#</span>
                                <span class="skill-cat">Desktop &amp; Apps</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="90">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/html5.jpg') }}" alt=""></div>
                                <span class="skill-name">HTML</span>
                                <span class="skill-cat">Web Markup</span>
                                <span class="skill-percent-pill">90%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/css3.jpg') }}" alt=""></div>
                                <span class="skill-name">CSS</span>
                                <span class="skill-cat">UI &amp; Motion</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/bootstrap.jpg') }}" alt=""></div>
                                <span class="skill-name">Bootstrap</span>
                                <span class="skill-cat">Responsive UI</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/ps.png') }}" alt=""></div>
                                <span class="skill-name">Adobe Photoshop</span>
                                <span class="skill-cat">Image Editing</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/pr.png') }}" alt=""></div>
                                <span class="skill-name">Adobe Premiere Pro</span>
                                <span class="skill-cat">Video Editing</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/vs.png') }}" alt=""></div>
                                <span class="skill-name">Microsoft Visual Studio</span>
                                <span class="skill-cat">IDE</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/mysql.png') }}" alt=""></div>
                                <span class="skill-name">MySQL</span>
                                <span class="skill-cat">Database</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/Android.png') }}" alt=""></div>
                                <span class="skill-name">Android Studio</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/php.png') }}" alt=""></div>
                                <span class="skill-name">PHP</span>
                                <span class="skill-cat">Back-End Web</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/js.png') }}" alt=""></div>
                                <span class="skill-name">JavaScript</span>
                                <span class="skill-cat">Interactive Web</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="76">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/flutter.png') }}" alt=""></div>
                                <span class="skill-name">Flutter</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">76%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laravel.png') }}" alt=""></div>
                                <span class="skill-name">Laravel Framework</span>
                                <span class="skill-cat">Web Framework</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laragon.png') }}" alt=""></div>
                                <span class="skill-name">Laragon</span>
                                <span class="skill-cat">Local Server</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="87">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/figma.png') }}" alt=""></div>
                                <span class="skill-name">Figma</span>
                                <span class="skill-cat">UI/UX Design</span>
                                <span class="skill-percent-pill">87%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/git.png') }}" alt=""></div>
                                <span class="skill-name">Git</span>
                                <span class="skill-cat">Version Control</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/github.png') }}" alt=""></div>
                                <span class="skill-name">GitHub</span>
                                <span class="skill-cat">Code Hosting</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>
                        </div>
                    </div>
                </div>

                <button type="button" class="marquee-arrow marquee-arrow-right" aria-label="Scroll skills right">
                    &#8250;
                </button>
            </div>

            <!-- Expandable Full Skills & Percentage Breakdown -->
            <div id="skillsMatrixPanel" class="skills-matrix-panel" hidden>
                <div class="skills-matrix-header">
                    <h4 class="skills-matrix-title">Complete Skill Breakdown &amp; Proficiency</h4>
                    <span class="skills-matrix-meta" id="skillsMatrixMeta">Showing 19 of 19 skills</span>
                </div>

                <div class="skills-matrix-grid" id="skillsMatrixGrid">
                    {{-- Populated automatically from Set 1 tiles so percentages & logos stay in sync --}}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const aboutSection = document.getElementById('about');
    if (!aboutSection) return;

    const track = aboutSection.querySelector('.marquee-track');
    const leftBtn = aboutSection.querySelector('.marquee-arrow-left');
    const rightBtn = aboutSection.querySelector('.marquee-arrow-right');
    const filterBtns = aboutSection.querySelectorAll('.skill-filter-btn');
    const allTiles = aboutSection.querySelectorAll('.skill-tile');
    const firstGroupTiles = aboutSection.querySelectorAll('.marquee-group:first-child .skill-tile');

    const toggleBtn = document.getElementById('toggleSkillsMatrixBtn');
    const matrixPanel = document.getElementById('skillsMatrixPanel');
    const matrixGrid = document.getElementById('skillsMatrixGrid');
    const matrixMeta = document.getElementById('skillsMatrixMeta');

    let manualOffset = 0;
    let activeFilter = 'all';

    if (matrixGrid && firstGroupTiles.length) {
        firstGroupTiles.forEach((tile) => {
            const name = tile.querySelector('.skill-name')?.textContent.trim() || '';
            const role = tile.querySelector('.skill-cat')?.textContent.trim() || '';
            const imgSrc = tile.querySelector('.skill-img-slot img')?.getAttribute('src') || '';
            const pct = Number(tile.dataset.percent) || 80;
            const category = tile.dataset.category || 'all';

            const card = document.createElement('div');
            card.className = 'skill-detail-card';
            card.dataset.category = category;
            card.innerHTML = `
                <div class="skill-detail-top">
                    <div class="skill-detail-icon">
                        <img src="${imgSrc}" alt="${name}">
                    </div>
                    <div class="skill-detail-info">
                        <span class="skill-detail-name">${name}</span>
                        <span class="skill-detail-role">${role}</span>
                    </div>
                    <span class="skill-detail-pct">${pct}%</span>
                </div>
                <div class="skill-progress-track" aria-hidden="true">
                    <div class="skill-progress-fill" style="--pct: ${pct}%;"></div>
                </div>
            `;
            matrixGrid.appendChild(card);
        });
    }

    function applyManualOffset(delta) {
        if (!track) return;
        manualOffset += delta;
        track.style.setProperty('--manual-offset', `${manualOffset}px`);
    }

    leftBtn?.addEventListener('click', () => applyManualOffset(220));
    rightBtn?.addEventListener('click', () => applyManualOffset(-220));

    function syncMatrixFilter() {
        const detailCards = matrixGrid?.querySelectorAll('.skill-detail-card') || [];
        let visibleCount = 0;

        detailCards.forEach((card) => {
            const matches = activeFilter === 'all' || card.dataset.category === activeFilter;
            card.classList.toggle('is-hidden', !matches);
            if (matches) visibleCount++;
        });

        if (matrixMeta) {
            matrixMeta.textContent = `Showing ${visibleCount} of ${detailCards.length} skills`;
        }
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter || 'all';

            filterBtns.forEach((b) => {
                const isSelected = b === btn;
                b.classList.toggle('is-active', isSelected);
                b.setAttribute('aria-selected', String(isSelected));
            });

            allTiles.forEach((tile) => {
                const matches = activeFilter === 'all' || tile.dataset.category === activeFilter;
                tile.classList.toggle('is-dimmed', !matches);
            });

            syncMatrixFilter();
        });
    });

    toggleBtn?.addEventListener('click', () => {
        const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        const nextState = !isExpanded;

        toggleBtn.setAttribute('aria-expanded', String(nextState));
        const labelEl = toggleBtn.querySelector('.expand-label');
        const iconEl = toggleBtn.querySelector('.expand-icon');

        if (labelEl) {
            labelEl.textContent = nextState ? 'Hide Skills & %' : 'Show All Skills & %';
        }
        if (iconEl) {
            iconEl.textContent = nextState ? '−' : '+';
        }

        if (matrixPanel) {
            matrixPanel.hidden = !nextState;
            if (nextState) {
                syncMatrixFilter();
            }
        }
    });
});
</script>
@endpush