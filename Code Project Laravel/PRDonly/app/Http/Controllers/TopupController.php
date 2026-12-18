<?php

namespace App\Http\Controllers;

use App\Models\EWallet;
use App\Models\Rekening;
use App\Models\TransaksiTopup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TopupController extends Controller
{
    /** Batas dan biaya pada skenario simulasi gagal (sama dengan purwarupa HTML v0.2). */
    private const BATAS_SIMULASI_GAGAL = 1150000;
    private const BIAYA_OTOMATIS_SIMULASI = 64000;

    public function index(): View
    {
        $rekening = Rekening::firstOrFail();

        return view('topup', [
            'rekening' => $rekening,
            'saldoBisaDigunakan' => $rekening->saldoBisaDigunakan(),
            'eWallets' => EWallet::orderBy('urutan')->pluck('nama'),
            'batasSimulasi' => self::BATAS_SIMULASI_GAGAL,
        ]);
    }

    /** Memproses top-up setelah PIN. Validasi nominal diulang di server (PRD Fitur 2). */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tujuan' => ['required', 'string', Rule::exists('e_wallets', 'nama')],
            'nomor_tujuan' => ['required', 'regex:/^[0-9]{8,20}$/'],
            'nominal' => ['required', 'integer', 'min:1'],
            'pin' => ['required', 'digits:6'],
            'simulasi_gagal' => ['sometimes', 'boolean'],
        ]);

        $rekening = Rekening::firstOrFail();
        $maks = $rekening->saldoBisaDigunakan();
        $nominal = (int) $data['nominal'];

        $gagal = null;
        $totalSetelah = $rekening->total_saldo;
        $maksSetelah = $maks;

        if ($nominal > $maks) {
            $gagal = 'Nominal melebihi saldo yang bisa digunakan.';
        } elseif (($data['simulasi_gagal'] ?? false) && $nominal > self::BATAS_SIMULASI_GAGAL) {
            // Skenario simulasi: saldo berubah karena biaya otomatis saat diproses.
            $gagal = 'Saldo berubah saat transaksi diproses (biaya otomatis Rp64.000).';
            $totalSetelah = $rekening->total_saldo - self::BIAYA_OTOMATIS_SIMULASI;
            $maksSetelah = self::BATAS_SIMULASI_GAGAL;
        }

        $transaksi = TransaksiTopup::create([
            'rekening_id' => $rekening->id,
            'tujuan' => $data['tujuan'],
            'nomor_tujuan' => $data['nomor_tujuan'],
            'nominal' => $nominal,
            'biaya_admin' => $rekening->biaya_admin,
            'status' => $gagal ? 'gagal' : 'berhasil',
            'status_dana' => $gagal ? 'tidak_terpotong' : 'terpotong',
            'penyebab' => $gagal,
        ]);

        if (! $gagal) {
            $transaksi->update(['no_referensi' => 'TU'.now()->format('ymd').str_pad((string) $transaksi->id, 4, '0', STR_PAD_LEFT)]);
        }

        return response()->json([
            'status' => $transaksi->status,
            'status_dana' => $transaksi->status_dana,
            'penyebab' => $transaksi->penyebab,
            'no_referensi' => $transaksi->no_referensi,
            'nominal' => $nominal,
            'total_saldo' => $totalSetelah,
            'saldo_bisa_digunakan' => $maksSetelah,
            'sisa_saldo' => $gagal ? null : $totalSetelah - $nominal - $rekening->biaya_admin,
        ]);
    }

    /** Riwayat top-up yang tersimpan di database (terbaru di atas). */
    public function riwayat(): JsonResponse
    {
        return response()->json(
            TransaksiTopup::latest('id')->get(['id', 'tujuan', 'nomor_tujuan', 'nominal', 'biaya_admin', 'status', 'status_dana', 'penyebab', 'no_referensi', 'created_at'])
        );
    }
}
