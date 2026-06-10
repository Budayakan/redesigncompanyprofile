@extends('layouts.app')
@section('title', 'Beranda — PT Ada Sekata Indonesia')

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-content">
            <div class="hero-badge">
                <span></span> Perusahaan Konstruksi & Rekayasa Indonesia
            </div>
            <h1 class="hero-title">
                Membangun <em>Infrastruktur</em><br>
                yang Andal & Inovatif
            </h1>
            <p class="hero-desc">
                PT Ada Sekata Indonesia menyediakan solusi terintegrasi untuk pembangunan Data Centre,
                ruang perkantoran modern, dan layanan MEP dengan standar nasional dan internasional.
            </p>
            <div class="hero-actions">
                <a href="{{ route('services') }}" class="btn-primary">
                    <i data-feather="layers"></i> Lihat Layanan
                </a>
                <a href="{{ route('contact') }}" class="btn-outline">
                    <i data-feather="phone"></i> Konsultasi Gratis
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card">
                <div class="hero-card-icon"><i data-feather="server"></i></div>
                <h3>Data Centre</h3>
                <p>Tier III/IV standar internasional</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon"><i data-feather="shield"></i></div>
                <h3>Keamanan</h3>
                <p>Fisik & siber terintegrasi</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon"><i data-feather="tool"></i></div>
                <h3>MEP Expert</h3>
                <p>Mechanical, Electrical & Plumbing</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon"><i data-feather="map-pin"></i></div>
                <h3>Seluruh Indonesia</h3>
                <p>Termasuk wilayah terpencil</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATS BAR ===== --}}
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            @foreach($stats as $stat)
            <div class="stat-item">
                <div class="stat-number">{{ $stat['number'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ===== SERVICES OVERVIEW ===== --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Layanan Kami</span>
            <h2 class="section-title">Solusi Lengkap untuk Kebutuhan Infrastruktur Anda</h2>
            <p class="section-desc">
                Kami menghadirkan layanan konstruksi dan rekayasa end-to-end dengan tim ahli berpengalaman,
                teknologi terkini, dan komitmen terhadap kualitas.
            </p>
        </div>

        <div class="services-grid">
            @foreach($services as $service)
            <div class="service-card">
                <div class="service-icon">
                    <i data-feather="{{ $service['icon'] }}"></i>
                </div>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PARTNER STRIP ===== --}}
<div class="partner-strip">
    <div class="container">
        <div class="partner-inner">
            <span class="partner-label">Melayani</span>
            @foreach($partners as $partner)
            <span class="partner-badge">{{ $partner }}</span>
            @endforeach
        </div>
    </div>
</div>

{{-- ===== CTA ===== --}}
<section class="cta-section">
    <div class="container">
        <h2>Siap Memulai Proyek Anda?</h2>
        <p>
            Konsultasikan kebutuhan infrastruktur Anda dengan tim ahli kami.
            Gratis, tanpa komitmen.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary">
            <i data-feather="send"></i> Hubungi Kami Sekarang
        </a>
    </div>
</section>

@endsection