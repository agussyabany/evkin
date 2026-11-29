<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GudangStokIpaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Ambil 18 IPA (ID 1 sampai 18)
            $ipas = DB::table('ipas')
                ->whereIn('id', array_merge(
                    range(1, 18),
                    [21, 22, 23]
                ))
                ->pluck('id');

            // Ambil seluruh bahan kimia
            $bahans = DB::table('gudang_bahan')
                ->pluck('id');

            $jumlahDitambahkan = 0;

            foreach ($ipas as $idIpa) {
                foreach ($bahans as $idBahan) {

                    // Jangan menimpa stok yang sudah tersedia
                    $sudahAda = DB::table('gudang_stok_ipa')
                        ->where('id_ipa', $idIpa)
                        ->where('id_bahan', $idBahan)
                        ->exists();

                    if (!$sudahAda) {
                        DB::table('gudang_stok_ipa')->insert([
                            'id_ipa'       => $idIpa,
                            'id_bahan'     => $idBahan,
                            'stok'         => 0,
                            'stok_minimum' => 0,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);

                        $jumlahDitambahkan++;
                    }
                }
            }

            echo "Jumlah data stok IPA baru: {$jumlahDitambahkan}\n";
        });
    }
}
