@extends('layouts.app')
@section('title', 'Proyek — PT Ada Sekata Indonesia')

@section('content')

<div class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i data-feather="chevron-right"></i>
            <span>Proyek</span>
        </div>
        <h1>Portofolio Proyek</h1>
        <p>Rekam jejak proyek yang telah kami selesaikan di seluruh penjuru Indonesia</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="projects-grid">
            @foreach($projects as $project)
            <div class="project-card">
                <div class="project-thumb">
                    <span class="project-category-badge">{{ $project['category'] }}</span>
                    <i data-feather="briefcase"></i>
                </div>
                <div class="project-info">
                    <h3>{{ $project['title'] }}</h3>
                    <div class="project-meta">
                        <span>
                            <i data-feather="map-pin"></i>
                            {{ $project['location'] }}
                        </span>
                        <span>
                            <i data-feather="calendar"></i>
                            {{ $project['year'] }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Jadilah Bagian dari Daftar Proyek Sukses Kami</h2>
        <p>Kami siap mengerjakan proyek Anda dengan standar kualitas tertinggi.</p>
        <a href="{{ route('contact') }}" class="btn-primary">
            <i data-feather="arrow-right"></i> Mulai Proyek Bersama Kami
        </a>
    </div>
</section>

@endsection