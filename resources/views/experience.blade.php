@extends('app')

@section('title', 'Experience — AIN AMIRA')

@section('content')
<section id="experience" class="page-section">
    <div class="container">
        <div class="section-label">// JOURNEY &amp; EXPERIENCE</div>
        <h2 class="section-title">
            Education, Internship &amp; Part-Time Experience
        </h2>

        <div class="timeline">
            <!-- Secondary Education -->
            <div class="timeline-item">
                <div class="timeline-year">2018 – 2021</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/smksas.png') }}" alt="SMK Sultan Abdul Samad Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Education · Secondary (SPM)</span>
                            <h3>SMK Sultan Abdul Samad</h3>
                            <div class="role-line">Sijil Pelajaran Malaysia · Business and Arts Stream</div>
                        </div>
                    </div>
                    <p>
                        Completed secondary education in Klang, building foundational discipline, teamwork, and co-curricular leadership.
                    </p>
                    <ul class="detail-list">
                        <li>Served as a school prefect (Pengawas Sekolah) while balancing academic coursework.</li>
                        <li>Participated actively in uniform body camps, sports events, and school programs.</li>
                    </ul>
                </div>
            </div>

            <!-- Part-Time Before Diploma: NIH -->
            <div class="timeline-item">
                <div class="timeline-year">2022</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/NIH.png') }}" alt="National Institute Malaysia Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Part-Time · 3 Months · First Job Experience</span>
                            <h3>National Institute Malaysia</h3>
                            <div class="role-line">Operative</div>
                        </div>
                    </div>
                    <p>
                        Gained my first part-time working experience supporting daily workplace upkeep and facility readiness with reliability and attention to detail.
                    </p>
                    <ul class="detail-list">
                        <li>Prepared, tidied, and reset meeting rooms before and after scheduled sessions.</li>
                        <li>Maintained cleanliness and hygiene across NIH staff offices to ensure a neat, comfortable working environment.</li>
                    </ul>
                </div>
            </div>

            <!-- Diploma -->
            <div class="timeline-item">
                <div class="timeline-year">2022 – 2025</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/poli.png') }}" alt="Politeknik Mersing Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Education · Diploma</span>
                            <h3>Politeknik Mersing Johor</h3>
                            <div class="role-line">Diploma in Information Technology · Software &amp; Application Development</div>
                        </div>
                    </div>
                    <p>
                        Graduated with a 3.68 CGPA, pairing software development and UI/UX work with multi-award-winning innovation projects for <strong>Jabatan Penjara Malaysia</strong>, technical certifications, and active student leadership.
                    </p>
                    <ul class="detail-list">
                        <li>Developed front-end interfaces, UI/UX mockups, and flowcharts for <strong>HR-PriMS</strong> (client: <strong>Jabatan Penjara Malaysia</strong>), earning Gold medals across innovation competitions, Best Project/Booth honors, NCIS 2nd Runner-Up, CHIEF'24 Bronze, and CIEF 2023 Best Pitching.</li>
                        <li>Achieved consecutive Dean's List awards (Sem 2–4) and Outstanding Student recognition while completing learning credentials in cybersecurity, networking, 5G, and AI.</li>
                        <li>Stepped into event leadership and team roles—including Program Director, PolyCC STEM coordinator, SPEx and convocation committees, PRS peer mentoring, and Kendarat community volunteering.</li>
                    </ul>
                </div>
            </div>

            <!-- Part-Time Diploma Sem Break: McD -->
            <div class="timeline-item">
                <div class="timeline-year">2022 – 2024</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/mcd.png') }}" alt="McDonald's Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Part-Time · 5 Months · Sem Break</span>
                            <h3>McDonald's (McD)</h3>
                            <div class="role-line">Crew — Counter, 3PO, Kiosk &amp; Drive-Thru</div>
                        </div>
                    </div>
                    <p>
                        Worked across front-of-house, self-service, delivery, and drive-thru stations in a fast-paced team environment during semester breaks.
                    </p>
                    <ul class="detail-list">
                        <li><strong>Counter &amp; Kiosk:</strong> Took orders, handled cash/card payments, assisted guests with self-ordering kiosks, and packed orders cleanly.</li>
                        <li><strong>3PO &amp; Drive-Thru:</strong> Prepared and verified third-party delivery orders and served drive-thru customers with speed and accuracy.</li>
                    </ul>
                </div>
            </div>

            <!-- Internship -->
            <div class="timeline-item">
                <div class="timeline-year">2025</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/zen.png') }}" alt="Zen Computer System Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Internship · Industry Training</span>
                            <h3>Zen Computer System</h3>
                            <div class="role-line">Solution Developer Intern</div>
                        </div>
                    </div>
                    <p>
                        Worked as a Solution Developer Intern across projects for the <strong>Malaysian Communications and Multimedia Commission (MCMC)</strong>, <strong>Kementerian Kemajuan Desa dan Wilayah (KKDW)</strong>, and <strong>Jabatan Kebajikan Masyarakat (JKM)</strong>—building dashboards and mobile applications, participating in online and face-to-face client meetings, resolving User Acceptance Testing (UAT) items, and working with Power BI, Laravel, Flutter, GitHub, and GitLab.
                    </p>
                    <ul class="detail-list">
                        <li><strong>Malaysian Communications and Multimedia Commission (MCMC — Pakej MAP):</strong> Contributed to Google Analytics and Power BI dashboards to support tracking and reporting.</li>
                        <li><strong>Kementerian Kemajuan Desa dan Wilayah (KKDW) &amp; Jabatan Kebajikan Masyarakat (JKM — eZi2Care):</strong> Worked on Power BI dashboard interfaces for KKDW and mobile application features for JKM's eZi2Care using Flutter and Laravel.</li>
                        <li><strong>Client Meetings, UAT &amp; Version Control:</strong> Joined online and face-to-face client sessions, resolved UAT issues, and managed code workflows via GitHub and GitLab.</li>
                    </ul>
                </div>
            </div>

            <!-- Part-Time Before Degree: J&T Express -->
            <div class="timeline-item">
                <div class="timeline-year">2025</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/jnt.png') }}" alt="J&amp;T Express Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Part-Time · 3 Months · Before Degree</span>
                            <h3>J&amp;T Express</h3>
                            <div class="role-line">Bagging &amp; Parcel Sorting</div>
                        </div>
                    </div>
                    <p>
                        Sorted, scanned, and bagged parcels quickly and accurately in a fast-paced warehouse team before starting Degree studies.
                    </p>
                </div>
            </div>

            <!-- Current Education: UTeM -->
            <div class="timeline-item">
                <div class="timeline-year">2026 · Current</div>
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <div class="timeline-head">
                        <div class="timeline-logo">
                            <img src="{{ asset('images/journey/utem.png') }}" alt="UTeM Logo">
                        </div>
                        <div class="timeline-head-text">
                            <span class="tag">Education · Degree · Current</span>
                            <h3>Universiti Teknikal Malaysia Melaka (UTeM)</h3>
                            <div class="role-line">Bachelor's Degree Student · Information Technology</div>
                        </div>
                    </div>
                    <p>
                        Pursuing a Bachelor's Degree in Information Technology, focusing on software engineering and system development.
                    </p>
                    <ul class="detail-list">
                        <li>Achieved Semester 1 Dean's List recognition.</li>
                        <li>Built a Salon Management System for Workshop 1.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection