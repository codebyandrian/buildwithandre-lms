<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ExtraCoursesSeeder extends Seeder
{
    public function run(): void
    {
        $mentor = User::where('role', 'mentor')->first() ?? User::first();

        $webDev = Category::firstOrCreate(
            ['slug' => 'web-development'],
            ['name' => 'Web Development']
        );

        $uiUx = Category::firstOrCreate(
            ['slug' => 'ui-ux-design'],
            ['name' => 'UI/UX Design']
        );

        $courses = [
            [
                'title' => 'Full-Stack React & Tailwind CSS Modern Dashboard',
                'category_id' => $webDev->id,
                'level' => 'intermediate',
                'description' => 'Bangun antarmuka admin dashboard modern menggunakan React komponen modular dan Tailwind CSS.',
                'lessons' => [
                    [
                        'title' => 'Arsitektur Komponen Atomic Design di React',
                        'video_url' => null,
                        'content' => "Dalam pengembangan aplikasi frontend berskala menengah hingga besar, menyusun seluruh tampilan dalam satu file komponen akan menyulitkan pemeliharaan kode. Pendekatan Atomic Design membagi antarmuka menjadi hierarki yang terstruktur:\n\n1. Elements (Atoms): Komponen terkecil yang tidak bisa dipecah lagi, seperti Button, Input, Badge, dan Label.\n2. Fragments (Molecules): Gabungan beberapa element yang membentuk satu unit fungsi kecil, misalnya FormField (Label + Input + ErrorMessage) atau SearchBar.\n3. Organisms: Blok antarmuka kompleks yang berdiri sendiri, seperti Navbar, Sidebar navigasi, atau Kartu Statistik.\n4. Layouts & Pages: Kerangka tata letak utama yang menggabungkan seluruh organism menjadi halaman utuh.\n\nDengan memisahkan state logika dari komponen tampilan (presentational components), setiap bagian UI dapat diuji dan digunakan ulang di berbagai halaman dashboard.",
                    ],
                    [
                        'title' => 'Implementasi Grid Responsif & Dark Mode dengan Tailwind CSS',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Pada sesi praktik ini kita membangun tata letak Bento Grid 12-kolom menggunakan utilitas CSS Grid pada Tailwind (grid-cols-1 md:grid-cols-12 gap-6) serta mengatur transisi warna halus saat pengguna berpindah tema.",
                    ],
                    [
                        'title' => 'Integrasi REST API & Manajemen State Asynchronous',
                        'video_url' => null,
                        'content' => "Saat menghubungkan dashboard React dengan backend REST API, setiap permintaan HTTP memiliki tiga siklus utama yang wajib ditangani di antarmuka: Loading State, Success State, dan Error State.\n\n- Gunakan Skeleton Loader selama proses pengambilan data berlangsung agar tata letak halaman tidak bergeser (Layout Shift).\n- Simpan token autentikasi secara aman dan sisipkan pada header Authorization: Bearer <token> di setiap request terproteksi.\n- Tangani kode status HTTP 401 (Unauthorized) dengan mengarahkan pengguna kembali ke halaman login secara otomatis, serta tampilkan pesan validasi yang ramah saat terjadi error 422.",
                    ],
                ],
            ],
            [
                'title' => 'Figma UI/UX Design System & Prototyping dari Nol',
                'category_id' => $uiUx->id,
                'level' => 'beginner',
                'description' => 'Pelajari cara menyusun design token, auto-layout, komponen interaktif, hingga handoff ke developer.',
                'lessons' => [
                    [
                        'title' => 'Fondasi Design Token: Warna, Tipografi, dan Spacing Scale',
                        'video_url' => null,
                        'content' => "Design System yang konsisten dimulai dari penetapan Design Token sebelum menggambar satu pun layar aplikasi:\n\n1. Skala Warna Semantik: Pisahkan warna mentah (Primitive) dari peran fungsionalnya (Semantic), seperti Primary Action (#0071E3), Surface Background (#F5F7FA), Primary Text (#1D1D1F), dan Muted Text (#6E6E73). Pastikan rasio kontras teks memenuhi standar aksesibilitas WCAG AA minimal 4.5:1.\n2. Hierarki Tipografi: Tetapkan skala ukuran font yang jelas antara Display Heading, Section Title, Body Copy, dan Caption.\n3. Sistem Kelipatan 4pt/8pt: Gunakan kelipatan 4px atau 8px untuk seluruh padding, margin, dan jarak antar elemen agar ritme visual terjaga di berbagai ukuran layar.",
                    ],
                    [
                        'title' => 'Menguasai Auto-Layout & Component Variants di Figma',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Praktik membuat komponen tombol dan kartu dinamis menggunakan fitur Auto-Layout, Min/Max Width, serta properti Variants (Default, Hover, Disabled) yang siap digunakan ulang.",
                    ],
                    [
                        'title' => 'Checklist Developer Handoff & Dokumentasi Spesifikasi',
                        'video_url' => null,
                        'content' => "Proses handoff yang baik menjembatani desainer dan frontend developer tanpa miskomunikasi:\n\n- Beri penamaan layer dan frame secara deskriptif (hindari nama bawaan seperti Frame 421 atau Rectangle 19).\n- Sertakan seluruh kondisi antarmuka (Empty State saat data kosong, Loading State, dan Error State), bukan hanya tampilan ideal.\n- Ekspor aset ikon dalam format vektor SVG agar tetap tajam pada layar beresolusi tinggi (Retina Display).",
                    ],
                ],
            ],
            [
                'title' => 'Laravel Sanctum & Role-Based Access Control (RBAC)',
                'category_id' => $webDev->id,
                'level' => 'intermediate',
                'description' => 'Amankan endpoint REST API dengan token autentikasi, middleware role, dan rate limiting.',
                'lessons' => [
                    [
                        'title' => 'Cara Kerja Personal Access Token pada Laravel Sanctum',
                        'video_url' => null,
                        'content' => "Laravel Sanctum menyediakan sistem autentikasi berbasis token yang ringan untuk SPA (Single Page Application), aplikasi mobile, maupun REST API standar.\n\nAlur kerjanya meliputi:\n1. Pengguna mengirimkan kredensial (email & password) ke endpoint POST /api/auth/login.\n2. Server memverifikasi hash password menggunakan Hash::check(). Jika valid, server memanggil \$user->createToken('auth_token')->plainTextToken.\n3. Token mentah dikirimkan ke klien satu kali saat login, sementara di tabel personal_access_tokens database yang tersimpan adalah nilai hash SHA-256 demi keamanan.\n4. Pada request berikutnya, klien menyertakan header Authorization: Bearer <token> yang otomatis divalidasi oleh middleware auth:sanctum.",
                    ],
                    [
                        'title' => 'Membuat Custom Middleware Role (Admin, Mentor, Student)',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Video panduan membuat middleware pembatasan hak akses berbasis kolom role pada tabel users serta mengujinya menggunakan Postman.",
                    ],
                    [
                        'title' => 'Melindungi API dengan Rate Limiting & Throttle',
                        'video_url' => null,
                        'content' => "Endpoint publik maupun autentikasi rentan terhadap serangan brute-force dan spam request jika tidak dibatasi.\n\nDi Laravel, kita dapat mengatur batas permintaan per menit menggunakan RateLimiter::for() di AppServiceProvider:\n- Terapkan batas ketat (misalnya 5–10 percobaan per menit) pada endpoint login dan register.\n- Terapkan batas standar (misalnya 60 request per menit berbasis user ID atau alamat IP) pada endpoint katalog dan transaksi.\n- Ketika batas terlampaui, Laravel otomatis mengembalikan respons HTTP 429 Too Many Requests beserta header Retry-After.",
                    ],
                ],
            ],
            [
                'title' => 'Mobile App UI Design dengan Gaya Clean Minimalist',
                'category_id' => $uiUx->id,
                'level' => 'beginner',
                'description' => 'Merancang antarmuka aplikasi mobile iOS & Android yang bersih, ergonomis, dan ramah pengguna.',
                'lessons' => [
                    [
                        'title' => 'Prinsip Ergonomi Jempol (Thumb Zone) & Target Sentuh',
                        'video_url' => null,
                        'content' => "Berbeda dengan desktop yang menggunakan kursor presisi, aplikasi mobile dioperasikan menggunakan jari pada layar sentuh:\n\n1. Ukuran Target Sentuh Minimal: Pastikan area klik tombol utama minimal berukuran 44x44 pt (standar Apple HIG) atau 48x48 dp (Material Design) agar tidak salah tekan.\n2. Penempatan Navigasi Utama: Letakkan menu navigasi primer dan tombol aksi utama (Primary CTA) di area bawah layar yang mudah dijangkau ibu jari saat menggenggam ponsel satu tangan.\n3. Kejelasan Hierarki Kartu: Gunakan sudut membulat lembut, ruang kosong (whitespace) yang cukup, dan batasi maksimal 2–3 informasi utama per kartu.",
                    ],
                    [
                        'title' => 'Merancang Bottom Tab Bar & Sheet Modal Gaya iOS',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Tutorial merancang navigasi bawah dengan efek latar buram (backdrop blur) dan modal bottom sheet di Figma.",
                    ],
                    [
                        'title' => 'Desain Formulir Mobile yang Bebas Friksi',
                        'video_url' => null,
                        'content' => "Pengisian formulir di layar kecil sering menjadi titik tertinggi pengguna meninggalkan aplikasi. Terapkan teknik berikut untuk mempercepat pengisian:\n\n- Tampilkan label input secara permanen di atas kolom (hindari mengandalkan placeholder saja karena hilang saat diketik).\n- Sesuaikan tipe keyboard perangkat dengan jenis data (keyboard numerik untuk nomor telepon/OTP, keyboard email untuk alamat surel).\n- Berikan validasi inline seketika (real-time feedback) dengan pesan kesalahan yang jelas dan solutif.",
                    ],
                ],
            ],
            [
                'title' => 'Optimasi Query MySQL & Indexing untuk Skala Besar',
                'category_id' => $webDev->id,
                'level' => 'advanced',
                'description' => 'Tingkatkan performa aplikasi backend dengan analisis EXPLAIN, composite index, dan relasi efisien.',
                'lessons' => [
                    [
                        'title' => 'Memahami Cara Kerja B-Tree Index & Analisis EXPLAIN',
                        'video_url' => null,
                        'content' => "Tanpa index, MySQL harus melakukan Full Table Scan (membaca seluruh baris tabel dari awal hingga akhir) setiap kali mengeksekusi klausa WHERE atau JOIN.\n\nDengan menambahkan B-Tree Index pada kolom yang sering dicari atau diurutkan:\n- Waktu pencarian turun drastis dari kompleksitas linear O(n) menjadi logaritmik O(log n).\n- Gunakan perintah EXPLAIN SELECT ... untuk memeriksa kolom 'type' (hindari nilai ALL pada tabel besar) dan pastikan kolom 'key' menggunakan index yang tepat.\n- Hindari menambahkan index secara berlebihan pada kolom yang jarang difilter karena setiap operasi INSERT dan UPDATE harus ikut memperbarui struktur index.",
                    ],
                    [
                        'title' => 'Mengatasi Masalah N+1 Query di Eloquent ORM Laravel',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Studi kasus mendeteksi query berulang dalam perulangan relasi Eloquent dan menyelesaikannya menggunakan Eager Loading (with dan withCount).",
                    ],
                    [
                        'title' => 'Strategi Composite Index & Leftmost Prefix Rule',
                        'video_url' => null,
                        'content' => "Ketika query sering memfilter dua atau lebih kolom sekaligus (misalnya WHERE category_id = ? AND level = ?), Composite Index jauh lebih efektif dibanding dua single-column index terpisah.\n\nPerhatikan aturan Leftmost Prefix:\n- Jika membuat index gabungan pada (category_id, level, created_at), MySQL dapat memanfaatkannya untuk filter (category_id) saja, (category_id, level), maupun ketiganya sekaligus.\n- Namun index tersebut tidak akan terpakai jika query hanya memfilter kolom 'level' tanpa menyertakan kolom paling kiri yaitu 'category_id'.",
                    ],
                ],
            ],
            [
                'title' => 'Micro-Interactions & UX Writing untuk Produk Digital',
                'category_id' => $uiUx->id,
                'level' => 'intermediate',
                'description' => 'Ciptakan pengalaman pengguna yang intuitif lewat transisi halus dan teks antarmuka yang jelas.',
                'lessons' => [
                    [
                        'title' => 'Kaidah UX Writing: Jelas, Ringkas, dan Membantu',
                        'video_url' => null,
                        'content' => "Teks pada antarmuka (microcopy) berperan memandu pengguna menyelesaikan tugas tanpa kebingungan:\n\n1. Gunakan Kata Kerja Aktif pada Tombol: Ganti label generik seperti 'OK' atau 'Submit' dengan tindakan spesifik seperti 'Simpan Perubahan' atau 'Unduh Sertifikat PDF'.\n2. Hindari Istilah Teknis yang Membingungkan: Alih-alih menampilkan 'Error 500 Internal Server Exception', tulis pesan yang menenangkan seperti 'Koneksi sedang terganggu, silakan coba beberapa saat lagi'.\n3. Jaga Konsistensi Istilah: Jika menggunakan kata 'Masuk' di halaman utama, gunakan kata yang sama di seluruh aplikasi dan hindari mencampurnya dengan 'Sign In' atau 'Log In'.",
                    ],
                    [
                        'title' => 'Merancang Transisi & Umpan Balik Visual yang Bermakna',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Penerapan durasi animasi standar (150ms–300ms) dan kurva easing alami agar interaksi terasa responsif tanpa memperlambat pengguna.",
                    ],
                    [
                        'title' => 'Merancang Empty State yang Mendorong Aksi Pengguna',
                        'video_url' => null,
                        'content' => "Halaman kosong saat pengguna baru pertama kali masuk merupakan peluang edukasi yang krusial:\n\n- Jelaskan secara singkat manfaat fitur yang akan muncul di area tersebut.\n- Sertakan satu tombol aksi utama (Call to Action) yang langsung membawa pengguna melakukan langkah pertama, misalnya 'Jelajahi Katalog Kelas' pada dashboard belajar yang masih kosong.",
                    ],
                ],
            ],
            [
                'title' => 'Automated Testing di Laravel dengan PHPUnit',
                'category_id' => $webDev->id,
                'level' => 'intermediate',
                'description' => 'Tulis feature test dan unit test otomatis untuk menjamin stabilitas API sebelum rilis produksi.',
                'lessons' => [
                    [
                        'title' => 'Perbedaan Unit Test vs Feature Test pada Arsitektur API',
                        'video_url' => null,
                        'content' => "Pengujian otomatis memastikan perubahan kode baru tidak merusak fitur yang sudah berjalan sebelumnya (regression):\n\n- Unit Test: Menguji satu fungsi atau class terisolasi secara spesifik tanpa menyentuh database maupun siklus HTTP penuh (misalnya menghitung persentase progres belajar atau format kode sertifikat).\n- Feature Test: Menguji alur lengkap dari sisi pengguna melalui simulasi HTTP request (\$this->postJson('/api/auth/login', ...)), memverifikasi status respons (200, 201, 401, 403), struktur JSON, hingga perubahan data di database menggunakan trait RefreshDatabase.",
                    ],
                    [
                        'title' => 'Menulis Feature Test Lengkap untuk Autentikasi & RBAC',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Praktik membuat skenario pengujian login, validasi token Sanctum, dan memastikan student tidak bisa mengakses endpoint khusus mentor.",
                    ],
                    [
                        'title' => 'Pola Arrange-Act-Assert (AAA) agar Kode Test Mudah Dibaca',
                        'video_url' => null,
                        'content' => "Setiap skenario pengujian yang rapi selalu mengikuti tiga tahap berurutan:\n\n1. Arrange: Siapkan data awal menggunakan Model Factory (misalnya membuat 1 user mentor, 1 kelas, dan 3 materi).\n2. Act: Jalankan aksi utama yang ingin diuji, seperti memanggil endpoint penyelesaian materi.\n3. Assert: Verifikasi seluruh ekspektasi hasil, mulai dari kode status HTTP assertStatus(200), struktur payload assertJsonStructure(), hingga memastikan record baru masuk ke tabel certificates via assertDatabaseHas().",
                    ],
                ],
            ],
            [
                'title' => 'Membangun Dokumentasi OpenAPI Otomatis dengan Scramble',
                'category_id' => $webDev->id,
                'level' => 'beginner',
                'description' => 'Hasilkan dokumentasi API interaktif secara otomatis langsung dari struktur controller dan request Laravel.',
                'lessons' => [
                    [
                        'title' => 'Standar Spesifikasi OpenAPI 3.1 dalam Pengembangan REST API',
                        'video_url' => null,
                        'content' => "OpenAPI adalah standar industri terbuka untuk mendeskripsikan kontrak komunikasi REST API secara terstruktur sehingga mudah dipahami oleh tim frontend maupun sistem eksternal.\n\nSebuah dokumen OpenAPI mencakup:\n- Daftar seluruh path endpoint beserta metode HTTP (GET, POST, PUT, DELETE).\n- Skema parameter query, path parameter, dan body request beserta aturan tipe datanya.\n- Contoh struktur respons sukses maupun respons error lengkap dengan kode status HTTP.\n- Skema keamanan autentikasi seperti Bearer Token.",
                    ],
                    [
                        'title' => 'Konfigurasi Dedoc Scramble & Fitur Try-It-Out di Browser',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Cara menginstal Dedoc Scramble di Laravel, menambahkan FormRequest agar skema parameter terbaca otomatis, serta menguji endpoint langsung dari /docs/api.",
                    ],
                    [
                        'title' => 'Menyusun Struktur JSON Response yang Konsisten (Envelope Pattern)',
                        'video_url' => null,
                        'content' => "Konsistensi format respons API sangat mempermudah frontend dalam mengolah data di seluruh halaman:\n\n- Gunakan struktur pembungkus yang seragam untuk setiap endpoint, misalnya memuat properti 'success' (boolean), 'message' (string), dan 'data' (object/array).\n- Pastikan tipe data field selalu konsisten (misalnya lessons_count selalu berupa integer, bukan string pada satu endpoint dan integer pada endpoint lainnya).",
                    ],
                ],
            ],
            [
                'title' => 'UX Research & Usability Testing Studi Kasus E-Commerce',
                'category_id' => $uiUx->id,
                'level' => 'intermediate',
                'description' => 'Validasi desain melalui user interview, wireframe testing, dan analisis perilaku pengguna.',
                'lessons' => [
                    [
                        'title' => 'Menyusun Skenario Tugas pada Moderated Usability Testing',
                        'video_url' => null,
                        'content' => "Usability Testing bertujuan mengamati secara langsung bagaimana pengguna nyata berinteraksi dengan prototipe sebelum masuk tahap pengembangan kode:\n\n1. Buat Skenario Kontekstual: Hindari memberi instruksi teknis seperti 'Klik tombol biru di kanan atas'. Berikan tujuan nyata seperti 'Bayangkan Anda ingin mencari kelas Laravel tingkat menengah dan mendaftar ke kelas tersebut'.\n2. Terapkan Metode Think-Aloud: Minta partisipan menyuarakan apa yang mereka pikirkan dan harapkan saat melihat setiap elemen layar.\n3. Catat Titik Friksi: Perhatikan bagian mana partisipan ragu, salah klik, atau membutuhkan waktu terlalu lama untuk menemukan informasi.",
                    ],
                    [
                        'title' => 'Mengolah Temuan Riset dengan Affinity Diagram',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Langkah mengelompokkan catatan hasil wawancara pengguna menjadi pola masalah utama dan prioritas perbaikan desain.",
                    ],
                    [
                        'title' => 'Mengukur Keberhasilan Desain dengan Metrik Task Success & SEQ',
                        'video_url' => null,
                        'content' => "Agar evaluasi desain bersifat objektif dan terukur, gunakan dua metrik dasar berikut:\n\n- Task Completion Rate: Persentase partisipan yang berhasil menyelesaikan tugas tanpa bantuan moderator.\n- Single Ease Question (SEQ): Satu pertanyaan singkat di akhir setiap skenario dengan skala 1 (sangat sulit) hingga 7 (sangat mudah) untuk mengukur tingkat kemudahan alur yang dirasakan pengguna.",
                    ],
                ],
            ],
            [
                'title' => 'Generate Laporan & Sertifikat PDF Dinamis dengan DomPDF',
                'category_id' => $webDev->id,
                'level' => 'beginner',
                'description' => 'Rancang template sertifikat dan invoice beresolusi tinggi dengan kode verifikasi unik otomatis.',
                'lessons' => [
                    [
                        'title' => 'Aturan Layout CSS Khusus Rendering PDF di DomPDF',
                        'video_url' => null,
                        'content' => "Engine rendering HTML-to-PDF seperti DomPDF memiliki karakteristik berbeda dibanding browser modern seperti Chrome:\n\n1. Gunakan Ukuran Halaman Eksplisit: Atur orientasi dan ukuran kertas melalui aturan @page { size: A4 landscape; margin: 0; } di dalam tag style template Blade.\n2. Hindari Flexbox & CSS Grid Kompleks: Untuk tata letak multi-kolom yang presisi dan stabil saat dicetak ke PDF, gunakan struktur tabel HTML tradisional (display: table / table-cell) atau positioning absolut yang terukur.\n3. Gunakan Path Lokal untuk Gambar: Pastikan logo atau stempel menggunakan helper public_path('images/logo.png') agar file terbaca langsung dari sistem berkas server tanpa menunggu request HTTP.",
                    ],
                    [
                        'title' => 'Membuat Endpoint Download PDF & Streaming File di Laravel',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Praktik merender view Blade menjadi dokumen PDF menggunakan facade Pdf::loadView() dan mengirimkannya sebagai file unduhan ke browser.",
                    ],
                    [
                        'title' => 'Membangun Sistem Kode Verifikasi Sertifikat Unik',
                        'video_url' => null,
                        'content' => "Setiap sertifikat yang diterbitkan secara digital memerlukan mekanisme validasi publik agar keasliannya dapat dipertanggungjawabkan:\n\n- Hasilkan kode unik berformat terstruktur saat progres kelas mencapai 100%, misalnya kombinasi prefix instansi, tahun terbit, dan string acak alfanumerik (contoh: BWA-2026-7HDOCV).\n- Simpan pemetaan kode tersebut beserta ID user, ID kelas, dan waktu penerbitan di database.\n- Sediakan halaman dan endpoint verifikasi publik yang dapat memeriksa kode tersebut tanpa perlu login.",
                    ],
                ],
            ],
            [
                'title' => 'Design Bento Grid & Glassmorphism di Figma',
                'category_id' => $uiUx->id,
                'level' => 'advanced',
                'description' => 'Eksplorasi tren visual modern ala Apple iOS untuk landing page dan presentasi produk digital.',
                'lessons' => [
                    [
                        'title' => 'Anatomi Tata Letak Bento Grid yang Seimbang',
                        'video_url' => null,
                        'content' => "Terinspirasi dari kotak makan Jepang dan halaman pengenalan fitur Apple, Bento Grid menyusun informasi ke dalam blok-blok persegi panjang dengan ukuran bervariasi yang saling mengunci:\n\n1. Variasikan Proporsi Kartu: Kombinasikan kartu lebar (7 kolom) dengan kartu ringkas (5 kolom) agar ritme visual terasa dinamis dan tidak monoton.\n2. Konsistensi Border Radius: Gunakan sudut membulat yang seragam di seluruh kartu (misalnya 28px untuk kartu luar dan 16px–20px untuk elemen di dalamnya).\n3. Satu Fokus Per Kartu: Setiap kotak cukup menonjolkan satu fitur utama disertai satu pratinjau komponen UI mini yang mendukung.",
                    ],
                    [
                        'title' => 'Teknik Background Blur & Subtle Border ala iOS',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Cara mengatur lapisan transparansi putih, efek Background Blur, dan garis tepi tipis 1px agar komponen kaca buram tetap terbaca jelas.",
                    ],
                    [
                        'title' => 'Menjaga Keterbacaan & Performa Render pada Efek Transparansi',
                        'video_url' => null,
                        'content' => "Penggunaan efek transparansi dan bayangan yang berlebihan dapat menurunkan keterbacaan teks maupun performa browser:\n\n- Pastikan lapisan di belakang teks memiliki kontras yang cukup atau tambahkan lapisan gradasi tipis di atas gambar sebelum meletakkan teks.\n- Batasi penggunaan backdrop-blur hanya pada elemen navigasi melayang (sticky navbar) dan kartu sorotan utama.",
                    ],
                ],
            ],
            [
                'title' => 'Arsitektur Modular Blade & Alpine.js Tanpa Ribet',
                'category_id' => $webDev->id,
                'level' => 'beginner',
                'description' => 'Pecah tampilan frontend Laravel menjadi komponen bersih yang ringan dan mudah dipelihara.',
                'lessons' => [
                    [
                        'title' => 'Memecah Monolithic View Menjadi Partial Section Blade',
                        'video_url' => null,
                        'content' => "File Blade yang berisi ribuan baris kode HTML dalam satu berkas sangat rawan konflik dan sulit disunting saat melakukan revisi tampilan.\n\nDengan memecah halaman utama menjadi direktori modular seperti resources/views/home/sections/:\n- File induk home/index.blade.php cukup berisi susunan @include('home.sections.hero'), @include('home.sections.features'), dan seterusnya.\n- Setiap bagian memiliki tanggung jawab visual tersendiri sehingga proses pembaruan desain atau urutan section dapat dilakukan dalam hitungan detik.",
                    ],
                    [
                        'title' => 'Mengelola Stack Script (@push & @stack) di Master Layout',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Cara menyisipkan skrip JavaScript spesifik per halaman ke bagian bawah layout utama menggunakan direktif @push('scripts').",
                    ],
                    [
                        'title' => 'Konsumsi Fetch API Bersih dengan Helper Terpusat',
                        'video_url' => null,
                        'content' => "Daripada menulis ulang konfigurasi header Accept: application/json dan penyisipan Bearer token di setiap halaman Blade, buat satu fungsi pembungkus terpusat seperti apiFetch(endpoint, options) pada master layout.\n\nManfaatnya:\n- Seluruh halaman otomatis mengirimkan header autentikasi dan format JSON yang standar.\n- Penanganan global ketika token kedaluwarsa dapat dikelola di satu tempat tanpa duplikasi kode.",
                    ],
                ],
            ],
            [
                'title' => 'Deploy Aplikasi Laravel & Database ke Cloud Hosting',
                'category_id' => $webDev->id,
                'level' => 'intermediate',
                'description' => 'Panduan lengkap konfigurasi environment, migrasi produksi, dan optimasi cache saat tayang online.',
                'lessons' => [
                    [
                        'title' => 'Daftar Periksa Keamanan Sebelum Tayang Online (Production Checklist)',
                        'video_url' => null,
                        'content' => "Sebelum memublikasikan aplikasi Laravel ke server online, pastikan seluruh konfigurasi berikut telah disesuaikan:\n\n1. Matikan Mode Debug: Ubah APP_ENV=production dan APP_DEBUG=false pada file .env agar detail stack trace maupun kredensial server tidak pernah tampil ke pengguna saat terjadi error.\n2. Atur APP_URL Sesuai Domain Asli: Pastikan alamat domain lengkap (termasuk protokol https://) terpasang agar tautan aset, pagination, dan dokumentasi API mengarah ke alamat yang benar.\n3. Amankan Kunci Aplikasi: Pastikan APP_KEY terisi dengan kunci acak yang unik dan tidak pernah diunggah ke repositori publik.",
                    ],
                    [
                        'title' => 'Menjalankan Migrasi, Seeder, dan Storage Link di Server',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Langkah eksekusi php artisan migrate --force --seed serta penghubungan direktori penyimpanan publik di lingkungan produksi.",
                    ],
                    [
                        'title' => 'Mempercepat Waktu Respons dengan Artisan Optimize',
                        'video_url' => null,
                        'content' => "Di lingkungan produksi, Laravel menyediakan perintah kompilasi cache yang menggabungkan file konfigurasi, rute, dan template Blade menjadi satu berkas teroptimasi:\n\n- Jalankan php artisan optimize untuk mengaktifkan config:cache, route:cache, dan view:cache sekaligus.\n- Setiap kali melakukan perubahan pada file .env atau file routes, jalankan php artisan optimize:clear terlebih dahulu agar perubahan langsung terbaca oleh server.",
                    ],
                ],
            ],
            [
                'title' => 'Redesign Landing Page SaaS Konversi Tinggi',
                'category_id' => $uiUx->id,
                'level' => 'intermediate',
                'description' => 'Studi kasus merombak hierarki visual, tipografi, dan call-to-action pada halaman produk SaaS.',
                'lessons' => [
                    [
                        'title' => 'Anatomi Above-the-Fold yang Efektif dalam 5 Detik Pertama',
                        'video_url' => null,
                        'content' => "Area Above-the-Fold adalah bagian pertama yang dilihat pengunjung sebelum menggulir layar ke bawah. Agar pengunjung langsung memahami nilai produk:\n\n1. Headline Spesifik: Sampaikan manfaat utama produk dalam satu kalimat singkat yang jelas.\n2. Subheadline Pendukung: Jelaskan bagaimana produk bekerja atau siapa target penggunanya dalam maksimal dua baris.\n3. Satu Aksi Utama & Satu Aksi Sekunder: Tampilkan tombol utama yang kontras (misalnya 'Mulai Belajar Gratis') didampingi opsi eksplorasi ringan ('Lihat Katalog').",
                    ],
                    [
                        'title' => 'Membangun Kredibilitas lewat Bukti Sosial & Pratinjau Produk',
                        'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                        'content' => "Menempatkan cuplikan antarmuka asli dan indikator fitur terverifikasi untuk meningkatkan kepercayaan pengunjung.",
                    ],
                    [
                        'title' => 'Menjaga Fokus dengan Penutup Call-to-Action yang Bersih',
                        'video_url' => null,
                        'content' => "Di bagian akhir halaman sebelum footer, berikan satu blok ajakan bertindak (CTA) yang terfokus tanpa distraksi elemen berlebihan.\n\n- Ulangi proposisi nilai utama dengan bahasa yang mengajak.\n- Minimalkan jumlah kolom atau tautan keluar di dalam kartu CTA agar perhatian pengunjung tertuju sepenuhnya pada tombol pendaftaran.",
                    ],
                ],
            ],
            [
                'title' => 'Integrasi Payment Gateway Midtrans di Laravel',
                'category_id' => $webDev->id,
                'level' => 'advanced',
                'description' => 'Implementasi transaksi otomatis, webhook notification, dan verifikasi status pembayaran.',
                'lessons' => [
                    [
                        'title' => 'Alur Kerja Snap Token & Pembuatan Order Transaksi',
                        'video_url' => null,
                        'content' => "Integrasi pembayaran otomatis menggunakan Midtrans Snap memisahkan proses transaksi menjadi dua sisi yang aman:\n\n1. Inisiasi di Backend: Saat pengguna menekan tombol bayar, server Laravel membuat record order berstatus 'pending' dengan order_id unik, lalu meminta Snap Token ke API Midtrans menggunakan Server Key rahasia.\n2. Antarmuka Pembayaran di Frontend: Snap Token dikirimkan ke frontend untuk membuka pop-up metode pembayaran (QRIS, Virtual Account, E-Wallet) tanpa membebani server dengan pengelolaan data kartu sensitif.",
                    ],
                    [
                        'title' => 'Menangani HTTP Notification Webhook secara Aman',
                        'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                        'content' => "Implementasi endpoint callback POST untuk menerima pemberitahuan status settlement, pending, atau expire dari server Midtrans secara otomatis.",
                    ],
                    [
                        'title' => 'Validasi Signature Key & Pencegahan Manipulasi Status Order',
                        'video_url' => null,
                        'content' => "Endpoint webhook bersifat publik agar dapat dihubungi oleh server payment gateway, sehingga wajib dilindungi verifikasi kriptografi:\n\n- Hitung ulang hash SHA-512 dari gabungan order_id + status_code + gross_amount + ServerKey.\n- Cocokkan hasil hash tersebut dengan properti signature_key yang dikirimkan dalam payload notifikasi.\n- Hanya perbarui status transaksi menjadi 'paid' dan buka akses kelas pengguna apabila signature terbukti valid dan status transaksi adalah 'settlement' atau 'capture'.",
                    ],
                ],
            ],
        ];

        $lessonCols = Schema::hasTable('lessons') ? Schema::getColumnListing('lessons') : [];
        $sectionCols = Schema::hasTable('sections') ? Schema::getColumnListing('sections') : [];

        foreach ($courses as $item) {
            $slug = Str::slug($item['title']);

            $course = Course::firstOrCreate(
                ['slug' => $slug],
                [
                    'mentor_id' => $mentor->id,
                    'category_id' => $item['category_id'],
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'level' => $item['level'],
                ]
            );

            // Hapus section/lesson lama khusus course dari seeder ini agar terisi materi teks baru yang lengkap
            $oldSectionIds = DB::table('sections')->where('course_id', $course->id)->pluck('id');
            if ($oldSectionIds->isNotEmpty()) {
                DB::table('lessons')->whereIn('section_id', $oldSectionIds)->delete();
                DB::table('sections')->whereIn('id', $oldSectionIds)->delete();
            }

            $sectionData = [
                'course_id' => $course->id,
                'title' => 'Bab 1: Fundamental & Implementasi Studi Kasus',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (in_array('slug', $sectionCols)) {
                $sectionData['slug'] = Str::slug('bab-1-' . $course->id . '-' . Str::random(4));
            }
            if (in_array('order', $sectionCols)) {
                $sectionData['order'] = 1;
            } elseif (in_array('position', $sectionCols)) {
                $sectionData['position'] = 1;
            } elseif (in_array('sort_order', $sectionCols)) {
                $sectionData['sort_order'] = 1;
            }

            $sectionId = DB::table('sections')->insertGetId($sectionData);

            foreach ($item['lessons'] as $index => $lesson) {
                $orderNum = $index + 1;
                $lessonData = [
                    'section_id' => $sectionId,
                    'title' => $lesson['title'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (in_array('slug', $lessonCols)) {
                    $lessonData['slug'] = Str::slug($lesson['title']) . '-' . $course->id . '-' . $orderNum;
                }
                if (in_array('content', $lessonCols)) {
                    $lessonData['content'] = $lesson['content'];
                }
                if (in_array('video_url', $lessonCols)) {
                    $lessonData['video_url'] = $lesson['video_url'];
                }
                if (in_array('order', $lessonCols)) {
                    $lessonData['order'] = $orderNum;
                } elseif (in_array('position', $lessonCols)) {
                    $lessonData['position'] = $orderNum;
                } elseif (in_array('sort_order', $lessonCols)) {
                    $lessonData['sort_order'] = $orderNum;
                }

                DB::table('lessons')->insert($lessonData);
            }
        }
    }
}