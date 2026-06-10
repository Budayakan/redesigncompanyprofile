<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Home page
     */
    public function home()
    {
        $stats = [
            ['number' => '150+', 'label' => 'Proyek Selesai'],
            ['number' => '12+',  'label' => 'Tahun Pengalaman'],
            ['number' => '80+',  'label' => 'Klien Aktif'],
            ['number' => '34',   'label' => 'Provinsi Dijangkau'],
        ];

        $services = [
            [
                'icon'        => 'server',
                'title'       => 'Data Centre',
                'description' => 'Perencanaan dan pembangunan pusat data dengan standar internasional — cooling system, manajemen kabel, UPS/genset, dan sistem pemadam kebakaran otomatis.',
            ],
            [
                'icon'        => 'briefcase',
                'title'       => 'Ruang Perkantoran',
                'description' => 'Desain tata letak ergonomis, pencahayaan optimal, sirkulasi udara sehat, dan material berkualitas untuk mendorong produktivitas tim Anda.',
            ],
            [
                'icon'        => 'shield',
                'title'       => 'Sistem Keamanan',
                'description' => 'Implementasi pengamanan fisik dan siber sesuai standar nasional dan internasional untuk melindungi aset dan infrastruktur klien.',
            ],
            [
                'icon'        => 'tool',
                'title'       => 'MEP & Fabrikasi',
                'description' => 'Layanan Mechanical, Electrical, dan Plumbing terintegrasi dengan tim ahli berpengalaman di bidang konstruksi dan rekayasa.',
            ],
            [
                'icon'        => 'map-pin',
                'title'       => 'Proyek Terpencil',
                'description' => 'Berpengalaman mengerjakan proyek di berbagai wilayah termasuk daerah terpencil dan pulau-pulau terluar Indonesia.',
            ],
            [
                'icon'        => 'users',
                'title'       => 'Konsultasi & Manajemen',
                'description' => 'Manajemen proyek profesional yang memastikan ketepatan jadwal, efisiensi biaya, dan kualitas hasil sesuai ekspektasi klien.',
            ],
        ];

        $partners = ['BUMN', 'Swasta', 'Pemerintah', 'Internasional'];

        return view('pages.home', compact('stats', 'services', 'partners'));
    }

    /**
     * About Us page
     */
    public function about()
    {
        $missions = [
            'Menyediakan layanan konstruksi, fabrikasi, dan MEP yang dirancang secara profesional untuk memenuhi kebutuhan setiap klien.',
            'Melaksanakan setiap proyek dengan mutu terbaik, ketepatan jadwal, dan efisiensi biaya sesuai standar nasional maupun internasional.',
            'Menerapkan budaya kerja berbasis K3 (Keselamatan dan Kesehatan Kerja) serta praktik konstruksi yang ramah lingkungan.',
            'Mengintegrasikan teknologi modern, teknik konstruksi terkini, dan manajemen proyek yang efektif untuk hasil optimal.',
            'Menjalin kemitraan strategis dengan klien, pemasok, dan mitra kerja melalui komunikasi terbuka, transparansi, dan kepercayaan.',
            'Meningkatkan keahlian, dedikasi, dan profesionalisme tim melalui pelatihan berkelanjutan dan pemberdayaan sumber daya manusia.',
        ];

        $team = [
            ['name' => 'Direktur Utama',      'role' => 'Leadership',     'initial' => 'DU'],
            ['name' => 'Manajer Konstruksi',   'role' => 'Engineering',    'initial' => 'MK'],
            ['name' => 'Manajer Data Centre',  'role' => 'Technology',     'initial' => 'MD'],
            ['name' => 'Manajer K3',           'role' => 'Safety',         'initial' => 'MK'],
        ];

        return view('pages.about', compact('missions', 'team'));
    }

    /**
     * Services page
     */
    public function services()
    {
        $services = [
            [
                'title'       => 'Pembangunan Data Centre',
                'description' => 'Kami merancang dan membangun pusat data dengan memenuhi semua persyaratan teknis internasional. Mulai dari cooling system yang andal, manajemen kabel terstruktur, proteksi daya dengan UPS dan genset, hingga sistem pemadam kebakaran otomatis.',
                'features'    => ['Cooling System Tier III/IV', 'Cable Management Terstruktur', 'UPS & Genset Redundant', 'Fire Suppression Otomatis', 'Physical Security 24/7', 'Cyber Security Layer'],
                'icon'        => 'server',
            ],
            [
                'title'       => 'Desain Ruang Perkantoran',
                'description' => 'Kami merancang ruang kerja modern yang ergonomis, nyaman, dan mendorong produktivitas. Setiap elemen — dari pencahayaan hingga sirkulasi udara — dirancang untuk kesehatan dan efisiensi pengguna.',
                'features'    => ['Layout Ergonomis', 'Pencahayaan Optimal', 'Sirkulasi Udara Sehat', 'Material Ramah Lingkungan', 'Smart Office Integration', 'Interior Profesional'],
                'icon'        => 'layout',
            ],
            [
                'title'       => 'MEP (Mechanical, Electrical & Plumbing)',
                'description' => 'Tim MEP kami berpengalaman dalam perencanaan dan instalasi sistem mekanikal, elektrikal, dan plumbing yang terintegrasi untuk bangunan skala kecil hingga besar.',
                'features'    => ['Sistem Mekanikal', 'Instalasi Elektrikal', 'Sistem Plumbing', 'HVAC System', 'Sistem Proteksi Kebakaran', 'Building Automation'],
                'icon'        => 'settings',
            ],
            [
                'title'       => 'Fabrikasi & Konstruksi',
                'description' => 'Layanan fabrikasi dan konstruksi end-to-end dengan standar kualitas tinggi. Kami mengerjakan proyek di seluruh Indonesia termasuk wilayah terpencil dan pulau terluar.',
                'features'    => ['Fabrikasi Baja', 'Konstruksi Beton', 'Pekerjaan Sipil', 'Proyek Remote Area', 'Quality Control Ketat', 'Tepat Waktu & Anggaran'],
                'icon'        => 'tool',
            ],
        ];

        return view('pages.services', compact('services'));
    }

    /**
     * Projects page
     */
    public function projects()
    {
        $projects = [
            ['title' => 'Data Centre Jakarta Selatan',    'category' => 'Data Centre',  'year' => '2024', 'location' => 'Jakarta'],
            ['title' => 'Kantor BUMN Gedung Utama',       'category' => 'Perkantoran',  'year' => '2024', 'location' => 'Jakarta'],
            ['title' => 'Data Centre Tier III Surabaya',  'category' => 'Data Centre',  'year' => '2023', 'location' => 'Surabaya'],
            ['title' => 'MEP Gedung Pemerintah Kaltim',   'category' => 'MEP',          'year' => '2023', 'location' => 'Kalimantan Timur'],
            ['title' => 'Renovasi Perkantoran Bandung',   'category' => 'Perkantoran',  'year' => '2023', 'location' => 'Bandung'],
            ['title' => 'Infrastruktur Pulau Terluar',    'category' => 'Konstruksi',   'year' => '2022', 'location' => 'Maluku'],
        ];

        return view('pages.projects', compact('projects'));
    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     */
    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Here you would send email or save to database
        // Mail::to('info@adasekataindonesia.com')->send(new ContactMail($request->all()));

        return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim. Tim kami akan segera menghubungi Anda.');
    }
}