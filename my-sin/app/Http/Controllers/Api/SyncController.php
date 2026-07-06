<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\LogSync;
use Illuminate\Support\Facades\DB;

class SyncController extends BaseApiController
{
    /**
     * Semua koneksi database target (Selain 1)
     */
    private array $targetConnections = [
        2 => 'pgsql_cabang2',
        3 => 'pgsql_cabang3'
    ];

    /**
     * Sinkronisasi Cabang 1 -> Cabang 2
     */
    public function syncKeCabang2(Request $request)
    {
        return $this->doSync(1, 2);
    }

    /**
     * Sinkronisasi Cabang 1 -> Cabang 3
     */
    public function syncKeCabang3(Request $request)
    {
        return $this->doSync(1, 3);
    }

    /**
     * Sinkronisasi Cabang 1 -> Semua Cabang (2 & 3)
     */
    public function syncSemua(Request $request)
    {
        $res2 = $this->doSync(1, 2);
        $res3 = $this->doSync(1, 3);

        return $this->successResponse([
            'cabang_2_status' => $res2->getData()->success,
            'cabang_3_status' => $res3->getData()->success,
        ], 'Sinkronisasi semua cabang selesai.');
    }

    /**
     * Proses sinkronisasi Master Barang
     */
    private function doSync($sourceId, $targetId)
    {
        $sourceConn = $this->getConnection($sourceId);
        $targetConn = $this->getConnection($targetId);

        try {
            DB::connection($targetConn)->beginTransaction();

            $barangSource = Barang::on($sourceConn)->get();
            $syncedCount = 0;

            foreach ($barangSource as $barang) {
                // Upsert ke target
                Barang::on($targetConn)->updateOrCreate(
                    ['kode_barang' => $barang->kode_barang],
                    [
                        'nama_barang' => $barang->nama_barang,
                        'kategori'    => $barang->kategori,
                        'harga'       => $barang->harga,
                        'satuan'      => $barang->satuan,
                        'aktif'       => $barang->aktif,
                    ]
                );
                $syncedCount++;
            }

            // Catat log sinkronisasi di database tujuan
            $log = new LogSync();
            $log->setConnection($targetConn);
            $log->cabang_id = $targetId;
            $log->jenis_sync = 'Master Barang';
            $log->status = 'Berhasil';
            $log->sync_at = now();
            $log->keterangan = "Berhasil mensinkronisasi $syncedCount barang dari Cabang $sourceId ke Cabang $targetId";
            $log->save();

            DB::connection($targetConn)->commit();

            return $this->successResponse([
                'synced_items' => $syncedCount
            ], "Sinkronisasi ke Cabang $targetId berhasil.");
        } catch (\Exception $e) {
            DB::connection($targetConn)->rollBack();

            // Coba catat log gagal jika memungkinkan
            try {
                $logError = new LogSync();
                $logError->setConnection($targetConn);
                $logError->cabang_id = $targetId;
                $logError->jenis_sync = 'Master Barang';
                $logError->status = 'Gagal';
                $logError->sync_at = now();
                $logError->keterangan = "Gagal sinkronisasi: " . $e->getMessage();
                $logError->save();
            } catch (\Exception $logE) {
                // Ignore
            }

            return $this->errorResponse("Gagal sinkronisasi ke Cabang $targetId: " . $e->getMessage(), 500);
        }
    }
}
