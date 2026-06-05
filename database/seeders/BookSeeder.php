<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->get()->keyBy('slug');

        foreach ($this->books() as $index => $bookData) {
            $category = $categories->get($bookData['category_slug']);

            if (! $category) {
                continue;
            }

            $slug = Str::slug($bookData['title']);
            $pdfPath = "books/pdfs/{$slug}.pdf";
            $coverPath = "books/covers/{$slug}.svg";
            $sections = $bookData['kind'] === 'fiction'
                ? $this->buildFictionSections($bookData)
                : $this->buildStudySections($bookData);

            Storage::disk('public')->put(
                $pdfPath,
                $this->buildPdf(
                    title: $bookData['title'],
                    author: $bookData['author'],
                    category: $category->name,
                    description: $bookData['description'],
                    sections: $sections
                )
            );

            Storage::disk('public')->put(
                $coverPath,
                $bookData['kind'] === 'fiction'
                    ? $this->buildNovelCoverSvg($bookData['title'], $bookData['author'], $category->name, $index)
                    : $this->buildCoverSvg($bookData['title'], $bookData['author'], $category->name, $index)
            );

            Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $bookData['title'],
                    'author' => $bookData['author'],
                    'description' => $bookData['description'],
                    'access_type' => $bookData['access_type'] ?? ($bookData['kind'] === 'fiction' || $index % 4 === 0 ? 'paid' : 'free'),
                    'price' => $bookData['price'] ?? ($bookData['kind'] === 'fiction' || $index % 4 === 0 ? 29000 + (($index % 3) * 10000) : 0),
                    'cover' => $coverPath,
                    'pdf_file' => $pdfPath,
                    'category_id' => $category->id,
                    'views' => $bookData['views'],
                    'downloads' => $bookData['downloads'],
                ]
            );
        }

        Book::query()->where('title', 'my dad is my father')->delete();
    }

    protected function books(): array
    {
        return [
            [
                'kind' => 'study',
                'title' => 'Laravel Dasar untuk Pemula',
                'author' => 'Rizky Pratama',
                'category_slug' => 'teknologi',
                'views' => 145,
                'downloads' => 32,
                'description' => 'Panduan memulai Laravel dari instalasi, routing, controller, Blade, hingga koneksi database dengan bahasa yang ringan dan praktis.',
                'focus' => 'Laravel untuk pengembangan aplikasi web full stack.',
                'lessons' => [
                    'Kenali struktur folder Laravel: app, routes, resources, public, database, dan config.',
                    'Pahami alur request dari route ke controller lalu menuju view Blade.',
                    'Gunakan migration dan seeder agar struktur database konsisten di semua environment.',
                    'Pelajari validasi request agar data yang masuk tetap aman dan rapi.',
                ],
                'practice' => 'Buat halaman katalog buku sederhana yang mengambil data dari database dan tampilkan dengan Blade.',
                'references' => [
                    'https://laravel.com/docs/12.x/routing',
                    'https://laravel.com/docs/12.x/blade',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Membangun REST API dengan Laravel',
                'author' => 'Aulia Rahman',
                'category_slug' => 'teknologi',
                'views' => 187,
                'downloads' => 51,
                'description' => 'Membahas pembuatan REST API menggunakan Laravel, authentication, validasi, resource response, dan pola best practice backend modern.',
                'focus' => 'REST API yang rapi, aman, dan mudah dikembangkan.',
                'lessons' => [
                    'Gunakan route yang konsisten dan pisahkan endpoint publik dengan endpoint yang butuh autentikasi.',
                    'Kembalikan response JSON yang jelas: status, message, dan data.',
                    'Pakai form request atau validate() untuk menjaga payload tetap valid.',
                    'Tambahkan pagination, filtering, dan error handling agar API nyaman dipakai frontend.',
                ],
                'practice' => 'Rancang endpoint buku: index, show, store, update, destroy, lalu uji dengan Postman atau frontend sederhana.',
                'references' => [
                    'https://laravel.com/docs/12.x/routing',
                    'https://laravel.com/docs/12.x/validation',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Clean Code untuk Web Developer',
                'author' => 'Fajar Nugroho',
                'category_slug' => 'teknologi',
                'views' => 212,
                'downloads' => 64,
                'description' => 'Kumpulan prinsip clean code yang relevan untuk developer web agar kode lebih mudah dibaca, dirawat, dan dikembangkan oleh tim.',
                'focus' => 'Menulis kode yang mudah dipahami manusia, bukan hanya mesin.',
                'lessons' => [
                    'Beri nama variabel dan fungsi sesuai tujuan bisnis, bukan singkatan yang sulit dibaca.',
                    'Pisahkan tanggung jawab tiap class dan method agar tidak terlalu panjang.',
                    'Gunakan validasi, service, atau helper saat controller mulai terlalu ramai.',
                    'Tulis komentar seperlunya; prioritaskan struktur kode yang sudah menjelaskan dirinya sendiri.',
                ],
                'practice' => 'Ambil satu controller panjang, lalu pecah menjadi request validation, query terstruktur, dan view model sederhana.',
                'references' => [
                    'https://laravel.com/docs/12.x/controllers',
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Dasar-Dasar UI UX Design',
                'author' => 'Nadia Putri',
                'category_slug' => 'desain',
                'views' => 154,
                'downloads' => 39,
                'description' => 'Pengenalan UI UX mulai dari layout, hierarchy, warna, tipografi, wireframe, dan cara membangun pengalaman pengguna yang nyaman.',
                'focus' => 'Membuat antarmuka yang berguna, jelas, dan enak dipakai.',
                'lessons' => [
                    'UI berbicara tentang tampilan, UX berbicara tentang pengalaman dan alur pengguna.',
                    'Gunakan visual hierarchy agar pengguna tahu apa yang penting untuk dibaca atau diklik lebih dulu.',
                    'Pastikan teks kontras, tombol mudah ditemukan, dan jarak antar elemen terasa lega.',
                    'Uji desain dengan skenario nyata: cari buku, buka detail, lalu lanjut membaca.',
                ],
                'practice' => 'Desain ulang satu halaman katalog dengan fokus pada CTA, search, card buku, dan empty state.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Design System untuk Produk Digital',
                'author' => 'Kevin Aditya',
                'category_slug' => 'desain',
                'views' => 98,
                'downloads' => 21,
                'description' => 'Belajar menyusun design system yang konsisten untuk tim produk, mencakup komponen, token desain, dokumentasi, dan workflow kolaborasi.',
                'focus' => 'Membangun konsistensi visual dan efisiensi tim.',
                'lessons' => [
                    'Mulailah dari fondasi: warna, radius, shadow, typography, dan spacing.',
                    'Buat komponen generik seperti button, card, input, modal, dan navigation.',
                    'Dokumentasikan kapan komponen dipakai dan kapan tidak dipakai.',
                    'Selaraskan design system dengan implementasi frontend agar tidak berhenti di file desain.',
                ],
                'practice' => 'Susun daftar komponen inti untuk e-library: navbar, hero, search bar, book card, badge kategori, dan footer.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Tipografi Modern untuk Antarmuka',
                'author' => 'Salsa Maharani',
                'category_slug' => 'desain',
                'views' => 121,
                'downloads' => 27,
                'description' => 'Membahas dasar tipografi digital, pairing font, ritme visual, skala heading, serta penerapan tipografi di web dan aplikasi.',
                'focus' => 'Membuat teks lebih nyaman dibaca dan lebih terarah secara visual.',
                'lessons' => [
                    'Pilih font display untuk penekanan dan font sans yang netral untuk isi.',
                    'Gunakan skala heading yang konsisten agar halaman terasa terstruktur.',
                    'Atur line-height dan panjang baris agar teks panjang tidak melelahkan.',
                    'Beri jarak antar section agar pengguna mudah memindai isi halaman.',
                ],
                'practice' => 'Bandingkan halaman buku sebelum dan sesudah memakai hirarki tipografi yang konsisten.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Strategi Bisnis Digital',
                'author' => 'Farhan Ilham',
                'category_slug' => 'bisnis',
                'views' => 173,
                'downloads' => 44,
                'description' => 'Panduan menyusun strategi bisnis digital dari validasi ide, segmentasi pasar, value proposition, hingga model monetisasi yang realistis.',
                'focus' => 'Menentukan arah bisnis digital sebelum masuk ke tahap eksekusi besar.',
                'lessons' => [
                    'Mulai dari masalah pengguna, bukan langsung dari ide fitur.',
                    'Tentukan segmen pasar yang cukup spesifik agar komunikasi lebih tajam.',
                    'Rumuskan nilai utama produk: apa yang dipercepat, dipermudah, atau dihemat.',
                    'Pilih model monetisasi yang sesuai tahap produk dan kebiasaan pengguna.',
                ],
                'practice' => 'Buat satu halaman strategi untuk e-library: target user, masalah utama, dan alasan mereka mau kembali menggunakan produk.',
                'references' => [
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Manajemen Produk untuk Startup',
                'author' => 'Dimas Ardiansyah',
                'category_slug' => 'bisnis',
                'views' => 166,
                'downloads' => 36,
                'description' => 'Membantu founder dan product manager memahami prioritas fitur, roadmap, discovery, delivery, dan pengukuran keberhasilan produk.',
                'focus' => 'Menentukan prioritas fitur dengan dasar yang masuk akal.',
                'lessons' => [
                    'Pisahkan discovery dari delivery supaya tim tidak buru-buru membangun fitur yang belum tervalidasi.',
                    'Roadmap sebaiknya menjawab tujuan, bukan hanya daftar pekerjaan.',
                    'Gunakan data perilaku user untuk melihat apakah fitur benar-benar dipakai.',
                    'Fitur kecil yang menyelesaikan masalah inti sering lebih berharga dari fitur besar yang tidak jelas manfaatnya.',
                ],
                'practice' => 'Urutkan fitur e-library dari paling penting: auth, katalog, baca online, search, bookmark, review, lalu fitur lanjutan.',
                'references' => [
                    'https://laravel.com/docs/12.x/routing',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Personal Branding di Era Online',
                'author' => 'Mira Saputri',
                'category_slug' => 'bisnis',
                'views' => 109,
                'downloads' => 18,
                'description' => 'Buku praktis membangun personal branding yang autentik melalui konten, positioning, komunikasi, dan konsistensi di platform digital.',
                'focus' => 'Menampilkan keahlian dengan cara yang jelas dan tidak dibuat-buat.',
                'lessons' => [
                    'Pilih satu tema utama yang benar-benar sesuai dengan kekuatan Anda.',
                    'Bangun konsistensi lewat format konten, gaya bahasa, dan nilai yang dibawa.',
                    'Jangan hanya tampil aktif; berikan insight yang benar-benar membantu audiens.',
                    'Personal branding yang baik membuat orang paham Anda ahli di bidang apa.',
                ],
                'practice' => 'Susun 10 ide konten untuk seorang admin perpustakaan digital yang ingin dikenal sebagai kurator buku teknologi.',
                'references' => [
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Belajar SQL untuk Analisis Data',
                'author' => 'Rendy Kurniawan',
                'category_slug' => 'teknologi',
                'views' => 201,
                'downloads' => 59,
                'description' => 'Pengenalan SQL untuk kebutuhan analisis data, filtering, join, agregasi, dan studi kasus query yang umum dipakai di perusahaan.',
                'focus' => 'Mengubah data mentah menjadi insight yang bisa dipakai untuk keputusan.',
                'lessons' => [
                    'Mulai dari SELECT, WHERE, ORDER BY, dan LIMIT untuk eksplorasi data dasar.',
                    'Pelajari GROUP BY dan aggregate function untuk merangkum data.',
                    'Gunakan JOIN untuk menghubungkan tabel buku, kategori, dan user.',
                    'Biasakan menulis query yang jelas sebelum mengejar query yang terlalu pendek.',
                ],
                'practice' => 'Hitung kategori terpopuler dan buku dengan jumlah download tertinggi dari tabel katalog.',
                'references' => [
                    'https://laravel.com/docs/12.x/queries',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Tailwind CSS untuk Proyek Nyata',
                'author' => 'Naufal Hakim',
                'category_slug' => 'teknologi',
                'views' => 134,
                'downloads' => 29,
                'description' => 'Belajar membangun antarmuka web responsif dengan Tailwind CSS melalui pola komponen, utility classes, dan struktur proyek nyata.',
                'focus' => 'Mendesain halaman dengan utility-first CSS secara terstruktur.',
                'lessons' => [
                    'Mulai dari layout mobile lalu tingkatkan di breakpoint yang lebih besar.',
                    'Gabungkan utility classes secara sadar, bukan sekadar menumpuk class.',
                    'Gunakan konsistensi spacing, radius, dan warna agar halaman terasa profesional.',
                    'Buat komponen yang sering dipakai: card, button, badge, section header, dan footer.',
                ],
                'practice' => 'Bangun card buku dengan cover, rating, bookmark, dan hover effect menggunakan pendekatan mobile-first.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Wireframing Cepat dan Efektif',
                'author' => 'Siti Larasati',
                'category_slug' => 'desain',
                'views' => 87,
                'downloads' => 16,
                'description' => 'Teknik wireframing yang cepat untuk memvalidasi ide, user flow, dan struktur halaman sebelum masuk ke tahap desain visual detail.',
                'focus' => 'Mengurangi revisi besar dengan berpikir struktur lebih dulu.',
                'lessons' => [
                    'Wireframe membantu fokus pada alur dan informasi, bukan dekorasi.',
                    'Susun elemen berdasarkan prioritas tindakan pengguna.',
                    'Pastikan setiap halaman punya tujuan utama yang jelas.',
                    'Gunakan wireframe untuk berdiskusi dengan tim sebelum mulai hi-fi design.',
                ],
                'practice' => 'Buat wireframe homepage e-library dengan hero, search, buku populer, katalog, dan footer.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Psikologi Warna dalam Desain',
                'author' => 'Putra Mahesa',
                'category_slug' => 'desain',
                'views' => 142,
                'downloads' => 33,
                'description' => 'Menjelaskan pengaruh warna pada persepsi pengguna, pemilihan palet, kontras, emosi visual, dan konteks penggunaan di brand digital.',
                'focus' => 'Memilih warna berdasarkan fungsi, bukan hanya selera.',
                'lessons' => [
                    'Warna utama membantu mengarahkan fokus dan memperkuat identitas visual.',
                    'Kontras yang cukup penting untuk aksesibilitas dan kenyamanan baca.',
                    'Warna netral memberi ruang bernapas bagi konten teks yang panjang.',
                    'Gunakan warna aksen seperlunya pada CTA, badge, atau status penting.',
                ],
                'practice' => 'Evaluasi apakah warna tombol utama di homepage sudah cukup menonjol dibanding elemen lain.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Copywriting untuk Landing Page',
                'author' => 'Nabila Kencana',
                'category_slug' => 'bisnis',
                'views' => 126,
                'downloads' => 24,
                'description' => 'Belajar menulis headline, CTA, value proposition, dan struktur landing page yang membantu meningkatkan konversi bisnis digital.',
                'focus' => 'Menulis copy yang jelas, spesifik, dan mendorong aksi.',
                'lessons' => [
                    'Headline harus cepat menjelaskan manfaat utama produk.',
                    'CTA yang baik memakai kata kerja yang spesifik dan terasa dekat.',
                    'Teks pendukung perlu menjawab pertanyaan pengguna sebelum mereka bertanya.',
                    'Hindari jargon berlebihan jika target pembaca tidak semuanya teknis.',
                ],
                'practice' => 'Tulis tiga versi headline untuk homepage e-library dan bandingkan kekuatan masing-masing.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Automasi Workflow Bisnis',
                'author' => 'Yoga Permana',
                'category_slug' => 'bisnis',
                'views' => 111,
                'downloads' => 22,
                'description' => 'Panduan mengenali proses bisnis yang dapat diotomatisasi, memilih tools, dan membangun workflow kerja yang efisien untuk tim kecil.',
                'focus' => 'Menghemat waktu tim dengan alur kerja yang terukur.',
                'lessons' => [
                    'Identifikasi pekerjaan berulang yang memakan waktu tetapi polanya tetap.',
                    'Otomasi paling berguna saat ada aturan yang jelas dan hasil yang dapat diverifikasi.',
                    'Catat input, proses, dan output sebelum memilih tool otomasi.',
                    'Mulai dari workflow kecil yang sering dipakai, lalu perluas bertahap.',
                ],
                'practice' => 'Rancang workflow upload buku: validasi file, simpan cover, simpan PDF, lalu tampilkan flash message sukses.',
                'references' => [
                    'https://laravel.com/docs/12.x/filesystem',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Pengantar JavaScript Modern',
                'author' => 'Bagas Wicaksono',
                'category_slug' => 'teknologi',
                'views' => 230,
                'downloads' => 72,
                'description' => 'Membahas JavaScript modern dari ES6+, asynchronous programming, module, DOM, hingga pola penulisan kode yang lebih rapi.',
                'focus' => 'Memahami JavaScript modern untuk antarmuka web yang interaktif.',
                'lessons' => [
                    'Pelajari variable declaration, data type, function, array, object, dan module.',
                    'Pahami event handling dan DOM manipulation untuk interaksi UI.',
                    'Gunakan async dan await agar alur fetch data lebih mudah dibaca.',
                    'Biasakan memecah logika ke fungsi kecil agar frontend tidak cepat berantakan.',
                ],
                'practice' => 'Bangun search suggestion realtime dengan input, debounce, fetch, dan render hasil ke dropdown.',
                'references' => [
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide',
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Language_overview',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Figma untuk Kolaborasi Tim',
                'author' => 'Cindy Amelia',
                'category_slug' => 'desain',
                'views' => 96,
                'downloads' => 19,
                'description' => 'Tutorial kolaborasi desain menggunakan Figma, mulai dari file structure, components, prototyping, hingga handoff ke developer.',
                'focus' => 'Membuat proses desain lebih terorganisir dan kolaboratif.',
                'lessons' => [
                    'Struktur file yang rapi menghemat banyak waktu ketika proyek mulai besar.',
                    'Gunakan component dan variant agar perubahan desain tidak dikerjakan berulang.',
                    'Tandai spacing, warna, dan ukuran penting untuk memudahkan handoff.',
                    'Pastikan desain membicarakan konteks dan perilaku, bukan hanya bentuk visual.',
                ],
                'practice' => 'Siapkan satu halaman desain card buku lengkap dengan state normal, hover, dan empty.',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Growth Mindset untuk Founder',
                'author' => 'Hafiz Ramadhan',
                'category_slug' => 'bisnis',
                'views' => 78,
                'downloads' => 14,
                'description' => 'Refleksi dan latihan untuk founder agar lebih adaptif terhadap feedback, iterasi produk, tantangan tim, dan proses bertumbuh jangka panjang.',
                'focus' => 'Membangun pola pikir yang tahan belajar dan tahan revisi.',
                'lessons' => [
                    'Feedback bukan serangan pribadi; itu bahan untuk memperjelas arah produk.',
                    'Iterasi kecil yang konsisten lebih kuat daripada ide besar yang tidak pernah selesai.',
                    'Kesalahan sebaiknya diubah menjadi sistem pembelajaran, bukan sekadar penyesalan.',
                    'Founder yang mau belajar biasanya lebih cepat menemukan model kerja yang sehat.',
                ],
                'practice' => 'Tulis tiga asumsi produk yang perlu diuji sebelum menambah fitur baru di e-library.',
                'references' => [
                    'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Testing Laravel dengan Praktik Sederhana',
                'author' => 'Anindya Lestari',
                'category_slug' => 'teknologi',
                'views' => 164,
                'downloads' => 41,
                'description' => 'Memahami feature test, unit test, database testing, dan alur pengujian penting di Laravel dengan contoh-contoh yang mudah diikuti.',
                'focus' => 'Menjaga aplikasi tetap stabil saat fitur bertambah.',
                'lessons' => [
                    'Feature test cocok untuk menguji alur user seperti login, buka katalog, dan tambah bookmark.',
                    'Unit test membantu memastikan fungsi kecil berjalan sesuai harapan.',
                    'Pengujian database penting untuk CRUD, validasi, dan relasi data.',
                    'Test yang baik fokus pada perilaku penting, bukan detail implementasi yang mudah berubah.',
                ],
                'practice' => 'Tulis skenario test untuk memastikan hanya admin yang bisa mengakses route admin books.',
                'references' => [
                    'https://laravel.com/docs/12.x/testing',
                ],
            ],
            [
                'kind' => 'study',
                'title' => 'Mendesain Dashboard yang Jelas',
                'author' => 'Reza Anwar',
                'category_slug' => 'desain',
                'views' => 118,
                'downloads' => 25,
                'description' => 'Fokus pada penyusunan dashboard yang informatif, hierarki data, pemilihan visualisasi, dan pengalaman pengguna yang ringkas serta jelas.',
                'focus' => 'Menampilkan data penting tanpa membuat pengguna kewalahan.',
                'lessons' => [
                    'Dashboard harus menjawab pertanyaan utama pengguna dalam beberapa detik pertama.',
                    'Angka ringkas cocok diletakkan di card statistik, detail lanjutan ada di bawahnya.',
                    'Urutkan elemen berdasarkan nilai keputusan, bukan sekadar estetika.',
                    'Gunakan ruang kosong dan label yang jelas agar data lebih mudah dicerna.',
                ],
                'practice' => 'Audit dashboard admin e-library: apakah statistik, buku terbaru, dan aksi cepat sudah terbaca jelas?',
                'references' => [
                    'https://tailwindcss.com/docs/screens',
                ],
            ],
            [
                'kind' => 'fiction',
                'title' => 'Bandung Setelah Hujan',
                'author' => 'Kala Mahendra',
                'category_slug' => 'hiburan',
                'views' => 318,
                'downloads' => 127,
                'description' => 'Novel original bernuansa Bandung, hujan, kopi, dan pertemuan yang tumbuh pelan di antara kenangan yang belum selesai.',
                'premise' => 'Nara kembali ke Bandung setelah bertahun-tahun merantau, tepat ketika musim hujan datang lebih awal. Di sebuah toko buku kecil dekat Jalan Braga, ia bertemu lagi dengan Elang, seseorang dari masa lalunya yang tidak pernah benar-benar ia lupakan.',
                'chapters' => [
                    'Bab 1 dibuka dengan udara Bandung yang basah setelah hujan sore. Nara turun dari angkot dengan koper kecil dan jaket yang lembap, lalu berteduh di depan toko buku tua yang lampunya selalu hangat dilihat dari trotoar. Di sana, ia mendengar suaranya untuk pertama kali lagi: Elang, kini menjaga toko sambil merapikan buku-buku yang miring di rak depan. Tidak ada sapaan yang dramatis, hanya jeda panjang dan tatapan yang sama-sama mengenali masa lalu.',
                    'Bab 2 bergerak pelan lewat rutinitas-rutinitas kecil. Nara mulai sering datang ke toko buku itu, kadang untuk membeli buku, kadang hanya untuk menunggu hujan reda. Elang selalu membuatkan kopi dari mesin kecil di pojok kasir, seolah memahami bahwa beberapa orang membutuhkan minuman hangat lebih dari jawaban. Dari percakapan tentang buku, kota, dan jalan-jalan yang berubah, keduanya menyadari bahwa waktu memang berjalan, tetapi beberapa rasa tidak benar-benar pergi.',
                    'Bab 3 menyingkap alasan mengapa dulu mereka menjauh tanpa penjelasan yang utuh. Ada luka keluarga, keputusan yang terburu-buru, dan kebisuan yang terlalu lama dipelihara. Bandung menjadi saksi bagaimana dua orang yang pernah saling dekat belajar duduk lagi di meja yang sama tanpa berpura-pura baik-baik saja. Hujan turun hampir setiap petang, dan setiap tetesnya terasa seperti kesempatan kedua yang datang tanpa banyak suara.',
                    'Bab 4 menutup kisah dengan nuansa yang tenang, bukan meledak-ledak. Nara dan Elang tidak berjanji pada sesuatu yang muluk; mereka hanya memutuskan untuk berjalan pulang bersama setelah toko tutup, melewati Braga yang memantulkan cahaya lampu di genangan. Di kota yang dinginnya selalu menyimpan cerita, mereka belajar bahwa beberapa cinta tidak kembali untuk mengulang, melainkan untuk tumbuh dengan cara yang lebih dewasa.',
                ],
            ],
            [
                'kind' => 'fiction',
                'title' => 'Hujan di Rak Nomor Tiga',
                'author' => 'Aksara Dananjaya',
                'category_slug' => 'hiburan',
                'views' => 244,
                'downloads' => 88,
                'description' => 'Novel hangat tentang penjaga perpustakaan kecil yang menemukan surat-surat lama di sela rak buku saat musim hujan datang.',
                'premise' => 'Dimas, penjaga perpustakaan tua, menemukan surat-surat anonim di rak nomor tiga. Setiap surat membuka kisah masa lalu kota yang pelan-pelan mengubah caranya memandang kehilangan.',
                'chapters' => [
                    'Bab 1 membawa Dimas pada malam hujan pertama ketika listrik padam dan ia menemukan amplop usang di sela buku sejarah. Surat itu ditulis dengan tangan yang rapi, seolah masih menunggu dibaca oleh orang yang tepat.',
                    'Bab 2 memperkenalkan Rara, pengunjung setia yang selalu datang sebelum perpustakaan buka. Bersama Dimas, ia mulai menyusun potongan cerita dari surat-surat itu, dan keduanya menyadari bahwa isi surat bukan sekadar kenangan, tetapi petunjuk.',
                    'Bab 3 menyingkap hubungan antara surat, taman kota yang akan dibongkar, dan seorang guru sastra yang pernah hilang tanpa jejak. Dimas mulai memahami bahwa menjaga buku sering kali berarti menjaga hidup orang-orang yang tersimpan di dalamnya.',
                    'Bab 4 menutup kisah dengan pilihan: membiarkan surat kembali menjadi rahasia atau membacakannya untuk menyelamatkan sesuatu yang lebih besar dari sekadar bangunan perpustakaan.',
                ],
            ],
            [
                'kind' => 'fiction',
                'title' => 'Senja dan Tiga Halaman Terakhir',
                'author' => 'Nara Kirana',
                'category_slug' => 'hiburan',
                'views' => 198,
                'downloads' => 73,
                'description' => 'Cerita ringan-romantis tentang editor naskah dan pembaca misterius yang hanya meninggalkan catatan di tiga halaman terakhir setiap novel.',
                'premise' => 'Sena bekerja sebagai editor yang sangat logis, sampai ia terus menemukan catatan puitis di halaman-halaman terakhir naskah kantor. Catatan itu membawanya ke pertemuan yang tak ia rencanakan.',
                'chapters' => [
                    'Bab 1 dimulai dengan naskah yang dikembalikan tanpa nama pengirim, hanya diberi tanda pensil di tiga halaman akhir. Sena mengira itu lelucon, sampai isi catatannya terasa terlalu dekat dengan hidupnya sendiri.',
                    'Bab 2 mempertemukan Sena dengan Arka, pembaca perpustakaan kota yang selalu mengembalikan buku tepat sebelum tutup. Keduanya terlibat percakapan tentang ending cerita, namun tak satu pun berani bertanya langsung tentang catatan misterius itu.',
                    'Bab 3 bergerak lebih dalam ketika Sena sadar bahwa catatan-catatan itu bukan hanya komentar terhadap buku, melainkan cara seseorang mengajaknya berdialog tanpa memaksa. Ia mulai belajar bahwa kedekatan tidak selalu hadir lewat jawaban cepat.',
                    'Bab 4 menutup kisah dengan momen sederhana di meja baca dekat jendela. Tiga halaman terakhir akhirnya selesai, tetapi hubungan yang tumbuh justru baru dimulai.',
                ],
            ],
            [
                'kind' => 'fiction',
                'title' => 'Kereta Malam ke Kota Buku',
                'author' => 'Bima Arunika',
                'category_slug' => 'hiburan',
                'views' => 176,
                'downloads' => 61,
                'description' => 'Petualangan remaja tentang perjalanan kereta malam menuju festival buku tahunan dan rahasia keluarga yang terungkap di sepanjang perjalanan.',
                'premise' => 'Raka naik kereta malam ke sebuah kota kecil yang terkenal dengan festival bukunya. Ia berangkat untuk mengantar naskah almarhum ibunya, tetapi pulang dengan pemahaman baru tentang keluarganya.',
                'chapters' => [
                    'Bab 1 menggambarkan stasiun yang ramai dan koper tua berisi naskah terakhir ibunya. Di kereta, Raka duduk bersebelahan dengan penumpang-penumpang yang masing-masing membawa buku, seolah perjalanan itu memang dikelilingi cerita.',
                    'Bab 2 membawa Raka ke kota tujuan yang dipenuhi toko buku kecil, poster festival, dan aroma kopi. Ia bertemu Nisa, relawan festival yang ternyata tahu banyak tentang nama ibunya.',
                    'Bab 3 membuka rahasia bahwa sang ibu pernah hampir menerbitkan novel besar namun memilih berhenti karena alasan keluarga. Naskah yang dibawa Raka ternyata belum selesai, dan hanya ia yang bisa memutuskan bagaimana kisah itu berakhir.',
                    'Bab 4 menutup perjalanan dengan pembacaan naskah di festival. Raka belajar bahwa warisan keluarga tidak selalu berupa benda, melainkan keberanian untuk meneruskan cerita yang sempat berhenti.',
                ],
            ],
            [
                'kind' => 'fiction',
                'title' => 'Perpustakaan di Ujung Gang',
                'author' => 'Salsa Wiratama',
                'category_slug' => 'hiburan',
                'views' => 221,
                'downloads' => 95,
                'description' => 'Novel slice-of-life tentang warga kampung yang bergotong royong menghidupkan perpustakaan kecil di ujung gang setelah hampir ditutup.',
                'premise' => 'Sebuah perpustakaan kecil hampir ditutup karena sepi. Namun satu per satu warga datang membawa alasan pribadi untuk mempertahankannya, dan dari situlah hubungan antar mereka mulai berubah.',
                'chapters' => [
                    'Bab 1 dimulai dengan pengumuman penutupan yang ditempel miring di pintu perpustakaan. Ningsih, pustakawan yang nyaris menyerah, tidak menyangka beberapa anak kecil justru membaca pengumuman itu dengan panik.',
                    'Bab 2 menghadirkan warga-warga yang tidak biasa: tukang jahit yang gemar puisi, sopir ojek yang diam-diam suka sejarah, dan ibu warung yang menyimpan kliping resep di buku bekas. Perpustakaan perlahan berubah dari ruang sunyi menjadi ruang temu.',
                    'Bab 3 menunjukkan konflik ketika renovasi gang membuat bangunan tua itu terancam digusur. Warga harus memilih diam atau membuktikan bahwa ruang kecil ini punya arti lebih besar daripada angka kunjungan.',
                    'Bab 4 berakhir dengan perayaan sederhana. Rak dicat ulang, lampu diganti, dan buku-buku pinjaman kembali bergerak dari tangan ke tangan. Perpustakaan itu tidak lagi berdiri sendiri; ia hidup bersama orang-orang yang menjaganya.',
                ],
            ],
        ];
    }

    protected function buildStudySections(array $book): array
    {
        return [
            [
                'heading' => 'Pendahuluan',
                'body' => [
                    $book['description'],
                    "Fokus utama buku ini adalah: {$book['focus']}",
                    'Materi ditulis agar pembaca tidak hanya mengenal istilah, tetapi juga tahu kapan sebuah konsep dipakai dalam proyek nyata.',
                ],
            ],
            [
                'heading' => 'Konsep Inti',
                'body' => $book['lessons'],
            ],
            [
                'heading' => 'Cara Belajar yang Efektif',
                'body' => [
                    'Bacalah satu bagian kecil, lalu langsung coba dengan contoh sederhana di proyek pribadi Anda.',
                    'Jika menemui istilah baru, tulis ulang dengan bahasa sendiri. Ini membantu Anda benar-benar memahami konsep, bukan sekadar menghafal.',
                    'Gabungkan teori dengan praktik. Semakin cepat konsep diuji, semakin kuat pemahamannya.',
                ],
            ],
            [
                'heading' => 'Latihan Praktik',
                'body' => [
                    $book['practice'],
                    'Setelah latihan selesai, evaluasi hasilnya: bagian mana yang paling mudah, bagian mana yang masih membuat bingung, dan apa yang perlu dipelajari ulang.',
                ],
            ],
            [
                'heading' => 'Ringkasan',
                'body' => [
                    'Pemahaman yang baik lahir dari kebiasaan mengulang, mencoba, dan memperbaiki kesalahan secara sadar.',
                    'Jangan buru-buru pindah ke topik baru sebelum konsep dasar terasa cukup stabil di kepala Anda.',
                ],
            ],
            [
                'heading' => 'Referensi',
                'body' => array_map(
                    fn (string $reference) => "Referensi lanjutan: {$reference}",
                    $book['references']
                ),
            ],
        ];
    }

    protected function buildFictionSections(array $book): array
    {
        return [
            [
                'heading' => 'Sinopsis',
                'body' => [
                    $book['description'],
                    $book['premise'],
                ],
            ],
            ...array_map(
                fn (string $chapter, int $index) => [
                    'heading' => 'Bab '.($index + 1),
                    'body' => [
                        $chapter,
                        'Bab ini dirancang sebagai bacaan ringan yang tetap memberi ruang untuk emosi, suasana, dan perkembangan karakter.',
                    ],
                ],
                $book['chapters'],
                array_keys($book['chapters'])
            ),
            [
                'heading' => 'Catatan Penutup',
                'body' => [
                    'Cerita hiburan dalam koleksi demo ini ditulis sebagai karya original untuk kebutuhan pengujian aplikasi E-Library.',
                ],
            ],
        ];
    }

    protected function buildCoverSvg(string $title, string $author, string $category, int $index): string
    {
        $palettes = [
            ['#DBEAFE', '#2563EB', '#1E3A8A'],
            ['#DCFCE7', '#16A34A', '#166534'],
            ['#FEF3C7', '#D97706', '#92400E'],
            ['#FCE7F3', '#DB2777', '#9D174D'],
            ['#E0E7FF', '#7C3AED', '#4C1D95'],
        ];

        [$background, $accent, $text] = $palettes[$index % count($palettes)];
        $shortTitle = e(Str::limit($title, 28, '...'));
        $shortAuthor = e(Str::limit($author, 24, '...'));
        $shortCategory = e(Str::upper($category));

        return <<<SVG
<svg width="600" height="840" viewBox="0 0 600 840" fill="none" xmlns="http://www.w3.org/2000/svg">
  <rect width="600" height="840" rx="36" fill="{$background}"/>
  <rect x="46" y="46" width="508" height="748" rx="28" fill="white"/>
  <rect x="46" y="46" width="18" height="748" rx="9" fill="{$accent}"/>
  <rect x="96" y="112" width="120" height="10" rx="5" fill="{$accent}" fill-opacity="0.25"/>
  <text x="96" y="220" fill="{$text}" font-size="48" font-family="Arial, sans-serif" font-weight="700">{$shortTitle}</text>
  <text x="96" y="300" fill="#475569" font-size="24" font-family="Arial, sans-serif">{$shortAuthor}</text>
  <rect x="96" y="350" width="160" height="42" rx="21" fill="{$accent}"/>
  <text x="128" y="378" fill="white" font-size="18" font-family="Arial, sans-serif" font-weight="700">{$shortCategory}</text>
  <path d="M96 480C96 454.49 116.49 434 142 434H366C403.555 434 434 464.445 434 502V644C434 653.941 425.941 662 416 662H160C124.654 662 96 633.346 96 598V480Z" fill="{$accent}"/>
  <path d="M160 480H364C387.196 480 406 498.804 406 522V634H160C148.954 634 140 625.046 140 614V500C140 488.954 148.954 480 160 480Z" fill="white"/>
  <path d="M188 534H358" stroke="#CBD5E1" stroke-width="12" stroke-linecap="round"/>
  <path d="M188 574H358" stroke="#CBD5E1" stroke-width="12" stroke-linecap="round"/>
  <path d="M188 614H306" stroke="#CBD5E1" stroke-width="12" stroke-linecap="round"/>
</svg>
SVG;
    }

    protected function buildNovelCoverSvg(string $title, string $author, string $category, int $index): string
    {
        $palettes = [
            ['#0F172A', '#1E293B', '#F8FAFC', '#F59E0B'],
            ['#111827', '#1F2937', '#F9FAFB', '#F472B6'],
            ['#172554', '#1D4ED8', '#EFF6FF', '#93C5FD'],
            ['#3F3F46', '#18181B', '#FAFAFA', '#F97316'],
        ];

        [$background, $panel, $text, $accent] = $palettes[$index % count($palettes)];
        $shortTitle = e(Str::upper(Str::limit($title, 24, '...')));
        $shortAuthor = e(Str::limit($author, 26, '...'));
        $shortCategory = e(Str::upper($category));

        return <<<SVG
<svg width="600" height="840" viewBox="0 0 600 840" fill="none" xmlns="http://www.w3.org/2000/svg">
  <rect width="600" height="840" rx="36" fill="{$background}"/>
  <rect x="0" y="0" width="600" height="840" rx="36" fill="url(#paint0_linear_1_2)"/>
  <circle cx="470" cy="150" r="120" fill="{$accent}" fill-opacity="0.18"/>
  <circle cx="120" cy="690" r="140" fill="white" fill-opacity="0.05"/>
  <rect x="52" y="52" width="496" height="736" rx="28" fill="{$panel}" fill-opacity="0.84" stroke="white" stroke-opacity="0.08"/>
  <text x="72" y="130" fill="{$accent}" font-size="18" font-family="Georgia, serif" letter-spacing="4">NOVEL ORIGINAL</text>
  <text x="72" y="230" fill="{$text}" font-size="56" font-family="Georgia, serif" font-weight="700">{$shortTitle}</text>
  <text x="72" y="310" fill="{$text}" fill-opacity="0.8" font-size="26" font-family="Arial, sans-serif">{$shortAuthor}</text>
  <rect x="72" y="356" width="180" height="2" fill="{$accent}" fill-opacity="0.7"/>
  <path d="M90 620C126.711 560.116 175.238 520 235.565 520C300.909 520 352.72 567.446 389.913 628.298C427.106 689.151 484.263 730 522 730H78C78 691.896 78.9226 638.577 90 620Z" fill="{$accent}" fill-opacity="0.18"/>
  <path d="M132 592C165.266 555.796 202.933 534 245 534C287.067 534 325.734 555.796 359 592" stroke="{$accent}" stroke-width="4" stroke-linecap="round"/>
  <path d="M250 470C250 444.595 270.595 424 296 424C321.405 424 342 444.595 342 470V520H250V470Z" fill="{$text}" fill-opacity="0.08"/>
  <text x="72" y="752" fill="{$text}" fill-opacity="0.72" font-size="18" font-family="Arial, sans-serif">{$shortCategory}</text>
  <defs>
    <linearGradient id="paint0_linear_1_2" x1="70" y1="34" x2="544" y2="788" gradientUnits="userSpaceOnUse">
      <stop stop-color="white" stop-opacity="0.02"/>
      <stop offset="1" stop-color="white" stop-opacity="0.08"/>
    </linearGradient>
  </defs>
</svg>
SVG;
    }

    protected function buildPdf(string $title, string $author, string $category, string $description, array $sections): string
    {
        $lines = [
            $title,
            "Penulis: {$author}",
            "Kategori: {$category}",
            '',
            $description,
            '',
        ];

        foreach ($sections as $section) {
            $lines[] = Str::upper($section['heading']);
            $lines[] = '';

            foreach ($section['body'] as $paragraph) {
                foreach (preg_split('/\r\n|\r|\n/', wordwrap($paragraph, 86)) as $wrappedLine) {
                    $lines[] = $wrappedLine;
                }

                $lines[] = '';
            }
        }

        $pages = array_chunk($lines, 30);
        $fontObject = 3 + (count($pages) * 2);
        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => '',
        ];

        $kids = [];
        $nextObject = 3;

        foreach ($pages as $pageLines) {
            $pageObject = $nextObject++;
            $contentObject = $nextObject++;
            $kids[] = "{$pageObject} 0 R";
            $objects[$pageObject] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontObject} 0 R >> >> /Contents {$contentObject} 0 R >>";
            $objects[$contentObject] = $this->buildStreamObject($pageLines);
        }

        $objects[2] = "<< /Type /Pages /Kids [".implode(' ', $kids)."] /Count ".count($kids)." >>";
        $objects[$fontObject] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $number => $body) {
            $offsets[$number] = strlen($pdf);
            $pdf .= "{$number} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 ".(max(array_keys($objects)) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= max(array_keys($objects)); $i++) {
            $offset = $offsets[$i] ?? 0;
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size ".(max(array_keys($objects)) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPosition}\n%%EOF";

        return $pdf;
    }

    protected function buildStreamObject(array $pageLines): string
    {
        $commands = ["BT", "/F1 12 Tf"];
        $y = 790;

        foreach ($pageLines as $index => $line) {
            if ($index === 0) {
                $commands[] = "/F1 18 Tf";
            } elseif ($index === 1) {
                $commands[] = "/F1 12 Tf";
            }

            $safeLine = $this->escapePdfText($line === '' ? ' ' : $line);
            $commands[] = "1 0 0 1 48 {$y} Tm ({$safeLine}) Tj";
            $y -= 24;
        }

        $commands[] = "ET";
        $stream = implode("\n", $commands);

        return "<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream";
    }

    protected function escapePdfText(string $text): string
    {
        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            Str::ascii($text)
        );
    }
}
