<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandingContentSeeder extends Seeder
{
    public function run(): void
    {
        // --- Teks tunggal (hero, tagline, nomor WA, dsb) ---
        $settings = [
            'brand_name'          => 'Rumah Imarah',
            'whatsapp_number'     => '0821-600-6002',
            'whatsapp_link'       => '6282160062',
            'hero_eyebrow'        => "Rumah Pendidikan Qur'an Imarah",
            'hero_title_line1'    => 'Les Privat',
            'hero_title_line2'    => 'Mengaji',
            'hero_ribbon'         => 'Dewasa & Orang Tua',
            'hero_tagline'        => 'Tidak ada kata terlambat untuk belajar ngaji.',
            'program_label'       => "Kelas Belajar Baca Al-Qur'an",
            'program_sub'         => "(Belajar Iqro → Lancar Al-Qur'an)",
            'flex_stamp_text'     => 'Waktu Flexible',
            'moments_title'       => 'Belajar Santai, Langsung di Rumah',
            'moments_desc'        => 'Suasana belajar yang nyaman, akrab, dan tidak terburu-buru — cocok untuk dewasa maupun orang tua yang baru mulai belajar mengaji.',
            'cta_title'           => 'Yuk, mulai belajar mengaji hari ini',
            'cta_desc'            => 'Hubungi kami untuk konsultasi jadwal dan biaya, tanpa ada paksaan.',
            'footer_org_name'     => "Rumah Pendidikan Qur'an Imarah",
            'footer_tagline'      => "Kelas Belajar Baca Al-Qur'an",

            // ---- BARU: foto & lokasi, bisa diedit lewat CRUD "Teks Hero & Umum" ----
            'footer_photo'        => 'site/kantor-imarah.jpg',
            'maps_address'        => 'Rumah Pendidikan Quran Imarah, Palembang',
        ];

        foreach ($settings as $key => $value) {
            DB::table('landing_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        // --- 3 kartu program ---
        DB::table('landing_programs')->truncate();
        DB::table('landing_programs')->insert([
            [
                'icon' => '🎯',
                'title' => 'Target Program',
                'description' => "Belajar membaca Al-Qur'an dari nol, memperbaiki tajwid, lancar Iqro, hingga belajar Tahsin/Tahfidz.",
                'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'icon' => '⚙️',
                'title' => 'Kurikulum',
                'description' => 'Iqro, Tajwid, Tahsin & Murojaah — disusun bertahap sesuai kemampuan masing-masing murid.',
                'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'icon' => '📖',
                'title' => 'Sistem Belajar',
                'description' => 'Ustadz/Ustadzah datang langsung ke rumah. Jam belajar flexible, menyesuaikan kesibukan Anda.',
                'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // --- 3 caption galeri (ikon) ---
        DB::table('landing_moments')->truncate();
        DB::table('landing_moments')->insert([
            [
                'caption' => 'Satu murid, satu bimbingan penuh perhatian',
                'art_type' => 1,
                'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'caption' => 'Mushaf terbuka, tajwid dibenahi pelan-pelan',
                'art_type' => 2,
                'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'caption' => 'Orang tua & anak, belajar bersama',
                'art_type' => 3,
                'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // --- 4 poin "Kenapa Kami" ---
        DB::table('landing_why_points')->truncate();
        DB::table('landing_why_points')->insert([
            [
                'number' => '01',
                'title' => 'Datang ke Rumah',
                'description' => 'Tidak perlu keluar rumah, ustadz yang datang menjemput jadwal Anda.',
                'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'number' => '02',
                'title' => 'Mulai dari Nol',
                'description' => 'Belum bisa mengeja huruf hijaiyah? Tidak masalah, kelas dimulai dari dasar.',
                'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'number' => '03',
                'title' => 'Jam Fleksibel',
                'description' => 'Jadwal menyesuaikan waktu luang Anda, pagi, siang, atau malam.',
                'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'number' => '04',
                'title' => 'Untuk Segala Usia',
                'description' => 'Dirancang khusus untuk dewasa dan orang tua, dengan pendekatan yang sabar.',
                'sort_order' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // --- Foto galeri (BARU, bisa diedit lewat CRUD "Galeri Foto") ---
        DB::table('landing_gallery_photos')->truncate();
        DB::table('landing_gallery_photos')->insert([
            [
                'image_path' => 'gallery/moment-1.jpg',
                'caption'    => "Belajar berdua, saling menyimak bacaan Al-Qur'an",
                'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'image_path' => 'gallery/moment-2.jpg',
                'caption'    => 'Satu pembimbing, beberapa murid, tetap penuh perhatian',
                'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
