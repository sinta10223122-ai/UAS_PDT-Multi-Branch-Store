<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Cabang\StoreCabangRequest;
use App\Http\Requests\Cabang\UpdateCabangRequest;
use App\Models\Cabang;
use Illuminate\Http\Request;

class CabangController extends BaseApiController
{
    /**
     * Menampilkan semua cabang
     */
    public function index(Request $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $cabang = Cabang::on($connection)
            ->orderBy('id')
            ->get();

        return $this->successResponse($cabang, 'Data cabang berhasil diambil.', 200);
    }

    /**
     * Menyimpan cabang baru
     */
    public function store(StoreCabangRequest $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $cabang = new Cabang();

        $cabang->setConnection($connection);

        $cabang->kode_cabang = $request->kode_cabang;
        $cabang->nama_cabang = $request->nama_cabang;
        $cabang->alamat = $request->alamat;
        $cabang->kota = $request->kota;
        $cabang->telepon = $request->telepon;

        $cabang->save();

        return $this->successResponse($cabang, 'Cabang berhasil ditambahkan.', 201);
    }

    /**
     * Detail cabang
     */
    public function show(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $cabang = Cabang::on($connection)->find($id);

        if (!$cabang) {
            return $this->errorResponse('Cabang tidak ditemukan.', 404);
        }

        return $this->successResponse($cabang, 'Detail cabang.');
    }

    /**
     * Update cabang
     */
    public function update(UpdateCabangRequest $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $cabang = Cabang::on($connection)->find($id);

        if (!$cabang) {
            return $this->errorResponse('Cabang tidak ditemukan.', 404);
        }

        $cabang->update([
            'kode_cabang' => $request->kode_cabang,
            'nama_cabang' => $request->nama_cabang,
            'alamat'      => $request->alamat,
            'kota'        => $request->kota,
            'telepon'     => $request->telepon
        ]);

        return $this->successResponse($cabang, 'Cabang berhasil diperbarui.');
    }

    /**
     * Hapus cabang
     */
    public function destroy(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $cabang = Cabang::on($connection)->find($id);

        if (!$cabang) {
            return $this->errorResponse('Cabang tidak ditemukan.', 404);
        }

        $cabang->delete();

        return $this->successResponse(null, 'Cabang berhasil dihapus.');
    }
}
