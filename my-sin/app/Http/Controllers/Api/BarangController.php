<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Barang\StoreBarangRequest;
use App\Http\Requests\Barang\UpdateBarangRequest;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends BaseApiController
{
    /**
     * Menampilkan seluruh data barang
     */
    public function index(Request $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $barang = Barang::on($connection)
            ->orderBy('id', 'desc')
            ->get();

        return $this->successResponse($barang, 'Data barang berhasil diambil.');
    }

    /**
     * Menyimpan data barang baru
     */
    public function store(StoreBarangRequest $request)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $barang = new Barang();

        $barang->setConnection($connection);

        $barang->kode_barang = $request->kode_barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->kategori = $request->kategori;
        $barang->harga = $request->harga;
        $barang->satuan = $request->satuan;
        $barang->aktif = true;

        $barang->save();

        return $this->successResponse($barang, 'Data barang berhasil ditambahkan.', 201);
    }

    /**
     * Menampilkan detail barang
     */
    public function show(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $barang = Barang::on($connection)->find($id);

        if (!$barang) {
            return $this->errorResponse('Data barang tidak ditemukan.', 404);
        }

        return $this->successResponse($barang, 'Detail barang berhasil diambil.');
    }

    /**
     * Mengubah data barang
     */
    public function update(UpdateBarangRequest $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $barang = Barang::on($connection)->find($id);

        if (!$barang) {
            return $this->errorResponse('Data barang tidak ditemukan.', 404);
        }

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'satuan'      => $request->satuan,
            'aktif'       => $request->aktif ?? $barang->aktif,
        ]);

        return $this->successResponse($barang, 'Data barang berhasil diperbarui.');
    }

    /**
     * Menghapus data barang
     */
    public function destroy(Request $request, $id)
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $barang = Barang::on($connection)->find($id);

        if (!$barang) {
            return $this->errorResponse('Data barang tidak ditemukan.', 404);
        }

        $barang->delete();

        return $this->successResponse(null, 'Data barang berhasil dihapus.');
    }
}
