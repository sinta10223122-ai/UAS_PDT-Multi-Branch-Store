<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends BaseApiController
{
    /**
     * Menampilkan seluruh laporan transaksi
     */
    public function index(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $query = Transaksi::on($connection)
            ->with(['user', 'detail.barang']);

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $laporan = $query->latest()->paginate(10);

        return $this->successResponse(
            $laporan,
            'Data laporan berhasil diambil.'
        );
    }

    /**
     * Ringkasan laporan
     */
    public function summary(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $query = Transaksi::on($connection);

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {

            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $jumlahTransaksi = (clone $query)->count();

        $totalPenjualan = (clone $query)->sum('total');

        $rataRata = $jumlahTransaksi > 0
            ? $totalPenjualan / $jumlahTransaksi
            : 0;

        return $this->successResponse([
            'jumlah_transaksi' => $jumlahTransaksi,
            'total_penjualan' => $totalPenjualan,
            'rata_rata_transaksi' => round($rataRata, 2)
        ], 'Ringkasan laporan berhasil diambil.');
    }

    /**
     * Barang terlaris
     */
    public function barangTerlaris(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $barang = DetailTransaksi::on($connection)
            ->select(
                'barang_id',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->with('barang')
            ->groupBy('barang_id')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        return $this->successResponse(
            $barang,
            'Data barang terlaris berhasil diambil.'
        );
    }

    /**
     * Detail transaksi
     */
    public function detail(Request $request, string $id)
    {
        $connection = $this->getConnection($request->cabang_id);

        $transaksi = Transaksi::on($connection)
            ->with([
                'user',
                'detail.barang'
            ])
            ->find($id);

        if (!$transaksi) {

            return $this->errorResponse(
                'Data transaksi tidak ditemukan.',
                404
            );
        }

        return $this->successResponse(
            $transaksi,
            'Detail transaksi berhasil diambil.'
        );
    }

    /**
     * Laporan berdasarkan user/kasir
     */
    public function laporanKasir(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $query = Transaksi::on($connection)
            ->with('user');

        if ($request->filled('user_id')) {

            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {

            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        return $this->successResponse(
            $query->latest()->paginate(10),
            'Laporan kasir berhasil diambil.'
        );
    }

    /**
     * Laporan hari ini
     */
    public function today(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $laporan = Transaksi::on($connection)
            ->whereDate('created_at', now())
            ->with('user')
            ->latest()
            ->get();

        return $this->successResponse(
            $laporan,
            'Laporan hari ini berhasil diambil.'
        );
    }

    /**
     * Laporan bulanan
     */
    public function monthly(Request $request)
    {
        $connection = $this->getConnection($request->cabang_id);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $laporan = Transaksi::on($connection)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with('user')
            ->latest()
            ->get();

        return $this->successResponse(
            $laporan,
            'Laporan bulanan berhasil diambil.'
        );
    }

    /**
     * Laporan semua cabang
     */
    public function laporanSemuaCabang(Request $request)
    {
        $cabangs = [
            1 => 'pgsql_cabang1',
            2 => 'pgsql_cabang2',
            3 => 'pgsql_cabang3'
        ];

        $totalTransaksi = 0;
        $totalPendapatan = 0;
        $dataTransaksi = [];

        foreach ($cabangs as $id => $connection) {
            $query = Transaksi::on($connection)->with(['user', 'detail.barang']);

            if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
                $query->whereBetween('created_at', [
                    $request->tanggal_awal . ' 00:00:00',
                    $request->tanggal_akhir . ' 23:59:59'
                ]);
            }

            $transaksis = $query->get();
            $totalTransaksi += $transaksis->count();
            $totalPendapatan += $transaksis->sum('total');

            foreach ($transaksis as $t) {
                $t->cabang_sumber = "Cabang $id";
                $dataTransaksi[] = $t;
            }
        }

        // Sort dataTransaksi by created_at desc
        usort($dataTransaksi, function($a, $b) {
            return strtotime($b->created_at) - strtotime($a->created_at);
        });

        return $this->successResponse([
            'total_transaksi' => $totalTransaksi,
            'total_pendapatan' => $totalPendapatan,
            'transaksi' => array_slice($dataTransaksi, 0, 50) // limit to 50 latest to avoid huge payload
        ], 'Laporan semua cabang berhasil diambil.');
    }
}
