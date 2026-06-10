@extends('layouts.app')
@section('title', 'Tentang Kami — PT Ada Sekata Indonesia')

@section('content')

<div class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i data-feather="chevron-right"></i>
            <span>Tentang Kami</span>
        </div>
        <h1>Tentang PT Ada Sekata Indonesia</h1>
        <p>Lebih dari satu dekade membangun infrastruktur berkualitas untuk Indonesia</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="about-intro">
            <div class="about-image-block">
                <div class="about-image-main">ASEI</div>
                <div class="about-badge-float">
                    <div class="num">12+</div>
                    <div class="lbl">Tahun Pengalaman</div>
                </div>
            </div>
            <div class="about-text">
                <span class="section-eyebrow">Siapa Kami</span>
                <h2 class="section-title" style="text-align:left; margin-bottom:20px;">
                    PT Ada Sekata Indonesia
                </h2>
                <p style="color:var(--gray-600); font-size:15px; line-height:1.85; margin-bottom:20px;">
                    Kami menyediakan layanan perencanaan dan pembangunan pusat data (data centre) serta ruang perkantoran modern
                    dengan standar keamanan, efisiensi, dan kenyamanan yang tinggi.
                </p>
                <p style="color:var(--gray-600); font-size:15px; line-height:1.85; margin-bottom:20px;">
                    Dalam pembangunan pusat data, kami memastikan desain memenuhi persyaratan teknis seperti sistem pendingin
                    yang andal, manajemen kabel yang rapi, perlindungan daya listrik dengan UPS dan genset, sistem pemadam
                    kebakaran otomatis, serta pengamanan fisik dan siber sesuai standar internasional.
                </p>
                <p style="color:var(--gray-600); font-size:15px; line-height:1.85;">
                    Dengan dukungan tim ahli dan teknologi terkini, kami mampu menghadirkan solusi desain dan konstruksi
                    yang terintegrasi, tepat waktu, serta sesuai anggaran klien.
                </p>
            </div>
        </div>

        {{-- Three pillars --}}
        <div class="services-grid" style="margin-top:80px;">
            <div class="service-card">
                <div class="service-icon"><i data-feather="award"></i></div>
                <h3>Keahlian Rekayasa & Konstruksi</h3>
                <p>Dengan latar belakang kuat di bidang desain, konstruksi, dan instalasi sistem penunjang bangunan, ASEI selalu mengadaptasi teknologi terbaru untuk hasil optimal.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i data-feather="users"></i></div>
                <h3>Kolaborasi Beragam Mitra</h3>
                <p>ASEI menjalin kemitraan dengan perusahaan swasta, BUMN, hingga lembaga pemerintah. Sinergi solid menghasilkan pembangunan berkelanjutan untuk masyarakat luas.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i data-feather="map"></i></div>
                <h3>Jangkauan Seluruh Indonesia</h3>
                <p>Berpengalaman mengerjakan proyek di berbagai wilayah termasuk daerah terpencil dan pulau-pulau terluar, dengan tetap mengedepankan kualitas dan ketepatan waktu.</p>
            </div>
        </div>

        {{-- Vision & Mission --}}
        <div class="vm-grid">
            <div class="vm-box">
                <h3>Visi Kami</h3>
                <p>
                    Menjadi perusahaan konstruksi dan rekayasa terdepan di Indonesia yang dikenal akan
                    <strong>kualitas, inovasi</strong>, dan komitmen terhadap keselamatan kerja serta kepuasan pelanggan.
                </p>
            </div>
            <div class="vm-box">
                <h3>Misi Kami</h3>
                <div class="mission-list">
                    @foreach($missions as $i => $mission)
                    <div class="mission-item">
                        <div class="mission-num">{{ $i + 1 }}</div>
                        <p>{{ $mission }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Bergabung Bersama Ratusan Klien Kami</h2>
        <p>Percayakan proyek infrastruktur Anda kepada tim profesional ASEI.</p>
        <a href="{{ route('contact') }}" class="btn-primary">
            <i data-feather="phone"></i> Konsultasi Sekarang
        </a>
    </div>
</section>

@endsection