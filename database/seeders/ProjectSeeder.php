<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fictional photo studio: packages, four photographers and bookings around today. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $packages = collect([
            ['Wedding Signature', 'wedding', 'Liputan penuh akad sampai resepsi', 8, 18_500_000, 400, ['2 fotografer', 'Liputan 8 jam', '400 foto edit + semua file asli', 'Album cetak 30 halaman', 'Galeri online 1 tahun'], ['1639330907580-1be70acbc1e1', '1492667154321-99c184cc8b89', '1596287453483-324880f535e2']],
            ['Intimate Wedding', 'wedding', 'Untuk akad dan resepsi kecil', 4, 8_500_000, 200, ['1 fotografer', 'Liputan 4 jam', '200 foto edit', 'Galeri online 1 tahun'], ['1492667154321-99c184cc8b89', '1596287453483-324880f535e2', '1639330907580-1be70acbc1e1']],
            ['Portrait Editorial', 'portrait', 'Portrait berkarakter untuk profil & personal brand', 2, 1_750_000, 25, ['Konsultasi konsep', '2 pilihan busana', '25 foto edit', 'Retouch kulit natural'], ['1544005313-94ddf0286df2', '1536766768598-e09213fdcf22', '1506863530036-1efeddceb993']],
            ['Graduation Portrait', 'portrait', 'Sesi singkat untuk momen wisuda', 1, 950_000, 12, ['Sesi 1 jam di studio atau kampus', '12 foto edit', '1 cetak 10R berbingkai'], ['1506863530036-1efeddceb993', '1544005313-94ddf0286df2', '1536766768598-e09213fdcf22']],
            ['Family Session', 'family', 'Foto keluarga santai di luar ruangan', 2, 2_400_000, 40, ['Hingga 8 orang', 'Lokasi outdoor pilihan', '40 foto edit', '2 cetak 12R'], ['1529518152792-d08317b26e22', '1542037104857-ffbb0b9155fb', '1588979355313-6711a095465f']],
            ['Product Catalog', 'product', 'Foto produk bersih untuk marketplace', 3, 3_200_000, 30, ['Hingga 15 produk', 'Latar putih + 1 latar tematik', '30 foto edit siap marketplace', 'Ukuran 1:1 dan 4:5'], ['1542291026-7eec264c27ff', '1629198688000-71f23e745b6e', '1611930022073-b7a4ba5fcccd']],
            ['Studio Express', 'studio', 'Pas foto & foto profil cepat', 1, 650_000, 8, ['Sesi 1 jam di studio', '8 foto edit', 'File siap CV & LinkedIn'], ['1542992933-ce75d0187ec1', '1586232702178-f044c5f4d4b7', '1471341971476-ae15ff5dd4ea']],
        ])->map(fn ($p) => Package::create(['name' => $p[0], 'category' => $p[1], 'tagline' => $p[2], 'hours' => $p[3], 'price' => $p[4], 'edited_photos' => $p[5], 'includes' => $p[6], 'photos' => $p[7],
            'description' => 'Sebelum sesi, kami menghubungi kamu untuk membahas konsep, lokasi, dan daftar momen penting. Foto hasil edit dikirim lewat galeri online dalam 7–14 hari kerja setelah sesi dan pelunasan.']))->keyBy('name');

        $ph = collect([
            ['Raka Aditya', 'Wedding', 'Sepuluh tahun meliput pernikahan dengan gaya dokumenter yang tenang.'],
            ['Laras Kinanti', 'Portrait & keluarga', 'Senang membuat orang yang kaku di depan kamera jadi rileks.'],
            ['Bima Santoso', 'Produk & studio', 'Teliti soal cahaya, warna, dan detail tekstur produk.'],
            ['Citra Ayuningtyas', 'Wedding & event', 'Peka pada momen spontan dan ekspresi tamu.'],
        ])->map(fn ($r) => Photographer::create(['name' => $r[0], 'specialty' => $r[1], 'bio' => $r[2]]))->keyBy('name');

        $demo = User::firstWhere('email', 'user@demo.test');
        $demo->update(['name' => 'Alya Rahmawati']);
        $c = collect(['Dimas Prakoso', 'Putri Ramadhani', 'Kevin Halim', 'Sekar Arum', 'Hana Lestari', 'Toko Kopi Senja'])
            ->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user']))->keyBy('name');

        // client, package, photographer, day offset, start, status, location
        $rows = [
            [$c['Dimas Prakoso'], 'Wedding Signature', 'Raka Aditya', -24, '08:00', 'delivered', 'Gedung Serbaguna Melati, Jakarta'],
            [$c['Toko Kopi Senja'], 'Product Catalog', 'Bima Santoso', -16, '10:00', 'delivered', 'Studio FrameStudio'],
            [$demo, 'Portrait Editorial', 'Laras Kinanti', -12, '13:00', 'delivered', 'Studio FrameStudio'],
            [$c['Putri Ramadhani'], 'Family Session', 'Laras Kinanti', -6, '15:00', 'shot', 'Taman Kota, Bandung'],
            [$c['Kevin Halim'], 'Intimate Wedding', 'Citra Ayuningtyas', -5, '13:00', 'shot', 'Rumah keluarga, Bogor'],
            [$c['Sekar Arum'], 'Graduation Portrait', 'Laras Kinanti', -3, '10:00', 'delivered', 'Kampus UI Depok'],
            [$c['Hana Lestari'], 'Studio Express', 'Bima Santoso', -2, '13:00', 'shot', 'Studio FrameStudio'],
            [$c['Sekar Arum'], 'Wedding Signature', 'Raka Aditya', -9, '08:00', 'cancelled', 'Hotel Grand, Jakarta'],
            [$c['Kevin Halim'], 'Product Catalog', 'Bima Santoso', 1, '10:00', 'confirmed', 'Studio FrameStudio'],
            [$c['Hana Lestari'], 'Portrait Editorial', 'Laras Kinanti', 1, '15:00', 'confirmed', 'Studio FrameStudio'],
            [$demo, 'Family Session', 'Laras Kinanti', 4, '08:00', 'confirmed', 'Kebun Raya Bogor'],
            [$c['Dimas Prakoso'], 'Studio Express', 'Bima Santoso', 3, '13:00', 'pending', 'Studio FrameStudio'],
            [$c['Putri Ramadhani'], 'Intimate Wedding', 'Citra Ayuningtyas', 5, '13:00', 'confirmed', 'Masjid Raya & aula, Bekasi'],
            [$c['Toko Kopi Senja'], 'Product Catalog', 'Bima Santoso', 6, '10:00', 'pending', 'Studio FrameStudio'],
            [$c['Sekar Arum'], 'Wedding Signature', 'Raka Aditya', 6, '08:00', 'confirmed', 'Hotel Grand, Jakarta'],
            [$demo, 'Graduation Portrait', 'Laras Kinanti', 18, '10:00', 'pending', 'Kampus UGM, Yogyakarta'],
        ];
        foreach ($rows as $i => [$user, $pkg, $phName, $off, $start, $status, $loc]) {
            $p = $packages[$pkg];
            $date = today()->addDays($off);
            $created = $date->copy()->subDays(6 + $i % 5)->min(now()->subDays(1 + $i % 3));
            $dp = in_array($status, ['confirmed', 'shot', 'delivered']) || ($status === 'cancelled') ? $created->copy()->addHours(5) : null;
            $paidOff = $status === 'delivered' || ($status === 'shot' && $i % 2 === 1) ? $date->copy()->setTime(18, 0) : null;
            Booking::create([
                'user_id' => $user->id, 'package_id' => $p->id, 'photographer_id' => $ph[$phName]->id, 'date' => $date, 'start' => $start, 'end' => Booking::endFor($start, $p->hours),
                'location' => $loc, 'total' => $p->price, 'dp_amount' => intdiv($p->price, 2), 'status' => $status, 'dp_paid_at' => $dp, 'paid_off_at' => $paidOff,
                'gallery_url' => $status === 'delivered' ? 'https://galeri.framestudio.contoh.test/'.strtolower(substr(md5($i), 0, 8)) : null,
                'admin_note' => $status === 'delivered' ? 'Terima kasih! Galeri aktif selama 1 tahun.' : ($status === 'confirmed' && $off < 7 ? 'Fotografer tiba 30 menit sebelum sesi.' : null),
                'created_at' => $created,
            ]);
        }
    }
}
