<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\StokCabang;
use App\Models\LogStok;
use Illuminate\Support\Facades\DB;

class TransaksiController extends BaseApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $transaksi = Transaksi::on($connection)
            ->with(['detail', 'user'])
            ->orderBy('id', 'desc')
            ->get();

        return $this->successResponse($transaksi, 'Data transaksi berhasil diambil.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cabang_id' => 'required|integer',
            'total' => 'required|numeric',
            'bayar' => 'required|numeric',
            'kembalian' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric',
            'items.*.subtotal' => 'required|numeric',
        ]);

        $connection = $this->getConnection((int) $request->cabang_id);

        try {
            DB::connection($connection)->beginTransaction();

            $transaksi = new Transaksi();
            $transaksi->setConnection($connection);
            $transaksi->user_id = $request->user() ? $request->user()->id : 1;
            $transaksi->total = $request->total;
            $transaksi->bayar = $request->bayar;
            $transaksi->kembalian = $request->kembalian;
            $transaksi->save();

            foreach ($request->items as $item) {
                // 1. Simpan detail
                $detail = new DetailTransaksi();
                $detail->setConnection($connection);
                $detail->transaksi_id = $transaksi->id;
                $detail->barang_id = $item['barang_id'];
                $detail->qty = $item['qty'];
                $detail->harga = $item['harga'];
                $detail->subtotal = $item['subtotal'];
                $detail->save();

                // 2. Update stok cabang otomatis (Pengurangan)
                $stok = StokCabang::on($connection)->where('barang_id', $item['barang_id'])->first();
                if (!$stok || $stok->stok < $item['qty']) {
                    throw new \Exception("Stok barang ID {$item['barang_id']} tidak mencukupi.");
                }
                $stok->stok -= $item['qty'];
                $stok->save();

                // 3. Log stok otomatis
                $logStok = new LogStok();
                $logStok->setConnection($connection);
                $logStok->barang_id = $item['barang_id'];
                $logStok->user_id = $request->user() ? $request->user()->id : 1;
                $logStok->jenis = 'Penjualan'; // Barang Keluar
                $logStok->jumlah = -$item['qty'];
                $logStok->save();
            }

            DB::connection($connection)->commit();

            return $this->successResponse($transaksi->load('detail'), 'Transaksi berhasil disimpan.', 201);
        } catch (\Exception $e) {
            DB::connection($connection)->rollBack();
            return $this->errorResponse('Gagal menyimpan transaksi: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $transaksi = Transaksi::on($connection)->with(['detail.barang', 'user'])->find($id);

        if (!$transaksi) {
            return $this->errorResponse('Transaksi tidak ditemukan.', 404);
        }

        return $this->successResponse($transaksi, 'Detail transaksi berhasil diambil.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $transaksi = Transaksi::on($connection)->find($id);

        if (!$transaksi) {
            return $this->errorResponse('Transaksi tidak ditemukan.', 404);
        }

        // Untuk transaksi yang sudah selesai, biasanya update difokuskan ke detail pembayaran.
        $transaksi->update($request->only(['total', 'bayar', 'kembalian']));

        return $this->successResponse($transaksi, 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        try {
            DB::connection($connection)->beginTransaction();

            $transaksi = Transaksi::on($connection)->with('detail')->find($id);

            if (!$transaksi) {
                DB::connection($connection)->rollBack();
                return $this->errorResponse('Transaksi tidak ditemukan.', 404);
            }

            // Kembalikan stok untuk setiap item dan catat log
            foreach ($transaksi->detail as $item) {
                $stok = StokCabang::on($connection)->where('barang_id', $item->barang_id)->first();
                if ($stok) {
                    $stok->stok += $item->qty;
                    $stok->save();

                    // Log stok pengembalian
                    $logStok = new LogStok();
                    $logStok->setConnection($connection);
                    $logStok->barang_id = $item->barang_id;
                    $logStok->user_id = $request->user() ? $request->user()->id : 1;
                    $logStok->jenis = 'Pembatalan Transaksi'; // Barang Masuk
                    $logStok->jumlah = $item->qty;
                    $logStok->save();
                }
            }

            // Hapus detail transaksi dan transaksi utamanya (kalau ada cascade, detail akan ikut terhapus otomatis, tapi lebih aman eksplisit)
            DetailTransaksi::on($connection)->where('transaksi_id', $transaksi->id)->delete();
            $transaksi->delete();

            DB::connection($connection)->commit();

            return $this->successResponse(null, 'Transaksi berhasil dihapus dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::connection($connection)->rollBack();
            return $this->errorResponse('Gagal menghapus transaksi: ' . $e->getMessage(), 500);
        }
    }
}
