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
        $authorId = User::query()->value('id');

        $categoriesData = [
            'Makanan Utama',
            'Sate & Olahan Daging',
            'Sayur & Pelengkap',
            'Lauk / Hidangan Pendamping',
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

        $items = [
            [
                'food' => [
                    'name' => 'Ayam Betutu Gilimanuk',
                    'category' => 'Makanan Utama',
                    'origin_area' => 'Gilimanuk, Kabupaten Jembrana, Bali',
                    'short_description' => 'Ayam utuh dimasak perlahan dengan bumbu Bali yang kaya rempah hingga daging empuk dan bumbu meresap. Versi Gilimanuk dikenal dengan karakter rasa yang kuat dan cenderung pedas. Resep ini merupakan adaptasi rumahan dengan teknik ungkep : teknik tradisional dan racikan tiap keluarga/warung dapat berbeda.',
                    'thumbnail' => 'Assets/images/foods/betutu.jpg',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Ayam Betutu Gilimanuk Bumbu Genep',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 150,
                    'servings' => 5,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Ayam utuh', 'amount' => 1, 'unit' => 'ekor', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air jeruk nipis', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 1.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang merah', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang putih', 'amount' => 8, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai rawit merah', 'amount' => 10, 'unit' => 'buah', 'notes' => 'Bahan Utama (8-12 buah)'],
                        ['name' => 'Cabai merah besar', 'amount' => 5, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kunyit', 'amount' => 4, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Jahe', 'amount' => 4, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Lengkuas', 'amount' => 4, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kencur', 'amount' => 3, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Serai', 'amount' => 3, 'unit' => 'batang', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kemiri sangrai', 'amount' => 5, 'unit' => 'butir', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ketumbar', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Merica', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Terasi matang', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun jeruk', 'amount' => 4, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun salam', 'amount' => 2, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak kelapa/minyak goreng', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air', 'amount' => 600, 'unit' => 'ml', 'notes' => 'Bahan Utama (500-700 ml)'],
                        ['name' => 'Gula merah sisir', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Pelengkap (nasi putih, sambal matah, kacang goreng)', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama'],
                    ],
                    'steps' => [
                        'Lumuri ayam dengan air jeruk nipis dan garam. Diamkan 10 menit, lalu bilas dan tiriskan.',
                        'Haluskan bawang merah, bawang putih, cabai, kunyit, jahe, lengkuas, kencur, kemiri, ketumbar, merica, dan terasi.',
                        'Rajang halus serai. Panaskan minyak, tumis bumbu halus bersama serai, daun jeruk, dan daun salam sampai matang serta harum.',
                        'Ambil sebagian bumbu untuk melumuri bagian luar dan rongga ayam. Sisakan bumbu untuk proses memasak.',
                        'Masukkan ayam ke panci besar. Tambahkan sisa bumbu dan air secukupnya. Tutup panci dan masak dengan api kecil.',
                        'Balik ayam sesekali dan siram dengan bumbu. Masak sekitar 90-120 menit atau sampai ayam matang dan empuk. Tambahkan sedikit air bila kuah terlalu cepat menyusut.',
                        'Jika ingin permukaan lebih kering, panggang sebentar ayam yang sudah matang sambil diolesi sisa bumbu.',
                        'Periksa kematangan sampai bagian terdalam ayam mencapai suhu aman 74°C. Sajikan dengan nasi dan pelengkap.',
                    ],
                ],
                'story' => [
                    'title' => 'Ayam Betutu: Dari Tradisi Memasak Bali hingga Identitas Gilimanuk',
                    'thumbnail' => 'Assets/images/foods/betutu1.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/betutu.jpg',
                        'Assets/images/foods/betutu2.jpg',
                        'Assets/images/foods/betutu3.jpg',
                        'Assets/images/foods/betutu4.jpg',
                        'Assets/images/foods/betutu5.jpg',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Di Bali, betutu bukan sekadar ayam berbumbu pedas. Hidangan ini tumbuh dari tradisi memasak yang menempatkan base genep sebagai pusat rasa, dipadukan dengan proses pemasakan yang sabar agar rempah menembus serat daging.',
                        'Di wilayah Gilimanuk, karakter betutu sering dikenal lebih berani dan pedas. Jejaknya kerap dikaitkan dengan perjalanan dan persinggahan di jalur barat Bali, tempat sajian mengenyangkan dan kaya bumbu menjadi penanda kehangatan jamuan.',
                        'Seiring waktu, teknik tradisional seperti membungkus dan memanggang dalam bara atau sekam berdampingan dengan adaptasi dapur rumahan menggunakan panci dan kukusan. Meski metodenya menyesuaikan kebutuhan zaman, esensinya tetap sama: kesabaran mengolah rempah.',
                        'Menghadirkan Ayam Betutu Gilimanuk dalam panduan kuliner berarti merawat cerita tentang bagaimana satu hidangan dapat membawa identitas daerah sekaligus ruang berbagi di meja makan.',
                    ]),
                ],
            ],
            [
                'food' => [
                    'name' => 'Sate Lilit Ikan',
                    'category' => 'Sate & Olahan Daging',
                    'origin_area' => 'Klungkung, Bali',
                    'short_description' => 'Sate lilit dibuat dari ikan yang dicincang atau dihaluskan, dicampur kelapa dan bumbu Bali, lalu dililitkan pada batang serai atau tusuk pipih. Sate lilit dikenal luas dalam tradisi kuliner Bali dan dapat dibuat dari beberapa jenis protein; versi ini menggunakan ikan laut.',
                    'thumbnail' => 'Assets/images/foods/sate.jpg',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Sate Lilit Ikan Khas Klungkung',
                    'prep_time_minutes' => 35,
                    'cook_time_minutes' => 60,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daging ikan tenggiri atau tuna tanpa kulit dan duri', 'amount' => 500, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kelapa parut setengah tua', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Santan kental', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang merah', 'amount' => 6, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang putih', 'amount' => 4, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai merah keriting', 'amount' => 3, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai rawit', 'amount' => 3, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kemiri sangrai', 'amount' => 3, 'unit' => 'butir', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kunyit', 'amount' => 3, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kencur', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Lengkuas', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Serai', 'amount' => 1, 'unit' => 'batang', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun jeruk', 'amount' => 3, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ketumbar bubuk', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Gula merah sisir', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak untuk menumis', 'amount' => 1, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Batang serai besar atau tusuk sate pipih', 'amount' => 12, 'unit' => 'batang', 'notes' => 'Bahan Utama'],
                    ],
                    'steps' => [
                        'Pastikan ikan segar, buang seluruh duri, lalu cincang atau proses singkat sampai lengket tetapi tidak menjadi cair.',
                        'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, kencur, lengkuas, serai, ketumbar, garam, dan gula merah.',
                        'Tumis bumbu halus dengan sedikit minyak sampai matang dan harum. Dinginkan sebelum dicampurkan ke ikan.',
                        'Campurkan ikan, kelapa parut, bumbu tumis, santan, dan irisan daun jeruk. Aduk sampai adonan menyatu dan dapat dibentuk.',
                        'Ambil satu bagian adonan, tempelkan pada batang serai atau tusuk pipih, lalu lilitkan dan padatkan dengan tangan bersih.',
                        'Panggang di atas bara atau grill pan dengan api sedang. Putar secara berkala sampai seluruh sisi matang.',
                        'Pastikan bagian tengah sate matang sempurna; jangan menyajikan ikan yang masih mentah.',
                        'Sajikan hangat bersama nasi, sambal matah, atau sayuran pendamping.',
                    ],
                ],
                'story' => [
                    'title' => 'Sate Lilit: Teknik Mengolah Ikan dengan Bumbu dan Api',
                    'thumbnail' => 'Assets/images/foods/sate3.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/sate.jpg',
                        'Assets/images/foods/sate1.jpg',
                        'Assets/images/foods/sate2.jpg',
                        'Assets/images/foods/sate4.jpg',
                        'Assets/images/foods/sate5.jpg',
                        'Assets/images/foods/sate3.jpg',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Sate lilit merupakan salah satu bentuk olahan sate yang memiliki ciri khas pada cara membentuknya. Ali-alih menusuk potongan daging seperti sate pada umumnya, bahan utama dicincang atau dihaluskan, dicampur dengan bumbu, kemudian dililitkan pada batang bambu pipih, pelepah kelapa, atau batang serai. Bentuk ini membuat bumbu menyatu dengan bahan utama dan menghasilkan permukaan yang terpanggang merata.',
                        'Dalam kuliner Bali, sate lilit dikenal dengan beberapa bahan dasar, termasuk ayam, babi, dan ikan laut. Versi ikan sangat masuk akal di wilayah pesisir karena masyarakat Bali memiliki tradisi mengolah hasil laut. Ikan dicampur dengan kelapa dan bumbu seperti bawang, cabai, kunyit, kencur, lengkuas, serta serai. Racikan setiap daerah dan keluarga dapat berbeda, sehingga tidak ada satu formula tunggal yang mewakili seluruh sate lilit Bali.',
                        'Sate lilit juga memiliki hubungan dengan tradisi penyajian makanan dalam kegiatan adat dan keagamaan. Dokumentasi kebudayaan Bali mencatat beragam jenis sate tradisional, termasuk sate pusut yang dikaitkan dengan bentuk lilitan. Dalam kehidupan sehari-hari, sate lilit kemudian berkembang menjadi hidangan yang dijual di pasar, rumah makan, dan disajikan sebagai pendamping nasi serta lauk Bali lainnya.',
                        'Ketika menggunakan ikan, kualitas bahan menjadi bagian penting dari hasil akhir. Ikan harus segar, durinya dibersihkan, dan adonan dipadatkan secukupnya agar tidak mudah lepas saat dipanggang. Aroma serai dan bumbu yang terkena panas menjadi salah satu ciri yang membuat sate lilit mudah dikenali. Hidangan ini memperlihatkan bagaimana teknik sederhana dapat mengubah bahan lokal menjadi sajian dengan karakter kuat.',
                    ]),
                ],
            ],
            [
                'food' => [
                    'name' => 'Lawar Kuwir',
                    'category' => 'Sayur & Pelengkap',
                    'origin_area' => 'Denpasar, Bali',
                    'short_description' => 'Lawar merupakan campuran daging, sayuran, kelapa, dan bumbu Bali yang dicincang serta diaduk hingga menyatu. Kuwir merujuk pada bebek entok/Muscovy duck. Resep ini menggunakan daging kuwir matang dan sayuran rebus agar lebih sesuai untuk pengolahan rumahan yang aman.',
                    'thumbnail' => 'Assets/images/foods/kuwir1.webp',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Lawar Kuwir Khas Gianyar',
                    'prep_time_minutes' => 40,
                    'cook_time_minutes' => 90,
                    'servings' => 5,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daging kuwir/entok tanpa tulang', 'amount' => 300, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Nangka muda', 'amount' => 150, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kacang panjang', 'amount' => 150, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kelapa parut setengah tua', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang merah', 'amount' => 5, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang putih', 'amount' => 4, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai merah keriting', 'amount' => 4, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai rawit', 'amount' => 3, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kemiri sangrai', 'amount' => 3, 'unit' => 'butir', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kunyit', 'amount' => 3, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Jahe', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Lengkuas', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kencur', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Serai', 'amount' => 1, 'unit' => 'batang', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun jeruk', 'amount' => 3, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ketumbar', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Merica', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak untuk menumis', 'amount' => 1, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air untuk merebus', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama (secukupnya)'],
                    ],
                    'steps' => [
                        'Rebus daging kuwir sampai matang dan empuk. Tiriskan, dinginkan sebentar, lalu cincang kecil. Simpan sedikit kaldu bila ingin digunakan untuk melembapkan campuran.',
                        'Rebus nangka muda dan kacang panjang secara terpisah sampai matang tetapi tidak terlalu lembek. Tiriskan.',
                        'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, jahe, lengkuas, kencur, ketumbar, dan merica.',
                        'Rajang serai dan daun jeruk. Tumis bumbu halus bersama serai serta daun jeruk sampai matang dan harum.',
                        'Masukkan daging kuwir cincang ke dalam bumbu. Aduk dan masak beberapa menit agar bumbu meresap.',
                        'Campurkan daging berbumbu dengan nangka muda, kacang panjang, dan kelapa parut sangrai.',
                        'Aduk rata, koreksi garam, dan tambahkan sedikit kaldu jika campuran terlalu kering.',
                        'Sajikan segera sebagai lauk bersama nasi putih dan pelengkap Bali. Simpan sisa makanan dalam lemari pendingin.',
                    ],
                ],
                'story' => [
                    'title' => 'Lawar Kuwir: Perpaduan Daging, Sayuran, Kelapa, dan Base Genep',
                    'thumbnail' => 'Assets/images/foods/kuwir2.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/kuwir.jpg',
                        'Assets/images/foods/kuwir2.jpg',
                        'Assets/images/foods/kuwir3.jpg',
                        'Assets/images/foods/kuwir4.jpg',
                        'Assets/images/foods/kuwir1.webp',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Lawar adalah salah satu hidangan penting dalam lanskap kuliner Bali. Secara umum, lawar dibuat dari campuran bahan hewani, sayuran, kelapa parut, dan bumbu yang dirajang atau dicampur hingga menyatu. Karakter lawar terletak pada keseimbangan tekstur serta aroma rempah yang hidup.',
                        'Dalam tradisi kuliner Bali, jenis lawar sangat beragam tergantung bahan dan daerahnya. Istilah kuwir merujuk pada itik serati atau bebek entok/Muscovy duck, yang memiliki karakter daging tersendiri. Penggunaan daging kuwir memberi variasi rasa yang berbeda dibandingkan lawar ayam atau bahan lainnya.',
                        'Lawar memiliki kaitan erat dengan tradisi memasak bersama dalam masyarakat Bali. Proses merajang, mencampur bumbu, dan menyiapkan bahan sering dilakukan secara gotong royong untuk berbagai acara, sekaligus hadir sebagai bagian dari sajian kuliner sehari-hari di warung dan rumah makan.',
                        'Dalam penyajian modern atau rumahan, keamanan pangan menjadi pertimbangan penting. Memasak daging dan sayuran hingga matang membantu menjaga kualitas sajian sekaligus membuatnya lebih aman dikonsumsi. Dengan begitu, lawar tetap dapat dinikmati sebagai bagian dari warisan kuliner yang terus beradaptasi.',
                    ]),
                ],
            ],
            [
                'food' => [
                    'name' => 'Nasi Jinggo',
                    'category' => 'Makanan utama / nasi bungkus',
                    'origin_area' => 'Denpasar, Bali',
                    'short_description' => 'Nasi jinggo adalah nasi bungkus porsi kecil yang lazim dibungkus daun pisang dan disajikan dengan lauk serta sambal. Isian yang umum dijumpai sekarang antara lain ayam suwir, mie goreng, tempe, dan sambal. Isi dan asal-usul nama memiliki beberapa versi; resep ini adalah versi rumahan dengan ayam suwir.',
                    'thumbnail' => 'Assets/images/foods/jinggo.jpg',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Nasi Jinggo Rumahan Khas Denpasar',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 75,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Nasi putih matang', 'amount' => 400, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun pisang untuk membungkus', 'amount' => 4, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Dada/paha ayam tanpa tulang', 'amount' => 250, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun salam', 'amount' => 2, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun jeruk', 'amount' => 2, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Serai', 'amount' => 1, 'unit' => 'batang', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang putih', 'amount' => 3, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang merah', 'amount' => 5, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai merah keriting', 'amount' => 3, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai rawit', 'amount' => 6, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kemiri', 'amount' => 2, 'unit' => 'butir', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kunyit', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Lengkuas', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ketumbar', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 0.5, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Gula merah', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Tempe', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Mie telur matang', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kecap manis', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak untuk menggoreng', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama (secukupnya)'],
                    ],
                    'steps' => [
                        'Rebus ayam bersama daun salam dan sedikit garam sampai matang. Angkat, dinginkan, lalu suwir halus.',
                        'Haluskan bawang merah, bawang putih, cabai, kemiri, kunyit, lengkuas, dan ketumbar.',
                        'Tumis bumbu halus dengan minyak bersama daun jeruk dan serai sampai matang. Masukkan ayam suwir, garam, dan gula merah. Aduk sampai bumbu merata dan agak kering.',
                        'Potong tempe kecil-kecil, goreng hingga matang. Tumis sebentar dengan sedikit bawang dan kecap manis bila ingin membuat tempe manis.',
                        'Tumis mie matang dengan sedikit bawang, kecap, dan garam sampai tercampur.',
                        'Bersihkan daun pisang, layukan sebentar di atas api kecil agar lentur. Siapkan empat lembar pembungkus.',
                        'Letakkan nasi dalam porsi kecil di atas daun pisang. Tambahkan ayam suwir, tempe, mie, dan sambal sesuai selera.',
                        'Lipat dan sematkan pembungkus. Sajikan segera. Jika disimpan, dinginkan dengan cepat dan simpan dalam lemari pendingin.',
                    ],
                ],
                'story' => [
                    'title' => 'Nasi Jinggo: Seporsi Nasi Kecil dan Cerita Kota yang Terus Berkembang',
                    'thumbnail' => 'Assets/images/foods/jinggo1.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/jinggo2.jpg',
                        'Assets/images/foods/jinggo3.jpg',
                        'Assets/images/foods/jinggo4.jpg',
                        'Assets/images/foods/jinggo5.jpg',
                        'Assets/images/foods/jinggo6.jpg',
                        'Assets/images/foods/jinggo.jpg',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Nasi jinggo dikenal sebagai nasi bungkus porsi kecil yang lazim dibungkus daun pisang dan disajikan dengan lauk serta sambal. Ukurannya yang ringkas membuatnya mudah ditemukan di berbagai sudut kota, terutama di kawasan perkotaan seperti Denpasar, pada pagi, sore, hingga malam hari.',
                        'Terdapat beberapa cerita dan penafsiran mengenai asal-usul sebutan jinggo. Sebagian orang mengaitkannya dengan istilah dalam budaya populer atau penyebutan nomor/kode tertentu, sementara yang lain melihatnya sebagai nama khas yang melekat pada sajian nasi bungkus praktis ini. Karena variasi cerita tersebut, asal-usul namanya sering dipahami sebagai bagian dari tradisi lisan kuliner lokal.',
                        'Seiring waktu, isian nasi jinggo juga mengalami penyesuaian. Selain lauk berbumbu pedas dan suwiran daging, banyak penjual menambahkan mie goreng, orek atau tumisan tempe, serta pelengkap lain agar satu bungkus terasa lengkap dan mengenyangkan.',
                        'Kepraktisan dan harga yang umumnya terjangkau menjadikan nasi jinggo dekat dengan keseharian warga, pekerja, dan pelintas. Dari bungkusan daun pisang sederhana, tersimpan cerita tentang ritme kota dan bagaimana kuliner jalanan terus beradaptasi.',
                    ]),
                ],
            ],
            [
                'food' => [
                    'name' => 'Tipat Blayag',
                    'category' => 'Makanan Utama',
                    'origin_area' => 'Buleleng, Bali Utara',
                    'short_description' => 'Tipat Blayag adalah hidangan khas Buleleng yang menggunakan tipat berbentuk lonjong dari beras dan janur, disajikan dengan ayam berbumbu, urap sayur, kuah kuning kental, serta pelengkap seperti kacang atau kedelai goreng. Racikan pelengkap dapat berbeda antarpedagang dan keluarga.',
                    'thumbnail' => 'Assets/images/foods/tipat.jpg',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Tipat Blayag Kuah Kental Buleleng',
                    'prep_time_minutes' => 30,
                    'cook_time_minutes' => 210,
                    'servings' => 4,
                    'difficulty' => 'Menengah',
                    'video_url' => 'https://www.youtube.com/watch?v=46IJPTIMJ18',
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Beras (untuk tipat)', 'amount' => 250, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ayam', 'amount' => 300, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kacang panjang', 'amount' => 200, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Tauge', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kelapa parut untuk urap', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Tepung beras', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air kaldu ayam', 'amount' => 500, 'unit' => 'ml', 'notes' => 'Bahan Utama'],
                        ['name' => 'Santan encer', 'amount' => 200, 'unit' => 'ml', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun jeruk', 'amount' => 3, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun salam', 'amount' => 2, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang merah', 'amount' => 8, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Bawang putih', 'amount' => 5, 'unit' => 'siung', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kemiri sangrai', 'amount' => 4, 'unit' => 'butir', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kunyit', 'amount' => 3, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Jahe', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Lengkuas', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Kencur', 'amount' => 2, 'unit' => 'cm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai merah besar', 'amount' => 2, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Cabai rawit', 'amount' => 3, 'unit' => 'buah', 'notes' => 'Bahan Utama'],
                        ['name' => 'Ketumbar', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Terasi matang', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 1, 'unit' => 'sdt', 'notes' => 'Bahan Utama'],
                        ['name' => 'Minyak', 'amount' => 2, 'unit' => 'sdm', 'notes' => 'Bahan Utama'],
                        ['name' => 'Pelengkap (kedelai/kacang goreng, bawang goreng, sambal)', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama'],
                    ],
                    'steps' => [
                        'Cuci beras. Isi selongsong janur sekitar setengah penuh, ikat rapat, dan sisakan ruang untuk beras mengembang.',
                        'Rebus tipat dalam panci besar selama sekitar 2 jam atau sampai padat dan matang. Pastikan seluruh tipat terendam; tambahkan air panas bila berkurang. Angkat dan tiriskan.',
                        'Haluskan bawang merah, bawang putih, kemiri, kunyit, jahe, lengkuas, kencur, cabai, ketumbar, dan terasi.',
                        'Tumis bumbu halus bersama serai, daun jeruk, dan daun salam sampai matang dan harum. Sisihkan sebagian untuk ayam dan kuah.',
                        'Masukkan ayam ke panci, tambahkan sebagian bumbu dan air. Masak sampai ayam matang dan empuk. Angkat ayam, suwir dagingnya, lalu sisihkan kaldunya.',
                        'Untuk kuah, panaskan kaldu bersama sisa bumbu dan santan. Masukkan larutan tepung beras sedikit demi sedikit sambil diaduk sampai kuah mengental. Koreksi garam.',
                        'Rebus kacang panjang hingga matang-renyah dan tauge sebentar saja. Campurkan kelapa parut dengan sedikit bumbu tumis dan garam, lalu kukus atau sangrai sampai matang untuk urap.',
                        'Potong tipat setelah dingin. Tata dalam piring bersama ayam suwir dan urap, siram kuah kuning, lalu tambahkan kedelai/kacang goreng dan bawang goreng.',
                        'Sajikan hangat. Pastikan kuah dan ayam disimpan pada suhu aman jika tidak langsung disajikan.',
                    ],
                ],
                'story' => [
                    'title' => 'Tipat Blayag: Jejak Tradisi Beras dan Sajian Khas Bali Utara',
                    'thumbnail' => 'Assets/images/foods/tipat1.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/tipat2.jpg',
                        'Assets/images/foods/tipat3.jpg',
                        'Assets/images/foods/tipat4.jpg',
                        'Assets/images/foods/tipat5.jpg',
                        'Assets/images/foods/tipat6.jpg',
                        'Assets/images/foods/tipat.jpg',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Tipat Blayag merupakan salah satu sajian yang dikenal luas di Buleleng, Bali Utara. Hidangan ini memadukan tipat yang dibentuk memanjang dengan kuah berbumbu kuning yang gurih, sayuran, suwiran daging atau ayam, serta taburan pelengkap yang memberi tekstur renyah.',
                        'Bentuk anyaman janur yang memanjang menjadi pembeda visual yang mudah dikenali. Proses merebus tipat membutuhkan waktu yang cukup lama agar butiran beras menyatu dan menghasilkan tekstur padat yang pas ketika diiris.',
                        'Dalam perjalanan budayanya, Tipat Blayag lekat dengan tradisi kuliner lokal dan kerap dikaitkan dengan kehidupan masyarakat desa serta perayaan tertentu sebelum akhirnya juga dikenal luas sebagai sajian warung dan kuliner daerah.',
                        'Perpaduan kuah kental berbumbu, sayuran segar, dan pelengkap renyah membuat hidangan ini terasa lengkap dalam satu piring. Mengenal Tipat Blayag membantu melihat bagaimana kekayaan kuliner Bali juga hidup kuat di wilayah utara pulau.',
                    ]),
                ],
            ],
            [
                'food' => [
                    'name' => 'Es Daluman',
                    'category' => 'Minuman tradisional',
                    'origin_area' => 'Badung, Bali',
                    'short_description' => 'Es Daluman merupakan minuman tradisional Bali yang memadukan jeli hijau dari daun daluman (cincau hijau), santan, sirup gula aren atau gula merah, dan es. Daun diremas atau diolah hingga sari alaminya membentuk tekstur jeli setelah didiamkan.',
                    'thumbnail' => 'Assets/images/foods/daluman.jpg',
                    'approval_status' => 'approved',
                ],
                'recipe' => [
                    'title' => 'Resep Es Daluman Segar Khas Badung',
                    'prep_time_minutes' => 25,
                    'cook_time_minutes' => 45,
                    'servings' => 4,
                    'difficulty' => 'Mudah',
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'ingredients' => [
                        ['name' => 'Daun daluman segar', 'amount' => 100, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air matang dingin untuk meremas daun', 'amount' => 700, 'unit' => 'ml', 'notes' => 'Bahan Utama'],
                        ['name' => 'Santan', 'amount' => 400, 'unit' => 'ml', 'notes' => 'Bahan Utama'],
                        ['name' => 'Daun pandan', 'amount' => 1, 'unit' => 'lembar', 'notes' => 'Bahan Utama'],
                        ['name' => 'Garam', 'amount' => 1, 'unit' => 'sejumput', 'notes' => 'Bahan Utama'],
                        ['name' => 'Gula aren/gula merah sisir', 'amount' => 150, 'unit' => 'g', 'notes' => 'Bahan Utama'],
                        ['name' => 'Air untuk sirup', 'amount' => 150, 'unit' => 'ml', 'notes' => 'Bahan Utama'],
                        ['name' => 'Es batu', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama (secukupnya)'],
                        ['name' => 'Air matang tambahan', 'amount' => 1, 'unit' => 'set', 'notes' => 'Bahan Utama (secukupnya)'],
                    ],
                    'steps' => [
                        'Petik daun daluman yang segar, buang bagian yang rusak, lalu cuci bersih di bawah air mengalir.',
                        'Remas daun dengan air matang dingin menggunakan tangan bersih sampai air berubah hijau dan agak kental. Proses ini dapat dilakukan bertahap.',
                        'Saring cairan untuk memisahkan ampas daun. Tuang ke wadah bersih dan diamkan di lemari pendingin sampai mengental menjadi jeli.',
                        'Untuk santan, masak santan bersama daun pandan dan sejumput garam dengan api kecil sambil diaduk. Jangan biarkan santan pecah. Dinginkan.',
                        'Untuk sirup, rebus gula aren dengan air sampai larut dan sedikit mengental. Saring bila perlu, lalu dinginkan.',
                        'Potong atau sendok jeli daluman ke dalam gelas.',
                        'Tambahkan sirup gula aren, santan dingin, dan es batu.',
                        'Aduk ringan sebelum diminum. Sajikan segera dan simpan bahan olahan dalam lemari pendingin.',
                    ],
                ],
                'story' => [
                    'title' => 'Es Daluman: Dari Daun Hijau Menjadi Minuman Tradisional Bali',
                    'thumbnail' => 'Assets/images/foods/daluman3.jpg',
                    'gallery_images' => [
                        'Assets/images/foods/daluman1.jpg',
                        'Assets/images/foods/daluman2.jpg',
                        'Assets/images/foods/daluman4.jpg',
                        'Assets/images/foods/daluman5.jpg',
                        'Assets/images/foods/daluman.jpg',
                    ],
                    'video_url' => null,
                    'approval_status' => 'approved',
                    'content' => implode("\n\n", [
                        'Di tengah cuaca Bali yang hangat, segelas es daluman menawarkan kesegaran melalui bahan yang akrab di lingkungan sekitar: jeli hijau dari daun daluman yang dipadukan dengan santan, gula aren atau gula merah, serta es.',
                        'Jeli daluman dibuat dengan meremas atau menguleni daun yang telah dicuci menggunakan air matang, lalu menyaringnya hingga sari alaminya mengental menjadi tekstur kenyal yang lembut. Proses tradisional ini mengandalkan sifat alami daun tanpa perlu bahan pengental sintetis.',
                        'Es daluman bukan hanya minuman yang ditemukan di tempat wisata. Minuman ini juga hadir di warung, pasar, dan keseharian masyarakat sebagai pelepas dahaga yang sederhana namun berkarakter.',
                        'Kesederhanaan es daluman memperlihatkan bagaimana tumbuhan yang tumbuh di sekitar masyarakat dapat diolah menjadi sajian yang menyegarkan dan tetap relevan lintas generasi.',
                    ]),
                ],
            ],
        ];

        $seededFoods = [];

        foreach ($items as $item) {
            $foodData = $item['food'];
            $category = $categories[$foodData['category']];
            $slug = Str::slug($foodData['name']);

            $food = Food::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'user_id' => $authorId,
                    'name' => $foodData['name'],
                    'origin_area' => $foodData['origin_area'],
                    'short_description' => $foodData['short_description'],
                    'thumbnail' => $foodData['thumbnail'],
                    'approval_status' => $foodData['approval_status'],
                ]
            );

            $seededFoods[$foodData['name']] = $food;

            $recipeData = $item['recipe'];
            $recipe = Recipe::updateOrCreate(
                [
                    'food_id' => $food->id,
                    'title' => $recipeData['title'],
                ],
                [
                    'user_id' => $authorId,
                    'prep_time_minutes' => $recipeData['prep_time_minutes'],
                    'cook_time_minutes' => $recipeData['cook_time_minutes'],
                    'servings' => $recipeData['servings'],
                    'difficulty' => $recipeData['difficulty'],
                    'video_url' => $recipeData['video_url'],
                    'approval_status' => $recipeData['approval_status'],
                    'rejection_reason' => null,
                ]
            );

            $ingredientIds = [];
            foreach ($recipeData['ingredients'] as $ingItem) {
                $ingredient = Ingredient::firstOrCreate(['name' => $ingItem['name']]);
                $ingredientIds[] = $ingredient->id;

                RecipeIngredient::updateOrCreate(
                    [
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredient->id,
                    ],
                    [
                        'amount' => $ingItem['amount'],
                        'unit' => $ingItem['unit'],
                        'notes' => $ingItem['notes'],
                    ]
                );
            }

            if (! empty($ingredientIds)) {
                RecipeIngredient::query()
                    ->where('recipe_id', $recipe->id)
                    ->whereNotIn('ingredient_id', $ingredientIds)
                    ->delete();
            }

            $validStepNumbers = [];
            foreach (array_values($recipeData['steps']) as $index => $instruction) {
                $stepNumber = $index + 1;
                $validStepNumbers[] = $stepNumber;

                RecipeStep::updateOrCreate(
                    [
                        'recipe_id' => $recipe->id,
                        'step_number' => $stepNumber,
                    ],
                    [
                        'instruction' => $instruction,
                        'image' => null,
                    ]
                );
            }

            RecipeStep::query()
                ->where('recipe_id', $recipe->id)
                ->whereNotIn('step_number', $validStepNumbers)
                ->delete();

            $storyData = $item['story'];
            CulinaryStory::updateOrCreate(
                ['slug' => Str::slug($storyData['title'])],
                [
                    'food_id' => $food->id,
                    'user_id' => $authorId,
                    'title' => $storyData['title'],
                    'content' => $storyData['content'],
                    'thumbnail' => $storyData['thumbnail'],
                    'gallery_images' => $storyData['gallery_images'],
                    'video_url' => $storyData['video_url'],
                    'approval_status' => $storyData['approval_status'],
                    'rejection_reason' => null,
                ]
            );
        }
    }
}