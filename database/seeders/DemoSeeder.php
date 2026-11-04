<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Data contoh 90 hari untuk mencoba dashboard. Login: demo@umkm.test / password123 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@umkm.test'],
            ['name' => 'Bu Sari', 'password' => 'password123']
        );

        if ($user->business) {
            return;
        }

        mt_srand(42); // hasil acak yang sama setiap kali seeding

        $biz = $user->business()->create([
            'nama' => 'Warung Bu Sari',
            'jenis_usaha' => 'kuliner',
            'kota' => 'Jakarta',
            'tanggal_mulai' => now()->subYears(2)->toDateString(),
        ]);

        // nama, kategori, harga jual, HPP, bobot kemunculan
        $defs = [
            ['Nasi Ayam Geprek', 'Makanan', 18000, 9000, 3],
            ['Nasi Uduk Komplit', 'Makanan', 15000, 7000, 2],
            ['Paket Hemat Ayam + Teh', 'Paket', 25000, 17000, 4],
            ['Es Teh Jumbo', 'Minuman', 5000, 1500, 4],
            ['Kopi Susu', 'Minuman', 12000, 4500, 2],
            ['Gorengan (5 pcs)', 'Camilan', 8000, 4000, 2],
        ];

        $products = [];
        $pool = [];
        foreach ($defs as $i => [$nama, $kat, $harga, $hpp, $bobot]) {
            $products[$i] = $biz->products()->create([
                'nama' => $nama, 'kategori' => $kat, 'harga_jual' => $harga, 'hpp' => $hpp, 'aktif' => true,
            ]);
            $pool = array_merge($pool, array_fill(0, $bobot, $i));
        }

        $trx = [];
        $exp = [];
        $now = now();

        for ($i = 89; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $growth = 1 + (89 - $i) / 89 * 0.12;                       // tren naik pelan
            $weekend = in_array($date->dayOfWeekIso, [6, 7], true) ? 1.3 : 1.0;
            $n = (int) round(mt_rand(9, 14) * $growth * $weekend);

            for ($k = 0; $k < $n; $k++) {
                $p = $products[$pool[array_rand($pool)]];
                $qty = mt_rand(1, 3);
                $trx[] = [
                    'business_id' => $biz->id, 'product_id' => $p->id, 'tanggal' => $date->toDateString(),
                    'nama_item' => $p->nama, 'qty' => $qty,
                    'harga_satuan' => $p->harga_jual, 'hpp_satuan' => $p->hpp,
                    'total' => $qty * $p->harga_jual, 'hpp_total' => $qty * $p->hpp,
                    'metode_bayar' => ['tunai', 'qris', 'transfer'][mt_rand(0, 2)],
                    'catatan' => null, 'created_at' => $now, 'updated_at' => $now,
                ];
            }

            $e = function (string $kat, int $jml, ?string $cat = null) use (&$exp, $biz, $date, $now) {
                $exp[] = [
                    'business_id' => $biz->id, 'tanggal' => $date->toDateString(), 'kategori' => $kat,
                    'jumlah' => $jml, 'catatan' => $cat, 'created_at' => $now, 'updated_at' => $now,
                ];
            };

            if ($date->day === 1)  { $e('sewa', 1000000, 'Sewa kios'); }
            if ($date->day === 5)  { $e('listrik_air', 350000); }
            if ($date->day === 25) { $e('gaji', 1500000, 'Gaji karyawan'); }
            if ($i % 3 === 0)      { $e('transport', mt_rand(20, 40) * 1000, 'Belanja ke pasar'); }
        }

        foreach (array_chunk($trx, 300) as $chunk) { DB::table('transactions')->insert($chunk); }
        foreach (array_chunk($exp, 300) as $chunk) { DB::table('expenses')->insert($chunk); }
    }
}
