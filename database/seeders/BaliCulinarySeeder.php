<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CulinaryStory;
use App\Models\Food;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BaliCulinarySeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id')
            ?? User::query()->value('id');

        $categoriesData = [
            'Makanan utama',
            'Lauk / hidangan pendamping',
            'Makanan utama / nasi bungkus',
            'Minuman tradisional',
        ];

        $categories = [];
        foreach ($categoriesData as $catName) {
            $slug = Str::slug($catName);
            $categories[$catName] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $catName]
            );
        }

        $foodsData = [
            [
                'category' => 'Makanan utama',
                'name' => 'Ayam Betutu Gilimanuk',
                'origin_area' => 'Gilimanuk, Kabupaten Jembrana, Bali',
                'short_description' => 'Ayam utuh dimasak perlahan dengan bumbu Bali yang kaya rempah hingga daging empuk dan bumbu meresap. Versi Gilimanuk dikenal dengan karakter rasa yang kuat dan cenderung pedas. Resep ini merupakan adaptasi rumahan dengan teknik ungkep; teknik tradisional dan racikan tiap keluarga/warung dapat berbeda.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Ayam Betutu Gilimanuk',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 120,
                    'servings' => 5,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Ayam utuh', 'amount' => '1', 'unit' => 'ekor', 'notes' => 'Ukuran ±1,2–1,5 kg, bersihkan'],
                        ['name' => 'Air jeruk nipis', 'amount' => '2', 'unit' => 'sdm', 'notes' => 'Untuk melumuri ayam'],
                        ['name' => 'Garam', 'amount' => '1½', 'unit' => 'sdt', 'notes' => 'Untuk melumuri ayam'],
                        ['name' => 'Bawang merah', 'amount' => '100', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Bawang putih', 'amount' => '8', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Cabai rawit merah', 'amount' => '8–12', 'unit' => 'buah', 'notes' => 'Sesuaikan selera'],
                        ['name' => 'Cabai merah besar', 'amount' => '5', 'unit' => 'buah', 'notes' => null],
                        ['name' => 'Kunyit', 'amount' => '4', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Jahe', 'amount' => '4', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Lengkuas', 'amount' => '4', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Kencur', 'amount' => '3', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Serai', 'amount' => '3', 'unit' => 'batang', 'notes' => 'Ambil bagian putih'],
                        ['name' => 'Kemiri sangrai', 'amount' => '5', 'unit' => 'butir', 'notes' => null],
                        ['name' => 'Ketumbar', 'amount' => '1', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Merica', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Terasi matang', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Opsional'],
                        ['name' => 'Daun jeruk', 'amount' => '4', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Daun salam', 'amount' => '2', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Minyak kelapa/minyak goreng', 'amount' => '2', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Air', 'amount' => '500–700', 'unit' => 'ml', 'notes' => 'Atau secukupnya'],
                        ['name' => 'Gula merah sisir', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Opsional'],
                        ['name' => 'Pelengkap (nasi putih, sambal matah, kacang goreng)', 'amount' => '1', 'unit' => 'set', 'notes' => 'Pelengkap penyajian'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Lumuri ayam dengan air jeruk nipis dan garam. Diamkan 10 menit, lalu bilas dan tiriskan.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang merah, bawang putih, cabai, kunyit, jahe, lengkuas, kencur, kemiri, ketumbar, merica, dan terasi.'],
                        ['step_number' => 3, 'instruction' => 'Rajang halus serai. Panaskan minyak, tumis bumbu halus bersama serai, daun jeruk, dan daun salam sampai matang serta harum.'],
                        ['step_number' => 4, 'instruction' => 'Ambil sebagian bumbu untuk melumuri bagian luar dan rongga ayam. Sisakan bumbu untuk proses memasak.'],
                        ['step_number' => 5, 'instruction' => 'Masukkan ayam ke panci besar. Tambahkan sisa bumbu dan air secukupnya. Tutup panci dan masak dengan api kecil.'],
                        ['step_number' => 6, 'instruction' => 'Balik ayam sesekali dan siram dengan bumbu. Masak sekitar 90–120 menit atau sampai ayam matang dan empuk. Tambahkan sedikit air bila kuah terlalu cepat menyusut.'],
                        ['step_number' => 7, 'instruction' => 'Jika ingin permukaan lebih kering, panggang sebentar ayam yang sudah matang sambil diolesi sisa bumbu.'],
                        ['step_number' => 8, 'instruction' => 'Periksa kematangan sampai bagian terdalam ayam mencapai suhu aman 74°C. Sajikan dengan nasi dan pelengkap.'],
                    ],
                ],
            ],
            [
                'category' => 'Lauk / hidangan pendamping',
                'name' => 'Sate Lilit Ikan',
                'origin_area' => 'Klungkung, Bali',
                'short_description' => 'Sate lilit dibuat dari ikan yang dicincang atau dihaluskan, dicampur kelapa dan bumbu Bali, lalu dililitkan pada batang serai atau tusuk pipih. Sate lilit dikenal luas dalam tradisi kuliner Bali dan dapat dibuat dari beberapa jenis protein; versi ini menggunakan ikan laut.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Sate Lilit Ikan',
                    'prep_time_minutes' => 35,
                    'cook_time_minutes' => 25,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daging ikan tenggiri atau tuna tanpa kulit dan duri', 'amount' => '500', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Kelapa parut setengah tua', 'amount' => '100', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Santan kental', 'amount' => '2', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Bawang merah', 'amount' => '8', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Bawang putih', 'amount' => '4', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Cabai merah keriting', 'amount' => '3', 'unit' => 'buah', 'notes' => null],
                        ['name' => 'Cabai rawit', 'amount' => '3', 'unit' => 'buah', 'notes' => 'Opsional'],
                        ['name' => 'Kemiri sangrai', 'amount' => '3', 'unit' => 'butir', 'notes' => null],
                        ['name' => 'Kunyit', 'amount' => '3', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Kencur', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Lengkuas', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Serai', 'amount' => '1', 'unit' => 'batang', 'notes' => 'Ambil bagian putih'],
                        ['name' => 'Daun jeruk', 'amount' => '3', 'unit' => 'lembar', 'notes' => 'Iris sangat halus'],
                        ['name' => 'Ketumbar bubuk', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Garam', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Atau sesuai selera'],
                        ['name' => 'Gula merah sisir', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Minyak untuk menumis', 'amount' => '1', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Batang serai besar atau tusuk sate pipih', 'amount' => '12', 'unit' => 'batang', 'notes' => null],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Pastikan ikan segar, buang seluruh duri, lalu cincang atau proses singkat sampai lengket tetapi tidak menjadi cair.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, kencur, lengkuas, serai, ketumbar, garam, dan gula merah.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu halus dengan sedikit minyak sampai matang dan harum. Dinginkan sebelum dicampurkan ke ikan.'],
                        ['step_number' => 4, 'instruction' => 'Campurkan ikan, kelapa parut, bumbu tumis, santan, dan irisan daun jeruk. Aduk sampai adonan menyatu dan dapat dibentuk.'],
                        ['step_number' => 5, 'instruction' => 'Ambil satu bagian adonan, tempelkan pada batang serai atau tusuk pipih, lalu lilitkan dan padatkan dengan tangan bersih.'],
                        ['step_number' => 6, 'instruction' => 'Panggang di atas bara atau grill pan dengan api sedang. Putar secara berkala sampai seluruh sisi matang.'],
                        ['step_number' => 7, 'instruction' => 'Pastikan bagian tengah sate matang sempurna; jangan menyajikan ikan yang masih mentah.'],
                        ['step_number' => 8, 'instruction' => 'Sajikan hangat bersama nasi, sambal matah, atau sayuran pendamping.'],
                    ],
                ],
            ],
            [
                'category' => 'Lauk / hidangan pendamping',
                'name' => 'Lawar Kuwir',
                'origin_area' => 'Denpasar, Bali',
                'short_description' => 'Lawar merupakan campuran daging, sayuran, kelapa, dan bumbu Bali yang dicincang serta diaduk hingga menyatu. Kuwir merujuk pada bebek entok/Muscovy duck. Resep ini menggunakan daging kuwir matang dan sayuran rebus agar lebih sesuai untuk pengolahan rumahan yang aman.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Lawar Kuwir',
                    'prep_time_minutes' => 40,
                    'cook_time_minutes' => 50,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daging kuwir/entok tanpa tulang', 'amount' => '300', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Nangka muda', 'amount' => '150', 'unit' => 'g', 'notes' => 'Rebus dan cincang'],
                        ['name' => 'Kacang panjang', 'amount' => '150', 'unit' => 'g', 'notes' => 'Potong kecil dan rebus'],
                        ['name' => 'Kelapa parut setengah tua', 'amount' => '100', 'unit' => 'g', 'notes' => 'Sangrai ringan'],
                        ['name' => 'Bawang merah', 'amount' => '5', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Bawang putih', 'amount' => '4', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Cabai merah keriting', 'amount' => '4', 'unit' => 'buah', 'notes' => null],
                        ['name' => 'Cabai rawit', 'amount' => '3', 'unit' => 'buah', 'notes' => 'Opsional'],
                        ['name' => 'Kemiri sangrai', 'amount' => '3', 'unit' => 'butir', 'notes' => null],
                        ['name' => 'Kunyit', 'amount' => '3', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Jahe', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Lengkuas', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Kencur', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Serai', 'amount' => '1', 'unit' => 'batang', 'notes' => null],
                        ['name' => 'Daun jeruk', 'amount' => '3', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Ketumbar', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Merica', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Garam', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Atau sesuai selera'],
                        ['name' => 'Minyak untuk menumis', 'amount' => '1', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Air untuk merebus', 'amount' => '1', 'unit' => 'secukupnya', 'notes' => 'Secukupnya'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Rebus daging kuwir sampai matang dan empuk. Tiriskan, dinginkan sebentar, lalu cincang kecil. Simpan sedikit kaldu bila ingin digunakan untuk melembapkan campuran.'],
                        ['step_number' => 2, 'instruction' => 'Rebus nangka muda dan kacang panjang secara terpisah sampai matang tetapi tidak terlalu lembek. Tiriskan.'],
                        ['step_number' => 3, 'instruction' => 'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, jahe, lengkuas, kencur, ketumbar, dan merica.'],
                        ['step_number' => 4, 'instruction' => 'Rajang serai dan daun jeruk. Tumis bumbu halus bersama serai serta daun jeruk sampai matang dan harum.'],
                        ['step_number' => 5, 'instruction' => 'Masukkan daging kuwir cincang ke dalam bumbu. Aduk dan masak beberapa menit agar bumbu meresap.'],
                        ['step_number' => 6, 'instruction' => 'Campurkan daging berbumbu dengan nangka muda, kacang panjang, dan kelapa parut sangrai.'],
                        ['step_number' => 7, 'instruction' => 'Aduk rata, koreksi garam, dan tambahkan sedikit kaldu jika campuran terlalu kering.'],
                        ['step_number' => 8, 'instruction' => 'Sajikan segera sebagai lauk bersama nasi putih dan pelengkap Bali. Simpan sisa makanan dalam lemari pendingin.'],
                    ],
                ],
            ],
            [
                'category' => 'Makanan utama / nasi bungkus',
                'name' => 'Nasi Jinggo',
                'origin_area' => 'Denpasar, Bali',
                'short_description' => 'Nasi Jinggo adalah nasi bungkus porsi kecil yang lazim dibungkus daun pisang dan disajikan dengan lauk serta sambal. Isian yang umum dijumpai sekarang antara lain ayam suwir, mie goreng, tempe, dan sambal. Isi dan asal-usul nama memiliki beberapa versi; resep ini adalah versi rumahan dengan ayam suwir.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Nasi Jinggo',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 45,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Nasi putih matang', 'amount' => '400', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Daun pisang untuk membungkus', 'amount' => '4', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Dada/paha ayam tanpa tulang', 'amount' => '250', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Daun salam', 'amount' => '2', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Daun jeruk', 'amount' => '2', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Serai', 'amount' => '1', 'unit' => 'batang', 'notes' => 'Memarkan'],
                        ['name' => 'Bawang putih', 'amount' => '3', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Bawang merah', 'amount' => '5', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Cabai merah keriting', 'amount' => '3', 'unit' => 'buah', 'notes' => null],
                        ['name' => 'Cabai rawit', 'amount' => '5', 'unit' => 'buah', 'notes' => 'Atau sesuai selera'],
                        ['name' => 'Kemiri', 'amount' => '2', 'unit' => 'butir', 'notes' => null],
                        ['name' => 'Kunyit', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Lengkuas', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Ketumbar', 'amount' => '1', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Garam', 'amount' => '½', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Gula merah', 'amount' => '1', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Minyak', 'amount' => '2', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Tempe', 'amount' => '100', 'unit' => 'g', 'notes' => 'Potong kecil'],
                        ['name' => 'Mie telur matang', 'amount' => '100', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Kecap manis', 'amount' => '2', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Minyak untuk menggoreng', 'amount' => '1', 'unit' => 'secukupnya', 'notes' => 'Secukupnya'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Rebus ayam bersama daun salam dan sedikit garam sampai matang. Angkat, dinginkan, lalu suwir halus.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, lengkuas, dan ketumbar.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu halus dengan minyak bersama daun jeruk dan serai sampai matang. Masukkan ayam suwir, garam, dan gula merah. Aduk sampai bumbu merata dan agak kering.'],
                        ['step_number' => 4, 'instruction' => 'Potong tempe kecil-kecil, goreng hingga matang. Tumis sebentar dengan sedikit bumbu dan kecap manis bila ingin membuat tempe manis.'],
                        ['step_number' => 5, 'instruction' => 'Tumis mie matang dengan sedikit bawang, kecap, dan garam sampai tercampur.'],
                        ['step_number' => 6, 'instruction' => 'Bersihkan daun pisang, layukan sebentar di atas api kecil agar lentur. Siapkan empat lembar pembungkus.'],
                        ['step_number' => 7, 'instruction' => 'Letakkan nasi dalam porsi kecil di atas daun pisang. Tambahkan ayam suwir, tempe, mie, dan sambal sesuai selera.'],
                        ['step_number' => 8, 'instruction' => 'Lipat dan sematkan pembungkus. Sajikan segera. Jika disimpan, dinginkan dengan cepat dan simpan dalam lemari pendingin.'],
                    ],
                ],
            ],
            [
                'category' => 'Makanan utama',
                'name' => 'Tipat Blayag',
                'origin_area' => 'Buleleng, Bali Utara',
                'short_description' => 'Tipat Blayag adalah hidangan khas Buleleng yang menggunakan tipat berbentuk lonjong dari beras dan janur, disajikan dengan ayam berbumbu, urap sayur, kuah kuning kental, serta pelengkap seperti kacang atau kedelai goreng. Racikan pelengkap dapat berbeda antarpedagang dan keluarga.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Tipat Blayag',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 180,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => 'https://www.youtube.com/watch?v=46JjPTfMJi8',
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Beras (untuk tipat)', 'amount' => '250', 'unit' => 'g', 'notes' => 'Janur/daun kelapa muda untuk bungkus & tali pengikat'],
                        ['name' => 'Ayam', 'amount' => '300', 'unit' => 'g', 'notes' => 'Potong beberapa bagian'],
                        ['name' => 'Kacang panjang', 'amount' => '200', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Tauge', 'amount' => '100', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Kelapa parut untuk urap', 'amount' => '100', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Tepung beras', 'amount' => '2', 'unit' => 'sdm', 'notes' => 'Larutkan dengan sedikit air'],
                        ['name' => 'Air kaldu ayam', 'amount' => '500', 'unit' => 'ml', 'notes' => 'Atau secukupnya'],
                        ['name' => 'Santan encer', 'amount' => '200', 'unit' => 'ml', 'notes' => null],
                        ['name' => 'Serai', 'amount' => '2', 'unit' => 'batang', 'notes' => 'Memarkan'],
                        ['name' => 'Daun jeruk', 'amount' => '3', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Daun salam', 'amount' => '2', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Bawang merah', 'amount' => '8', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Bawang putih', 'amount' => '5', 'unit' => 'siung', 'notes' => null],
                        ['name' => 'Kemiri sangrai', 'amount' => '4', 'unit' => 'butir', 'notes' => null],
                        ['name' => 'Kunyit', 'amount' => '3', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Jahe', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Lengkuas', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Kencur', 'amount' => '2', 'unit' => 'cm', 'notes' => null],
                        ['name' => 'Cabai merah besar', 'amount' => '2', 'unit' => 'buah', 'notes' => null],
                        ['name' => 'Cabai rawit', 'amount' => '3', 'unit' => 'buah', 'notes' => 'Opsional'],
                        ['name' => 'Ketumbar', 'amount' => '1', 'unit' => 'sdt', 'notes' => null],
                        ['name' => 'Terasi matang', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Opsional'],
                        ['name' => 'Garam', 'amount' => '1', 'unit' => 'sdt', 'notes' => 'Atau sesuai selera'],
                        ['name' => 'Minyak', 'amount' => '2', 'unit' => 'sdm', 'notes' => null],
                        ['name' => 'Pelengkap (kedelai/kacang goreng, bawang goreng, sambal)', 'amount' => '1', 'unit' => 'set', 'notes' => 'Pelengkap penyajian'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Cuci beras. Isi selongsong janur sekitar setengah penuh, ikat rapat, dan sisakan ruang untuk beras mengembang.'],
                        ['step_number' => 2, 'instruction' => 'Rebus tipat dalam panci besar selama sekitar 3 jam atau sampai padat dan matang. Pastikan seluruh tipat terendam; tambahkan air panas bila berkurang. Angkat dan tiriskan.'],
                        ['step_number' => 3, 'instruction' => 'Haluskan bawang merah, bawang putih, kemiri, kunyit, jahe, lengkuas, kencur, cabai, ketumbar, dan terasi.'],
                        ['step_number' => 4, 'instruction' => 'Tumis bumbu halus bersama serai, daun jeruk, dan daun salam sampai matang dan harum. Sisihkan sebagian untuk ayam dan kuah.'],
                        ['step_number' => 5, 'instruction' => 'Masukkan ayam ke panci, tambahkan sebagian bumbu dan air. Masak sampai ayam matang dan empuk. Angkat ayam, suwir dagingnya, lalu sisihkan kaldunya.'],
                        ['step_number' => 6, 'instruction' => 'Untuk kuah, panaskan kaldu bersama sisa bumbu dan santan. Masukkan larutan tepung beras sedikit demi sedikit sambil diaduk sampai kuah mengental. Koreksi garam.'],
                        ['step_number' => 7, 'instruction' => 'Rebus kacang panjang hingga matang-renyah dan tauge sebentar saja. Campurkan kelapa parut dengan sedikit bumbu tumis dan garam, lalu kukus atau sangrai sampai matang untuk urap.'],
                        ['step_number' => 8, 'instruction' => 'Potong tipat setelah dingin. Tata dalam piring bersama ayam suwir dan urap, siram kuah kuning, lalu tambahkan kedelai/kacang goreng dan bawang goreng.'],
                        ['step_number' => 9, 'instruction' => 'Sajikan hangat. Pastikan kuah dan ayam disimpan pada suhu aman jika tidak langsung disajikan.'],
                    ],
                ],
            ],
            [
                'category' => 'Minuman tradisional',
                'name' => 'Es Daluman',
                'origin_area' => 'Badung, Bali',
                'short_description' => 'Es Daluman merupakan minuman tradisional Bali yang memadukan jeli hijau dari daun daluman (cincau hijau), santan, sirup gula aren atau gula merah, dan es. Daun diremas atau diolah hingga sari alaminya membentuk tekstur jeli setelah didiamkan.',
                'thumbnail' => null,
                'approval_status' => 'approved',
                'recipe' => [
                    'title' => 'Resep Es Daluman',
                    'prep_time_minutes' => 25,
                    'cook_time_minutes' => 20,
                    'servings' => 4,
                    'difficulty' => 'Mudah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daun daluman segar', 'amount' => '100', 'unit' => 'g', 'notes' => 'Pilih daun yang bersih dan layak konsumsi'],
                        ['name' => 'Air matang dingin untuk meremas daun', 'amount' => '700', 'unit' => 'ml', 'notes' => null],
                        ['name' => 'Santan', 'amount' => '400', 'unit' => 'ml', 'notes' => null],
                        ['name' => 'Daun pandan', 'amount' => '1', 'unit' => 'lembar', 'notes' => null],
                        ['name' => 'Garam', 'amount' => '1', 'unit' => 'sejumput', 'notes' => 'Sejumput garam'],
                        ['name' => 'Gula aren/gula merah sisir', 'amount' => '150', 'unit' => 'g', 'notes' => null],
                        ['name' => 'Air untuk sirup', 'amount' => '150', 'unit' => 'ml', 'notes' => null],
                        ['name' => 'Es batu', 'amount' => '1', 'unit' => 'secukupnya', 'notes' => 'Secukupnya'],
                        ['name' => 'Air matang tambahan', 'amount' => '1', 'unit' => 'secukupnya', 'notes' => 'Bila diperlukan'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Petik daun daluman yang segar, buang bagian yang rusak, lalu cuci bersih di bawah air mengalir.'],
                        ['step_number' => 2, 'instruction' => 'Remas daun dengan air matang dingin menggunakan tangan bersih sampai air berubah hijau dan agak kental. Proses ini dapat dilakukan bertahap.'],
                        ['step_number' => 3, 'instruction' => 'Saring cairan untuk memisahkan ampas daun. Tuang ke wadah bersih dan diamkan di lemari pendingin sampai mengental menjadi jeli.'],
                        ['step_number' => 4, 'instruction' => 'Untuk santan, masak santan bersama daun pandan dan sejumput garam dengan api kecil sambil diaduk. Jangan biarkan santan pecah. Dinginkan.'],
                        ['step_number' => 5, 'instruction' => 'Untuk sirup, rebus gula aren dengan air sampai larut dan sedikit mengental. Saring bila perlu, lalu dinginkan.'],
                        ['step_number' => 6, 'instruction' => 'Potong atau sendok jeli daluman ke dalam gelas.'],
                        ['step_number' => 7, 'instruction' => 'Tambahkan sirup gula aren, santan dingin, dan es batu.'],
                        ['step_number' => 8, 'instruction' => 'Aduk ringan sebelum diminum. Sajikan segera dan simpan bahan olahan dalam lemari pendingin.'],
                    ],
                ],
            ],
        ];

        $seededFoods = [];

        foreach ($foodsData as $item) {
            $category = $categories[$item['category']];
            $foodSlug = Str::slug($item['name']);

            $food = Food::updateOrCreate(
                ['slug' => $foodSlug],
                [
                    'user_id' => $authorId,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'origin_area' => $item['origin_area'],
                    'short_description' => $item['short_description'],
                    'thumbnail' => $item['thumbnail'],
                    'approval_status' => $item['approval_status'],
                ]
            );

            $seededFoods[$item['name']] = $food;

            $recipeData = $item['recipe'];
            $recipe = Recipe::updateOrCreate(
                [
                    'food_id' => $food->id,
                    'title' => $recipeData['title'],
                ],
                [
                    'prep_time_minutes' => $recipeData['prep_time_minutes'],
                    'cook_time_minutes' => $recipeData['cook_time_minutes'],
                    'servings' => $recipeData['servings'],
                    'difficulty' => $recipeData['difficulty'],
                    'video_url' => $recipeData['video_url'],
                    'approval_status' => $recipeData['approval_status'],
                ]
            );

            RecipeIngredient::where('recipe_id', $recipe->id)->delete();
            foreach ($recipeData['ingredients'] as $ingItem) {
                $ingredient = Ingredient::updateOrCreate(
                    ['name' => $ingItem['name']],
                    ['name' => $ingItem['name']]
                );

                RecipeIngredient::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ingredient->id,
                    'amount' => $ingItem['amount'],
                    'unit' => $ingItem['unit'],
                    'notes' => $ingItem['notes'],
                ]);
            }

            RecipeStep::where('recipe_id', $recipe->id)->delete();
            foreach ($recipeData['steps'] as $stepItem) {
                RecipeStep::create([
                    'recipe_id' => $recipe->id,
                    'step_number' => $stepItem['step_number'],
                    'instruction' => $stepItem['instruction'],
                    'image' => null,
                ]);
            }
        }

        $storiesData = [
            [
                'food_name' => 'Ayam Betutu Gilimanuk',
                'title' => 'Ayam Betutu: Dari Tradisi Memasak Bali hingga Identitas Gilimanuk',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Di Bali, betutu bukan sekadar ayam berbumbu pedas. Hidangan ini tumbuh dari tradisi memasak yang menempatkan rempah sebagai bagian penting dari rasa dan identitas kuliner. Ayam atau bebek dibaluri bumbu lengkap, kemudian dimasak perlahan sampai daging empuk dan bumbu meresap. Komposisi bumbu dapat berbeda menurut keluarga dan daerah, tetapi base genep sering menjadi dasar yang dikenal luas.',
                    'Sejarah awal betutu tidak dapat ditetapkan pada satu tanggal atau satu pencipta. Sejumlah tulisan menghubungkan perkembangan hidangan ini dengan tradisi kuliner Bali dan wilayah Gianyar. Dalam perkembangannya, betutu memiliki berbagai gaya daerah. Salah satu yang paling dikenal wisatawan adalah Betutu Gilimanuk, dengan karakter bumbu yang kuat dan rasa pedas yang menonjol.',
                    'Nama Gilimanuk kemudian semakin melekat pada hidangan ini melalui perjalanan usaha kuliner lokal. Salah satu kisah yang banyak diberitakan adalah Men Tempeh, yang memperkenalkan ayam betutu kepada para sopir dan penumpang yang singgah di kawasan terminal lama Gilimanuk. Dari pelanggan yang datang dan menyebarkan cerita dari mulut ke mulut, betutu Gilimanuk semakin dikenal. Kisah ini penting sebagai bagian dari sejarah popularitas versi Gilimanuk, tetapi bukan bukti bahwa seluruh tradisi betutu bermula dari satu warung.',
                    'Hari ini, ayam betutu dapat ditemukan dalam berbagai bentuk penyajian—dari hidangan rumah, menu upacara, sampai rumah makan. Perbedaan racikan bukan berarti salah satu versi tidak asli; justru variasi tersebut memperlihatkan bagaimana tradisi kuliner terus hidup dan menyesuaikan diri dengan lingkungan serta selera masyarakat.',
                ]),
            ],
            [
                'food_name' => 'Sate Lilit Ikan',
                'title' => 'Sate Lilit: Teknik Mengolah Ikan dengan Bumbu dan Api',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Sate lilit merupakan salah satu bentuk olahan sate yang memiliki ciri khas pada cara membentuknya. Alih-alih menusuk potongan daging seperti sate pada umumnya, bahan utama dicincang atau dihaluskan, dicampur dengan bumbu, kemudian dililitkan pada batang bambu pipih, pelepah kelapa, atau batang serai. Bentuk ini membuat bumbu menyatu dengan bahan utama dan menghasilkan permukaan yang terpanggang merata.',
                    'Dalam kuliner Bali, sate lilit dikenal dengan beberapa bahan dasar, termasuk ayam, babi, dan ikan laut. Versi ikan sangat masuk akal di wilayah pesisir karena masyarakat Bali memiliki tradisi mengolah hasil laut. Ikan dicampur dengan kelapa dan bumbu seperti bawang, cabai, kunyit, kencur, lengkuas, serta serai. Racikan setiap daerah dan keluarga dapat berbeda, sehingga tidak ada satu formula tunggal yang mewakili seluruh sate lilit Bali.',
                    'Sate lilit juga memiliki hubungan dengan tradisi penyajian makanan dalam kegiatan adat dan keagamaan. Dokumentasi kebudayaan Bali mencatat beragam jenis sate tradisional, termasuk sate pusut yang dikaitkan dengan bentuk lilitan. Dalam kehidupan sehari-hari, sate lilit kemudian berkembang menjadi hidangan yang dijual di pasar, rumah makan, dan disajikan sebagai pendamping nasi serta lauk Bali lainnya.',
                    'Ketika menggunakan ikan, kualitas bahan menjadi bagian penting dari hasil akhir. Ikan harus segar, durinya dibersihkan, dan adonan dipadatkan secukupnya agar tidak mudah lepas saat dipanggang. Aroma serai dan bumbu yang terkena panas menjadi salah satu ciri yang membuat sate lilit mudah dikenali. Hidangan ini memperlihatkan bagaimana teknik sederhana dapat mengubah bahan lokal menjadi sajian dengan karakter kuat.',
                ]),
            ],
            [
                'food_name' => 'Lawar Kuwir',
                'title' => 'Lawar Kuwir: Perpaduan Daging, Sayuran, Kelapa, dan Base Genep',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Lawar adalah salah satu hidangan penting dalam lanskap kuliner Bali. Secara umum, lawar dibuat dari campuran bahan hewani, sayuran, kelapa parut, dan bumbu yang dirajang atau dicampur hingga menyatu. Nama jenis lawar sering mengikuti bahan yang digunakan. Karena itu, lawar kuwir merujuk pada lawar yang menggunakan daging kuwir, yaitu bebek entok atau Muscovy duck.',
                    'Lawar memiliki banyak variasi. Ada lawar yang menggunakan nangka muda, kacang panjang, daun tertentu, atau bahan sayuran lain. Bumbu Bali—sering dikenal sebagai base genep—memberikan karakter rempah yang kuat. Dalam beberapa tradisi, lawar juga hadir dalam rangkaian kegiatan adat dan perayaan keluarga. Cara pengolahan dan bahan yang dipakai dapat berbeda antarwilayah maupun rumah tangga.',
                    'Lawar kuwir memperlihatkan keragaman tersebut melalui penggunaan daging bebek yang dimasak, dicincang, lalu dicampur dengan sayuran dan kelapa berbumbu. Hidangan ini menjadi salah satu pilihan lawar yang dikenal di Denpasar dan daerah lain. Perkembangannya juga terlihat melalui usaha kuliner yang memperkenalkan lawar kuwir kepada pengunjung yang ingin mencoba lawar dengan bahan selain babi. Salah satu contoh yang banyak diberitakan adalah Lawar Kuwir Pan Sinar di Denpasar, yang membantu meningkatkan perhatian publik terhadap olahan bebek ini.',
                    'Menariknya, lawar kuwir bukan hanya soal mengganti satu jenis daging dengan jenis lain. Tekstur daging bebek, kelapa, sayuran, serta bumbu harus seimbang agar hasilnya tidak terlalu kering atau terlalu berat. Beberapa penyajian melengkapinya dengan nasi, sate, jukut ares, atau lauk lain. Dari dapur keluarga hingga warung, lawar terus menunjukkan bahwa satu nama hidangan dapat memiliki banyak versi yang sama-sama menjadi bagian dari tradisi kuliner Bali.',
                ]),
            ],
            [
                'food_name' => 'Nasi Jinggo',
                'title' => 'Nasi Jinggo: Seporsi Nasi Kecil dan Cerita Kota yang Terus Berkembang',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Nasi Jinggo dikenal sebagai nasi bungkus berukuran kecil yang mudah ditemukan di Bali, terutama di kawasan perkotaan. Nasi dibungkus dengan daun pisang dan disajikan bersama lauk sederhana seperti ayam suwir, tempe, mi, sambal, atau pilihan lauk lain. Ukurannya yang praktis membuatnya cocok untuk orang yang membutuhkan makanan cepat, terjangkau, dan mudah dibawa.',
                    'Sejarah nama dan kemunculan Nasi Jinggo memiliki beberapa versi. Salah satu kisah yang diberitakan melalui penuturan keluarga Men Djenggo menyebut bahwa Ni Ketut Ngasti, yang dikenal sebagai Men Djenggo, menjual nasi bungkus di Denpasar pada sekitar dekade 1970-an. Nama Djenggo dikaitkan dengan panggilan masa kecil putranya, Henry Alexie Bloem. Menurut penuturan tersebut, nasi bungkus awalnya memiliki lauk yang tidak persis sama dengan komposisi Nasi Jinggo yang populer sekarang.',
                    'Namun, kisah Men Djenggo bukan satu-satunya versi asal-usul yang beredar. Ada pula penjelasan lain mengenai istilah \'jinggo\', termasuk cerita tentang harga dan penyebutan yang berkembang di masyarakat. Karena sumber sejarahnya tidak sepenuhnya tunggal, asal nama Nasi Jinggo sebaiknya disampaikan sebagai beberapa versi, bukan kesimpulan yang sudah final. Perubahan ejaan dan komposisi lauk juga menunjukkan bahwa makanan populer dapat berkembang mengikuti kebiasaan penjual dan pembelinya.',
                    'Dari waktu ke waktu, Nasi Jinggo menjadi bagian dari ritme kota Bali. Ia dijual pada sore atau malam hari, hadir di sekitar pasar, jalan, dan kawasan ramai, serta memiliki variasi lauk sesuai penjual. Kisah Men Djenggo memberi wajah manusia pada sejarah makanan ini, sementara keberadaan banyak pedagang menunjukkan bahwa Nasi Jinggo kini merupakan milik budaya makan masyarakat yang lebih luas.',
                ]),
            ],
            [
                'food_name' => 'Tipat Blayag',
                'title' => 'Tipat Blayag: Jejak Tradisi Beras dan Sajian Khas Bali Utara',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Tipat Blayag merupakan salah satu sajian yang dikenal sebagai kuliner khas Buleleng di Bali Utara. Hidangan ini menggunakan tipat berbentuk lonjong yang dibuat dari beras dan dibungkus dengan janur atau daun kelapa muda. Setelah direbus hingga padat, tipat dipotong dan disajikan bersama ayam berbumbu, sayuran urap, kuah kuning, serta pelengkap seperti kelapa berbumbu dan kacang atau kedelai goreng.',
                    'Blayag memiliki beberapa variasi bentuk dan penyajian. Dokumentasi kebudayaan Bali tentang blayag mencatat bahwa blayag di wilayah lain juga memiliki hubungan dengan tradisi pertanian dan perlengkapan upacara. Namun, informasi tersebut tidak boleh langsung dianggap sebagai sejarah khusus Tipat Blayag Buleleng tanpa pembuktian tambahan. Untuk versi Buleleng, ciri yang paling mudah dikenali adalah tipat janur lonjong dan penyajian bersama ayam serta kuah berbumbu.',
                    'Rasa hidangan ini banyak ditentukan oleh kuah ayam yang menggunakan bumbu Bali. Beberapa dokumentasi kuliner Buleleng menjelaskan penggunaan base genep, kaldu ayam, santan atau pengental, serta sayuran seperti kacang panjang dan tauge. Tipat yang direbus lama memberi tekstur padat dan kenyal, sementara kuah rempah menyatukan nasi, ayam, dan sayuran dalam satu piring.',
                    'Tipat Blayag memperlihatkan hubungan antara bahan sederhana—beras, janur, sayuran, dan rempah—dengan keterampilan memasak lokal. Kini hidangan ini dapat dijumpai di warung dan tempat makan di Buleleng maupun daerah lain. Meski penyajiannya dapat berubah, bentuk tipat dan kuah berbumbu tetap menjadi penanda yang membuatnya berbeda dari sajian tipat lainnya.',
                ]),
            ],
            [
                'food_name' => 'Es Daluman',
                'title' => 'Es Daluman: Dari Daun Hijau Menjadi Minuman Tradisional Bali',
                'thumbnail' => null,
                'gallery_images' => [],
                'video_url' => null,
                'approval_status' => 'approved',
                'content' => implode("\n\n", [
                    'Di tengah cuaca Bali yang hangat, segelas es daluman menawarkan kesegaran melalui bahan yang sederhana. Minuman ini dibuat dari jeli hijau yang berasal dari daun daluman, kemudian disajikan bersama santan, sirup gula merah atau gula aren, dan es. Daluman dikenal sebagai cincau hijau, tetapi tanaman dan cara pengolahannya memiliki ciri lokal yang membuat minuman ini akrab dalam keseharian masyarakat Bali.',
                    'Jeli daluman dibuat dengan meremas atau menguleni daun yang telah dicuci menggunakan air matang. Cairan hasil remasan kemudian disaring dan didiamkan sampai mengental secara alami. Proses ini membuat daluman memiliki tekstur lembut dan sedikit bergoyang. Setelah siap, jeli dipotong atau disendok ke dalam gelas, lalu diberi santan dan pemanis. Setiap penjual dapat memiliki perbandingan santan dan gula yang berbeda.',
                    'Es daluman bukan hanya minuman yang ditemukan di tempat wisata. Minuman ini juga hadir di warung tradisional dan pasar, menjadi pilihan sederhana untuk melepas dahaga. Di beberapa tempat, penjual minuman tradisional mempertahankan cara pengolahan daun dan penyajian yang telah dikenal pelanggan selama bertahun-tahun. Kisah para penjual tersebut dapat menjadi bagian dokumentasi lokal apabila tim memperoleh wawancara langsung dan izin untuk memuatnya.',
                    'Kesederhanaan es daluman memperlihatkan bagaimana tumbuhan yang tumbuh di sekitar masyarakat dapat diolah menjadi sajian yang dikenal luas. Daun, air, santan, gula, dan es membentuk perpaduan tekstur serta rasa yang khas. Dengan mendokumentasikan bahan dan prosesnya, kita turut mencatat pengetahuan kuliner sehari-hari yang sering dianggap biasa, padahal merupakan bagian dari warisan rasa suatu daerah.',
                ]),
            ],
        ];

        foreach ($storiesData as $storyItem) {
            $food = $seededFoods[$storyItem['food_name']] ?? null;
            if (! $food) {
                continue;
            }

            $gallery = array_slice($storyItem['gallery_images'] ?? [], 0, 6);

            CulinaryStory::updateOrCreate(
                ['slug' => Str::slug($storyItem['title'])],
                [
                    'food_id' => $food->id,
                    'user_id' => $authorId,
                    'title' => $storyItem['title'],
                    'content' => $storyItem['content'],
                    'thumbnail' => $storyItem['thumbnail'],
                    'gallery_images' => $gallery,
                    'video_url' => $storyItem['video_url'],
                    'approval_status' => $storyItem['approval_status'],
                    'rejection_reason' => null,
                ]
            );
        }
    }
}