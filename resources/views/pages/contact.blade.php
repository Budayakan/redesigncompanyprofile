@extends('layouts.app')
@section('title', 'Kontak — PT Ada Sekata Indonesia')

@section('content')

<div class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i data-feather="chevron-right"></i>
            <span>Kontak</span>
        </div>
        <h1>Hubungi Kami</h1>
        <p>Kami siap menjawab pertanyaan dan mendiskusikan kebutuhan proyek Anda</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Mari Bicara Tentang Proyek Anda</h2>
                <p>
                    Tim profesional ASEI siap membantu Anda merencanakan dan mewujudkan
                    infrastruktur impian. Hubungi kami melalui form di samping atau kontak di bawah ini.
                </p>

                <div class="contact-items">
                    <div class="contact-item">
                        <div class="contact-item-icon"><i data-feather="map-pin"></i></div>
                        <div class="contact-item-text">
                            <strong>Alamat Kantor</strong>
                            <span>Jakarta, Indonesia</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon"><i data-feather="phone"></i></div>
                        <div class="contact-item-text">
                            <strong>Telepon</strong>
                            <span>+62 21 XXXX XXXX</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon"><i data-feather="mail"></i></div>
                        <div class="contact-item-text">
                            <strong>Email</strong>
                            <span>info@adasekataindonesia.com</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon"><i data-feather="clock"></i></div>
                        <div class="contact-item-text">
                            <strong>Jam Operasional</strong>
                            <span>Senin – Jumat, 08.00 – 17.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrap">
                <h3>Kirim Pesan</h3>

                @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" novalidate>
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama Lengkap <span style="color:red">*</span></label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama Anda"
                                   required>
                            @error('name')
                            <span style="color:red;font-size:12px">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email <span style="color:red">*</span></label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="email@anda.com"
                                   required>
                            @error('email')
                            <span style="color:red;font-size:12px">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="+62 8xx xxxx xxxx">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subjek <span style="color:red">*</span></label>
                            <select id="subject" name="subject" required>
                                <option value="">Pilih subjek...</option>
                                <option value="Data Centre" {{ old('subject') == 'Data Centre' ? 'selected' : '' }}>Pembangunan Data Centre</option>
                                <option value="Perkantoran" {{ old('subject') == 'Perkantoran' ? 'selected' : '' }}>Desain Ruang Perkantoran</option>
                                <option value="MEP" {{ old('subject') == 'MEP' ? 'selected' : '' }}>Layanan MEP</option>
                                <option value="Konstruksi" {{ old('subject') == 'Konstruksi' ? 'selected' : '' }}>Konstruksi Umum</option>
                                <option value="Lainnya" {{ old('subject') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('subject')
                            <span style="color:red;font-size:12px">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan <span style="color:red">*</span></label>
                        <textarea id="message" name="message"
                                  placeholder="Ceritakan kebutuhan proyek Anda..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                        <span style="color:red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="form-submit">
                        Kirim Pesan <i data-feather="send" style="display:inline;width:16px;height:16px;margin-left:8px;vertical-align:middle;"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection