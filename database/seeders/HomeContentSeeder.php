<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        // SETTINGS
        $settings = [
            'site_name'        => 'Jasa Instalasi Jaringan',
            'site_title'       => 'Jasa Instalasi Jaringan — Mikrotik, LAN, WiFi, CCTV',
            'meta_description' => 'Instalasi jaringan LAN/WiFi/CCTV profesional, cepat, dan terjangkau.',
            'hero_title'       => 'JASA INSTALASI JARINGAN',
            'hero_subtitle'    => 'Mikrotik • LAN • WiFi • CCTV',
            'hero_bg'          => '/images/hero.jpg',
            'about_title'      => 'Tentang Kami',
            'about_content'    => 'Kami perusahaan jasa IT berpengalaman di instalasi LAN, WiFi, CCTV & maintenance.',
            'address'          => 'Jl. Contoh Alamat No. 1, Jakarta',
            'phone'            => '0812-130-89300',
            'email'            => 'info@jasainstalasi.com',
            'whatsapp'         => 'https://wa.me/6281213089300',
            'instagram'        => '#',
            'facebook'         => '#',
        ];
        foreach ($settings as $k => $v) {
            DB::table('settings')->updateOrInsert(['key'=>$k], ['value'=>$v]);
        }

        // SERVICES
        $services = [
            ['Jasa Jaringan LAN & WiFi','Jaringan LAN/WiFi untuk kantor/perumahan.'],
            ['Jasa Pasang CCTV + Security','Instalasi CCTV dengan pemantauan 24 jam.'],
            ['Jasa Maintenance Jaringan','Perawatan berkala agar jaringan andal.'],
        ];
        $order = 1;
        foreach ($services as [$title,$excerpt]) {
            DB::table('services')->updateOrInsert(
                ['slug' => Str::slug($title)],
                ['title'=>$title,'excerpt'=>$excerpt,'order'=>$order++,'is_active'=>true,'created_at'=>now(),'updated_at'=>now()]
            );
        }

        // CLIENTS
        $clients = ['BNI Syariah','Daihatsu','Bea Cukai','Kemenkumham'];
        $order = 1;
        foreach ($clients as $name) {
            DB::table('clients')->updateOrInsert(
                ['name'=>$name],
                ['logo'=>null,'url'=>null,'order'=>$order++,'created_at'=>now(),'updated_at'=>now()]
            );
        }

        // Halaman "home" (opsional)
        DB::table('pages')->updateOrInsert(
            ['slug'=>'home'],
            ['title'=>'Selamat Datang','content'=>'<p>Ini konten beranda.</p>','created_at'=>now(),'updated_at'=>now()]
        );
    }
}
