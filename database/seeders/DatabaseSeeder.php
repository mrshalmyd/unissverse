<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Hashtag;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // CATEGORIES
        // =====================
        $categories = [
            ['name' => 'Akademik',       'slug' => 'akademik',      'icon' => '📚', 'color' => '#6366f1', 'description' => 'Diskusi mata kuliah & tugas', 'sort_order' => 1],
            ['name' => 'Beasiswa',       'slug' => 'beasiswa',      'icon' => '🎓', 'color' => '#f59e0b', 'description' => 'Info beasiswa & hibah',        'sort_order' => 2],
            ['name' => 'Organisasi',     'slug' => 'organisasi',    'icon' => '🤝', 'color' => '#10b981', 'description' => 'UKM & organisasi mahasiswa',   'sort_order' => 3],
            ['name' => 'Lowongan',       'slug' => 'lowongan',      'icon' => '💼', 'color' => '#3b82f6', 'description' => 'Magang & kerja paruh waktu',   'sort_order' => 4],
            ['name' => 'Kos & Hunian',   'slug' => 'kos-hunian',    'icon' => '🏠', 'color' => '#ec4899', 'description' => 'Cari kos & teman sekamar',     'sort_order' => 5],
            ['name' => 'Curhat & Saran', 'slug' => 'curhat',        'icon' => '💬', 'color' => '#8b5cf6', 'description' => 'Sharing cerita & pengalaman',  'sort_order' => 6],
            ['name' => 'Event Kampus',   'slug' => 'event',         'icon' => '🎉', 'color' => '#f97316', 'description' => 'Acara & kegiatan kampus',      'sort_order' => 7],
            ['name' => 'Jual Beli',      'slug' => 'jual-beli',     'icon' => '🛒', 'color' => '#14b8a6', 'description' => 'Marketplace mahasiswa',        'sort_order' => 8],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // =====================
        // USERS
        // =====================
        $admin = User::create([
            'name'       => 'Admin UnissVerse',
            'username'   => 'admin',
            'email'      => 'admin@unissverse.ac.id',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'bio'        => 'Admin resmi forum UnissVerse 🌐',
            'is_verified'=> true,
            'faculty'    => 'Pusat TIK',
            'email_verified_at' => now(),
        ]);

        $dosen = User::create([
            'name'       => 'Dr. Rizki Prasetyo, M.Kom',
            'username'   => 'dr_rizki',
            'email'      => 'rizki.prasetyo@dosen.univ.ac.id',
            'password'   => Hash::make('password'),
            'role'       => 'lecturer',
            'bio'        => 'Dosen Informatika. Peneliti AI & Machine Learning 🤖',
            'faculty'    => 'Teknik',
            'major'      => 'Informatika',
            'is_verified'=> true,
            'email_verified_at' => now(),
        ]);

        $users = [
            ['name' => 'Budi Santoso',    'username' => 'budi_s',     'email' => 'budi@mhs.univ.ac.id',    'nim' => '20230001', 'faculty' => 'Teknik',   'major' => 'Informatika',       'year' => 2023],
            ['name' => 'Sari Dewi',       'username' => 'sari_dewi',  'email' => 'sari@mhs.univ.ac.id',    'nim' => '20230002', 'faculty' => 'Ekonomi',  'major' => 'Manajemen',         'year' => 2023],
            ['name' => 'Fajar Nugraha',   'username' => 'fajar_n',    'email' => 'fajar@mhs.univ.ac.id',   'nim' => '20220010', 'faculty' => 'Teknik',   'major' => 'Teknik Sipil',      'year' => 2022],
            ['name' => 'Putri Rahayu',    'username' => 'putri_r',    'email' => 'putri@mhs.univ.ac.id',   'nim' => '20230015', 'faculty' => 'FISIP',    'major' => 'Komunikasi',        'year' => 2023],
            ['name' => 'Andi Wijaya',     'username' => 'andi_w',     'email' => 'andi@mhs.univ.ac.id',    'nim' => '20210005', 'faculty' => 'Hukum',    'major' => 'Ilmu Hukum',        'year' => 2021],
            ['name' => 'Nadia Permata',   'username' => 'nadia_p',    'email' => 'nadia@mhs.univ.ac.id',   'nim' => '20230020', 'faculty' => 'Teknik',   'major' => 'Sistem Informasi',  'year' => 2023],
            ['name' => 'Reza Firmansyah', 'username' => 'reza_f',     'email' => 'reza@mhs.univ.ac.id',    'nim' => '20220030', 'faculty' => 'Ekonomi',  'major' => 'Akuntansi',         'year' => 2022],
            ['name' => 'Maya Sari',       'username' => 'maya_s',     'email' => 'maya@mhs.univ.ac.id',    'nim' => '20230025', 'faculty' => 'Psikologi','major' => 'Psikologi',         'year' => 2023],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $createdUsers[] = User::create(array_merge($userData, [
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]));
        }

        // =====================
        // SAMPLE POSTS
        // =====================
        $samplePosts = [
            [
                'user'    => $admin,
                'cat'     => 'akademik',
                'content' => "Selamat datang di UnissVerse! 🎉\n\nIni adalah forum diskusi resmi mahasiswa universitas kita. Yuk gunakan platform ini untuk:\n\n📚 Diskusi akademik\n💼 Cari info beasiswa & magang\n🤝 Bangun komunitas kampus\n\n#UnissVerse #ForumKampus #Mahasiswa",
            ],
            [
                'user'    => $dosen,
                'cat'     => 'akademik',
                'content' => "📢 Pengumuman untuk mahasiswa Informatika 2023:\n\nUTS Algoritma & Pemrograman akan dilaksanakan Senin, 20 Mei pukul 08.00–10.00 di Gedung C Ruang 301.\n\nMateri: Sorting, Searching, Rekursi\n\nSemangat belajarnya! 💪 #UTS #Informatika #Algoritma",
            ],
            [
                'user'    => $createdUsers[0],
                'cat'     => 'curhat',
                'content' => "Guys, ada yang ngerasain nggak? Kantin kampus makin rame tapi pilihan makanannya makin dikit 😭\n\nPadahal aku udah ngantri 20 menit eh tinggal nasi padang doang yang tersisa wkwk\n\nYuk suarain bareng biar pihak kampus nambahin tenant! #KantinKampus #MahasiswaLapar",
            ],
            [
                'user'    => $createdUsers[1],
                'cat'     => 'beasiswa',
                'content' => "HOT INFO 🔥 Beasiswa LPDP 2024 batch 2 udah dibuka!\n\nDeadline: 30 Juni 2024\nCoverage: Biaya kuliah + living allowance + tiket PP\n\nUntuk yang mau lanjut S2/S3, ini kesempatan emas banget. Aku waktu itu apply 3x sebelum akhirnya lolos, jadi jangan menyerah ya!\n\nAda yang mau sharing tips lolos LPDP? 👇 #Beasiswa #LPDP #Scholarship",
            ],
            [
                'user'    => $createdUsers[2],
                'cat'     => 'lowongan',
                'content' => "Lagi cari intern Frontend Developer!\n\n🏢 Startup Fintech di Jakarta Selatan\n⏰ Part-time 3 hari/minggu\n💰 Honorarium Rp 1,5jt/bulan\n📋 Skill: React.js / Vue.js\n\nKirim CV ke dm aku atau email ke rekrutmen@company.com\nDeadline: 25 Mei 2024 #Lowongan #Magang #FrontendDev",
            ],
            [
                'user'    => $createdUsers[3],
                'cat'     => 'organisasi',
                'content' => "BEM Fakultas FISIP open recruitment 2024! 🙌\n\nDivisi yang dibuka:\n- Kajian & Advokasi\n- Media & Komunikasi\n- Kewirausahaan\n- Sosial Masyarakat\n\nDaftar sebelum 15 Mei ya! Link di bio\n\n#BEM #FISIP #OpenRek #OrganisasiMahasiswa",
            ],
            [
                'user'    => $createdUsers[4],
                'cat'     => 'akademik',
                'content' => "Tips buat adik-adik yang baru masuk kuliah:\n\n1. Jangan skip kelas di semester awal, nanti nyesel beneran\n2. Kenalan sama kakak tingkat, mereka bisa bantu banget\n3. Aktif di UKM minimal 1\n4. Manfaatkan perpustakaan!\n5. Jaga kesehatan & tidur yang cukup 😴\n\nSemangat ya! #TipsMahasiswaBaru #KehidupanKampus",
            ],
            [
                'user'    => $createdUsers[5],
                'cat'     => 'kos-hunian',
                'content' => "Cari teman kos dong! 🏠\n\nAku lagi nyari 1 orang lagi buat isi kamar di kos dekat kampus (5 menit jalan kaki)\n\n✅ AC\n✅ WiFi kenceng\n✅ Dapur bersama\n✅ Parkir motor\n💰 Rp 700rb/bulan (split 2 orang)\n\nDM kalau minat! #CariKos #KostDekatKampus",
            ],
        ];

        $createdPosts = [];
        foreach ($samplePosts as $p) {
            $cat = Category::where('slug', $p['cat'])->first();
            $post = Post::create([
                'user_id'     => $p['user']->id,
                'category_id' => $cat?->id,
                'content'     => $p['content'],
                'visibility'  => 'public',
                'likes_count' => rand(0, 80),
                'reposts_count' => rand(0, 20),
                'views_count' => rand(10, 500),
            ]);
            $createdPosts[] = $post;

            // Extract hashtags
            preg_match_all('/#(\w+)/', $p['content'], $matches);
            foreach ($matches[1] as $tag) {
                $hashtag = Hashtag::firstOrCreate(['name' => strtolower($tag)]);
                $hashtag->increment('posts_count');
                $post->hashtags()->syncWithoutDetaching([$hashtag->id]);
            }
        }

        // =====================
        // SAMPLE REPLIES
        // =====================
        $replies = [
            ['parent' => $createdPosts[0], 'user' => $createdUsers[0], 'content' => "Siap! Semangat UnissVerse 🚀 Seneng banget akhirnya ada forum kayak gini buat kampus kita!"],
            ['parent' => $createdPosts[0], 'user' => $createdUsers[1], 'content' => "Mantap banget ini, udah lama nunggu platform kayak gini. Kalau bisa tambahin fitur tukar buku teks juga dong!"],
            ['parent' => $createdPosts[1], 'user' => $createdUsers[0], 'content' => "Siap Pak Rizki! Ada review session sebelum UTS nggak? 🙏"],
            ['parent' => $createdPosts[3], 'user' => $createdUsers[6], 'content' => "Wahhh thanks info LPDP-nya! Aku udah nyiapin berkas dari semester lalu nih. Kalau boleh share SOP-nya dong buat referensi 🙏"],
        ];

        foreach ($replies as $r) {
            $reply = Post::create([
                'user_id'   => $r['user']->id,
                'parent_id' => $r['parent']->id,
                'content'   => $r['content'],
                'visibility'=> 'public',
                'likes_count' => rand(0, 15),
            ]);
            $r['parent']->increment('replies_count');
        }

        // =====================
        // FOLLOWS
        // =====================
        $admin->following()->attach($dosen->id);
        foreach ($createdUsers as $u) {
            $u->following()->attach($admin->id);
            if (rand(0, 1)) $u->following()->attach($dosen->id);
        }

        $this->command->info('✅ UnissVerse seeded successfully!');
        $this->command->info('📧 Login: admin@unissverse.ac.id | password: password');
    }
}
