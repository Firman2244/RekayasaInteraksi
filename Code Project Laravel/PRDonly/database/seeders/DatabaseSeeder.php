<?php

namespace Database\Seeders;

use App\Models\EWallet;
use App\Models\Rekening;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data simulasi purwarupa. Angka saldo minimal dan biaya admin hanya contoh;
     * aturan sebenarnya ditetapkan bank.
     */
    public function run(): void
    {
        Rekening::updateOrCreate(
            ['nomor_rekening' => '0000004521'],
            [
                'nama_pemilik' => 'Farrel Abimanyu',
                'jenis' => 'Rekening Tabungan',
                'total_saldo' => 1265000,
                'saldo_minimal' => 50000,
                'biaya_admin' => 1000,
            ]
        );

        foreach (['GoPay', 'OVO', 'DANA', 'ShopeePay'] as $i => $nama) {
            EWallet::updateOrCreate(['nama' => $nama], ['urutan' => $i + 1]);
        }
    }
}
