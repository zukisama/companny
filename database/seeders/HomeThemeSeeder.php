<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\{Page, Menu, MenuItem, Setting, Post};

class HomeThemeSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Page: Home
        $home = Page::firstOrCreate(
            ['slug' => 'home'],
            [
                'title'   => 'Home',
                'status'  => 'published',
                'content' => '<p>Selamat datang di perusahaan kami.</p>',
            ]
        );

        // 2) Settings (logo, hero, headline, services, about, clients, footer)
        // NOTE: pastikan model Setting punya casts: ['value' => 'array']
        $settings = [
            'site.title'     => 'Jasa Instalasi Jaringan',
            'site.logo_url'  => 'https://i.postimg.cc/7Yg3jv3T/logo-sample-white.png',
            'site.tagline'   => 'Solusi LAN, WiFi, Mikrotik & CCTV',
            'site.home_slug' => 'home',

            'home.hero' => [
                'kicker'   => 'JASA INSTALASI JARINGAN',
                'title'    => 'Mikrotik',
                'subtitle' => 'Desain, implementasi, dan maintenance jaringan bisnis Anda—lebih cepat, aman, dan scalable.',
                'bg'       => 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?q=80&w=1600&auto=format&fit=crop',
                'cta_text' => 'Konsultasi Gratis',
                'cta_url'  => '/kontak',
            ],

            'home.headline' => [
                'title'    => 'JASA INSTALASI <span class="text-blue-600">JARINGAN LAN</span>, WIFI & CCTV',
                'subtitle' => 'Pemasangan dan instalasi jaringan dilakukan oleh tim berpengalaman: rapi, cepat, dan harga transparan.',
            ],

            'home.services' => [
                [
                    'title' => 'Jasa Jaringan LAN & WiFi',
                    'desc'  => 'Perencanaan topologi, kabel/FO, switching, access point, VLAN, captive portal, dan optimasi coverage.',
                    'link'  => '/layanan#lan-wifi',
                    'img'   => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title' => 'Jasa Pasang CCTV + Security',
                    'desc'  => 'CCTV IP/analog, NVR, akses jarak jauh, integrasi internet dedicated, dan alert 24 jam.',
                    'link'  => '/layanan#cctv',
                    'img'   => 'https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?q=80&w=800&auto=format&fit=crop',
                ],
                [
                    'title' => 'Jasa Maintenance Jaringan',
                    'desc'  => 'Monitoring, audit konfigurasi, hardening Mikrotik/Fortigate, dan on-call perjanjian SLA.',
                    'link'  => '/layanan#maintenance',
                    'img'   => 'https://images.unsplash.com/photo-1556157382-97eda2d62296?q=80&w=800&auto=format&fit=crop',
                ],
            ],

            'home.about' => [
                'title' => 'TENTANG KAMI',
                'lead'  => 'Kami membantu bisnis membangun jaringan yang stabil, aman, dan mudah di-scale.',
                'body'  => '<ul class="list-disc pl-5 space-y-1">
                    <li>Garansi jasa 1 tahun</li>
                    <li>Pengerjaan rapi dan dokumentasi lengkap</li>
                    <li>Tim berpengalaman > 12 tahun</li>
                    <li>Best practice: VLAN, QoS, ACL, VPN, monitoring</li>
                </ul>',
                'image' => 'https://images.unsplash.com/photo-1552581234-26160f608093?q=80&w=1200&auto=format&fit=crop',
            ],

            'home.clients' => [
                ['name' => 'Sinar Mas',     'logo' => 'https://i.postimg.cc/6pq3jXFF/logo1.png', 'url' => '#'],
                ['name' => 'Astra',         'logo' => 'https://i.postimg.cc/XY7b2Qyg/logo2.png', 'url' => '#'],
                ['name' => 'DEN',           'logo' => 'https://i.postimg.cc/MTv0D3kK/logo3.png', 'url' => '#'],
                ['name' => 'Telkom Akses',  'logo' => 'https://i.postimg.cc/BQb1mtbq/logo4.png', 'url' => '#'],
                ['name' => 'Panasonic',     'logo' => 'https://i.postimg.cc/5NBhWP2b/logo5.png', 'url' => '#'],
                ['name' => 'Healthcare',    'logo' => 'https://i.postimg.cc/MG6X1KJz/logo6.png', 'url' => '#'],
            ],

            'footer.contact' => [
                'address' => 'Jl. Contoh Alamat No.12, Bekasi, 17124',
                'phone'   => '0812-130-8830',
                'email'   => 'info@jasainstalasi.id',
            ],
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        // 3) Menu "Main" + items
        $menu  = Menu::firstOrCreate(['name' => 'Main']);
        $items = [
            ['title' => 'Home',        'page_id' => $home->id, 'sort_order' => 0],
            ['title' => 'Network',     'url'     => '/layanan#lan-wifi',    'sort_order' => 1],
            ['title' => 'CCTV',        'url'     => '/layanan#cctv',        'sort_order' => 2],
            ['title' => 'Maintenance', 'url'     => '/layanan#maintenance', 'sort_order' => 3],
            ['title' => 'Contact',     'url'     => '/kontak',              'sort_order' => 4],
            ['title' => 'Artikel',     'url'     => '/blog',                'sort_order' => 5],
        ];

        foreach ($items as $it) {
            MenuItem::updateOrCreate(
                ['menu_id' => $menu->id, 'title' => $it['title']],
                $it + ['target' => $it['target'] ?? '_self']
            );
        }

        // 4) Contoh 1 posting
        Post::firstOrCreate(
            ['slug' => 'selamat-datang'],
            [
                'user_id'      => 1, // pastikan user id 1 ada (akunmu)
                'title'        => 'Selamat Datang',
                'status'       => 'published',
                'published_at' => Carbon::now(),
                'excerpt'      => 'Perkenalan singkat layanan kami.',
                'content'      => '<p>Artikel contoh pertama.</p>',
            ]
        );
    }
}
