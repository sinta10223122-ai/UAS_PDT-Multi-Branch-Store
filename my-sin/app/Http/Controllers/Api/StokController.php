<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Stok\StoreStokRequest;
use App\Http\Requests\Stok\UpdateStokRequest;
use App\Models\StokCabang;
use Illuminate\Http\Request;

class StokController extends BaseApiController
{
    /**
     * Daftar stok
     */
    public function index(Request $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $stok = StokCabang::on($connection)
            ->with('barang')
            ->orderBy('id', 'desc')
            ->get();

        return $this->successResponse(
            $stok,
            'Data stok berhasil diambil.'
        );
    }

    /**
     * Simpan stok
     */
    public function store(StoreStokRequest $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $stok = new StokCabang();

        $stok->setConnection($connection);

        $stok->barang_id = $request->barang_id;
        $stok->stok = $request->stok;

        $stok->save();

        return $this->successResponse(
            $stok,
            'Data stok berhasil ditambahkan.',
            201
        );
    }

    /**
     * Detail stok
     */
    public function show(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $stok = StokCabang::on($connection)
            ->with('barang')
            ->find($id);

        if (!$stok) {

            return $this->errorResponse(
                'Data stok tidak ditemukan.',
                404
            );
        }

        return $this->successResponse(
            $stok,
            'Detail stok.'
        );
    }

    /**
     * Update stok
     */
    public function update(UpdateStokRequest $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $stok = StokCabang::on($connection)->find($id);

        if (!$stok) {

            return $this->errorResponse(
                'Data stok tidak ditemukan.',
                404
            );
        }

        $stok->update([
            'barang_id' => $request->barang_id,
            'stok'      => $request->stok,
        ]);

        return $this->successResponse(
            $stok,
            'Data stok berhasil diperbarui.'
        );
    }

    /**
     * Hapus stok
     */
    public function destroy(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $stok = StokCabang::on($connection)->find($id);

        if (!$stok) {

            return $this->errorResponse(
                'Data stok tidak ditemukan.',
                404
            );
        }

        $stok->delete();

        return $this->successResponse(
            null,
            'Data stok berhasil dihapus.'
        );
    }
}
