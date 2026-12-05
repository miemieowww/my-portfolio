<?php

use Illuminate\Support\Facades\Route;

$certificates = [
    'comptia-security-plus' => [
        'title' => 'CompTIA Security+ CERTIFIED.CE',
        'issuer' => 'CompTIA',
        'date' => '2024 – 2027',
        'category' => 'Professional Certification',
        'image' => 'images/certs/comptia-security-plus.png',
        'pdf' => 'docs/certs/comptia-security-plus.pdf',
        'skills' => ['Cybersecurity', 'Risk Assessment', 'Network Defense', 'Security Operations'],
        'description' => 'Industry-recognized certification validating core cybersecurity knowledge, threat analysis, and operational security practices.',
    ],
    'dean-list-award' => [
        'title' => "Dean's List Award (3 Consecutive Semesters)",
        'issuer' => 'Politeknik Mersing Johor',
        'date' => '2023 – 2024',
        'category' => 'Academic Achievement',
        'image' => 'images/certs/dean-list.png',
        'pdf' => 'docs/certs/dean-list.pdf',
        'skills' => ['Academic Excellence', 'Software Development', 'Problem Solving'],
        'description' => "Awarded for achieving Dean's List standing across three consecutive semesters with a CGPA (HPNM) of 3.68.",
    ],
    'hr-prims-piex-2024' => [
        'title' => 'HR-PriMS — Gold Medal & Best Booth (PIEx 2024)',
        'issuer' => 'Project & Innovation Exhibition (PIEx)',
        'date' => '2024',
        'category' => 'Innovation & Exhibition',
        'image' => 'images/certs/piex-2024.png',
        'pdf' => 'docs/certs/piex-2024.pdf',
        'skills' => ['Front-End Development', 'UI/UX Mockups', 'Flowcharts', 'Workflow Usability'],
        'description' => 'Won Gold Medal and Best Booth for front-end development, UI/UX design, flowcharts, and usability improvements on HR-PriMS for Jabatan Penjara Malaysia.',
    ],
    'irise-iciic-2025' => [
        'title' => 'IRISE 2025 & ICIIC 2025 Gold Awards',
        'issuer' => 'IRISE & ICIIC Exhibitions',
        'date' => '2025',
        'category' => 'International Recognition',
        'image' => 'images/certs/irise-iciic-2025.png',
        'pdf' => 'docs/certs/irise-iciic-2025.pdf',
        'skills' => ['Innovation', 'Applied Research', 'System Presentation'],
        'description' => 'Recognized with Gold Medal at IRISE 2025 and Gold Award at ICIIC 2025 for innovative system and application design.',
    ],
    'aws-responsible-ai' => [
        'title' => 'AWS Flash — Introduction to Responsible AI',
        'issuer' => 'Amazon Web Services (AWS)',
        'date' => '2023 – 2024',
        'category' => 'Cloud & AI Certificate',
        'image' => 'images/certs/aws-responsible-ai.png',
        'pdf' => 'docs/certs/aws-responsible-ai.pdf',
        'skills' => ['Responsible AI', 'Ethical Computing', 'Cloud Fundamentals'],
        'description' => 'Certificate of Completion covering responsible AI principles, fairness, transparency, and safe deployment practices.',
    ],
];

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/education', 'education')->name('education');
Route::view('/experience', 'experience')->name('experience');
Route::view('/projects', 'projects')->name('projects');
Route::view('/contact', 'contact')->name('contact');

Route::view('/skills-involvement', 'skills-involvement')->name('skills.involvement');

Route::get('/certificates', function () use ($certificates) {
    return view('certificates', compact('certificates'));
})->name('certificates.index');

Route::get('/certificate/{slug}', function ($slug) use ($certificates) {
    abort_unless(isset($certificates[$slug]), 404);

    return view('certificate-detail', [
        'cert' => $certificates[$slug],
        'slug' => $slug,
        'allCertificates' => $certificates,
    ]);
})->name('certificate.show');