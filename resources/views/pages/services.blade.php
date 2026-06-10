@extends('layouts.app')
@section('title', 'Layanan — PT Ada Sekata Indonesia')

@section('content')

<div class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i data-feather="chevron-right"></i>
            <span>Layanan</span>
        </div>
        <h1>Layanan Kami</h1>
        <p>Solusi konstruksi dan rekayasa terintegrasi dari perencanaan hingga serah terima</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="service-detail-list">
            @foreach($services as $service)
            <div class="service-detail">
                <div class="service-detail-visual">
                    <i data-feather="{{ $service['icon'] }}"></i>
                </div>
                <div class="service-detail-text">
                    <span class="section-eyebrow">Layanan ASEI</span>
                    <h2>{{ $service['title'] }}</h2>
                    <p>{{ $service['description'] }}</p>
                    <div class="features-list">
                        @foreach($service['features'] as $feature)
                        <div class="feature-item">
                            <span class="feature-dot"></span>
                            {{ $feature }}
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Butuh Layanan yang Tidak Tercantum?</h2>
        <p>Tim kami siap mendiskusikan kebutuhan spesifik proyek Anda.</p>
        <a href="{{ route('contact') }}" class="btn-primary">
            <i data-feather="message-square"></i> Diskusikan Proyek Anda
        </a>
    </div>
</section>

@endsection