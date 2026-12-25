<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Support\Str;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Profil & Kelembagaan' => [
                [
                    'q' => 'Kapan Pondok Pesantren Al Hikam berdiri dan siapa pengasuhnya?',
                    'a' => 'Pondok Pesantren Al Hikam dirintis sejak tahun 1996 oleh Drs. KH. M. Nuruddin A. Rahman, SH., dan resmi dibuka pada tahun 2003. Saat ini pesantren diasuh oleh Dewan Pengasuh yang terdiri dari Hj. Khoiriyah Djamil, H. Fathur Rohim A. Rahman, H. Sirojul Umam Nuruddin, dan H. Muhdori A. Rahman.',
                ],
                [
                    'q' => 'Apa visi, misi, dan corak keilmuan (manhaj) pesantren?',
                    'a' => 'Pesantren memadukan IPTEK dan IMTAQ melalui kurikulum formal dan ngaji ala pesantren. Seluruh pendidikan berlandaskan paham Ahlussunnah wal Jama\'ah untuk mencetak santri yang kuat secara agama, berakhlak, serta siap menghadapi tantangan zaman.',
                ],
                [
                    'q' => 'Di mana lokasi lengkap pesantren dan bagaimana akses transportasinya?',
                    'a' => 'Pesantren berlokasi di Jl. Raya Perumnas No. 01, Kelurahan Tunjung, Kecamatan Burneh, Kabupaten Bangkalan, Jawa Timur. Lokasinya berada di jalur utama Burneh sehingga mudah diakses kendaraan pribadi maupun angkutan umum dari arah Kota Bangkalan atau Jembatan Suramadu.',
                ],
                [
                    'q' => 'Apakah pesantren memiliki izin operasional/legalitas resmi?',
                    'a' => 'Ya, pesantren terdaftar resmi dan berstatus aktif di Kementerian Agama RI dengan NSPP 510035260007 (kategori Pontren - Kitab Kuning Pondok Pesantren PSP).',
                ],
            ],
            'Pendidikan & Kurikulum' => [
                [
                    'q' => 'Sistem pendidikan seperti apa yang diterapkan?',
                    'a' => 'Pesantren menggabungkan kurikulum formal pemerintah dengan pendidikan non-formal ala pesantren salafiah, ditambah muatan lokal pelajaran agama Islam.',
                ],
                [
                    'q' => 'Jenjang pendidikan apa saja yang tersedia?',
                    'a' => 'Tersedia PAUD dan TK Al-Qur\'an, Madrasah Diniyah Takmiliyah, SMP, SMA (IPA & IPS), serta SMK (TKR, TKJ, & Bisnis dan Manajemen).',
                ],
                [
                    'q' => 'Bagaimana pembagian waktu antara sekolah formal dan ngaji/diniyah?',
                    'a' => 'Sekolah formal berlangsung pagi hingga siang, lalu dilanjutkan madrasah diniyah pada siang hingga sore atau malam hari sesuai jadwal. Kegiatan tambahan rutin berjalan ba\'da Isya\' sampai pukul 21.00 di luar jadwal madrasah malam.',
                ],
                [
                    'q' => 'Apakah ada program khusus untuk memperdalam ilmu agama atau keterampilan?',
                    'a' => 'Ada. Di bidang agama, program meliputi Tahasshushul Qur\'an, kajian kitab kuning, qiro\'ah, khitabah, rebana, dan kaligrafi. Untuk keterampilan, tersedia kursus bahasa dan komputer, BLK, entrepreneur training, bela diri, serta olahraga.',
                ],
            ],
            'Kehidupan Asrama & Keseharian' => [
                [
                    'q' => 'Seperti apa keseharian santri dari pagi sampai malam?',
                    'a' => 'Hari dimulai dengan salat Subuh berjamaah, ngaji Al-Qur\'an, dan kuliah subuh hingga pukul 06.00, lalu dilanjutkan kerja bakti, makan, dan persiapan sekolah formal. Siang hari diisi salat Dzuhur berjamaah dan madrasah diniyah pukul 14.00–16.00 (atau kegiatan lain jika terjadwal malam), disusul Ashar berjamaah, kerja bakti, makan, dan waktu luang sebelum Maghrib. Malamnya, santri salat Maghrib berjamaah, ngaji Al-Qur\'an, lalu mengikuti kegiatan rutin atau madrasah malam ba\'da Isya\' hingga pukul 21.00.',
                ],
                [
                    'q' => 'Bagaimana urusan makan santri sehari-hari?',
                    'a' => 'Santri putra wajib mengikuti program kos makan dengan pengantaran dua kali sehari (pagi dan sore), sedangkan santri putri dapat memilih antara mengikuti program kos, membeli makan sendiri, atau memasak. Selain itu, di lingkungan pesantren juga tersedia kantin dan koperasi untuk memenuhi kebutuhan sehari-hari.',
                ],
                [
                    'q' => 'Bagaimana aturan izin jika santri ingin keluar pondok, sakit, atau pulang?',
                    'a' => 'Untuk keperluan keluar dekat (seperti ke ATM atau toko depan pondok), izin cukup disampaikan kepada pengurus. Untuk izin pulang, santri wajib menghadap pengasuh dengan membawa kartu izin. Khusus santri putri, aturan perizinan lebih ketat dan harus membawa kartu mahrom (hanya diberikan satu untuk orang tua). Jika santri sakit, pengurus kesehatan akan mendampingi dan membawanya ke Klinik Al Hikam.',
                ],
            ],
            'Tata Tertib & Sambang' => [
                [
                    'q' => 'Apakah santri boleh membawa HP, laptop, atau barang elektronik?',
                    'a' => 'Tidak diperbolehkan. Sebagai gantinya, pesantren menyediakan fasilitas warnet untuk mengerjakan tugas atau menghubungi keluarga, serta layanan telepon pondok sesuai jadwal jika ada keperluan dengan orang tua.',
                ],
                [
                    'q' => 'Apa saja barang yang dilarang dibawa ke pesantren?',
                    'a' => 'Selain HP, laptop, dan perangkat elektronik, santri tidak diperkenankan membawa rokok beserta sejenisnya, perhiasan mahal, serta perlengkapan make up.',
                ],
                [
                    'q' => 'Kapan jadwal sambang (kunjungan wali santri) dan apa saja aturannya?',
                    'a' => 'Sambang diadakan setiap dua minggu sekali dengan jadwal terpisah: pekan pertama hari Jumat untuk santri putri (SMP) dan hari Minggu untuk santri putri (SMA & SMK), lalu pekan berikutnya hari Minggu untuk seluruh santri putra (SMP, SMA, & SMK).',
                ],
            ],
            'Fasilitas Pondok Pesantren' => [
                [
                    'q' => 'Bagaimana layanan kesehatan di lingkungan pesantren, seperti pos kesehatan atau klinik, ketersediaan tenaga medis, dan alur rujukan ke rumah sakit?',
                    'a' => 'Kesehatan santri dipantau melalui pengurus kesehatan di pondok. Jika ada santri yang kurang sehat atau mengalami keluhan medis, pengurus kesehatan akan mendata kondisi santri terlebih dahulu lalu membawanya ke Klinik Al Hikam untuk mendapatkan pemeriksaan.',
                ],
                [
                    'q' => 'Bagaimana sistem keamanan lingkungan pondok, termasuk penjagaan dan akses keluar-masuk area pesantren?',
                    'a' => 'Keamanan pondok dijaga melalui pos penjagaan dan seluruh izin keluar berada di pengurus keamanan. Santri yang keluar harus mendata ke pengurus keamanan untuk memperoleh ID card keluar, serta hanya boleh keluar pada sore hari saja (selain waktu sore tidak diperbolehkan keluar).',
                ],
            ],
        ];

        $catOrder = 1;
        foreach ($data as $categoryName => $items) {
            $category = FaqCategory::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                [
                    'name' => $categoryName,
                    'sort_order' => $catOrder++,
                    'is_active' => true,
                ]
            );
            $faqOrder = 1;
            foreach ($items as $item) {
                Faq::updateOrCreate(
                    ['slug' => Str::slug($item['q'])],
                    [
                        'faq_category_id' => $category->id,
                        'question' => $item['q'],
                        'answer' => $item['a'],
                        'is_published' => true,
                        'sort_order' => $faqOrder++,
                    ]
                );
            }
        }
    }
}