<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekening extends Model
{
    protected $table = 'rekening';

    protected $fillable = ['nama_pemilik', 'nomor_rekening', 'jenis', 'total_saldo', 'saldo_minimal', 'biaya_admin'];

    protected $casts = [
        'total_saldo' => 'integer',
        'saldo_minimal' => 'integer',
        'biaya_admin' => 'integer',
    ];

    /** Saldo yang bisa digunakan = Total Saldo - saldo minimal - biaya admin (R1). */
    public function saldoBisaDigunakan(): int
    {
        return max(0, $this->total_saldo - $this->saldo_minimal - $this->biaya_admin);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiTopup::class);
    }
}
