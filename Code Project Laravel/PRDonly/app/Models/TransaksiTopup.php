<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiTopup extends Model
{
    protected $table = 'transaksi_topup';

    protected $fillable = [
        'rekening_id', 'tujuan', 'nomor_tujuan', 'nominal', 'biaya_admin',
        'status', 'status_dana', 'penyebab', 'no_referensi',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'biaya_admin' => 'integer',
    ];

    public function rekening(): BelongsTo
    {
        return $this->belongsTo(Rekening::class);
    }
}
