<?php

namespace App\Http\Controllers;

use App\Models\AlatElektromedis;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AlatElektromediController extends Controller
{
    /**
     * Display a listing of the resource (READ)
     */
    public function index(): JsonResponse
    {
        try {
            $alatElektromedis = AlatElektromedis::all();
            
            return response()->json([
                'success' => true,
                'message' => 'Data alat elektromedis berhasil diambil',
                'data' => $alatElektromedis
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource (CREATE)
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'nama_alat' => 'required|string|max:255',
                'tipe_alat' => 'required|string|max:255',
                'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
                'lokasi_alat' => 'required|string|max:255',
            ], [
                'nama_alat.required' => 'Nama alat wajib diisi',
                'tipe_alat.required' => 'Tipe alat wajib diisi',
                'kondisi.required' => 'Kondisi wajib diisi',
                'kondisi.in' => 'Kondisi harus: Baik, Rusak Ringan, atau Rusak Berat',
                'lokasi_alat.required' => 'Lokasi alat wajib diisi',
            ]);

            $alatElektromedis = AlatElektromedis::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data alat elektromedis berhasil ditambahkan',
                'data' => $alatElektromedis
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource (READ - Single)
     */
    public function show($id): JsonResponse
    {
        try {
            $alatElektromedis = AlatElektromedis::find($id);

            if (!$alatElektromedis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data alat elektromedis tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data alat elektromedis berhasil diambil',
                'data' => $alatElektromedis
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource (UPDATE)
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $alatElektromedis = AlatElektromedis::find($id);

            if (!$alatElektromedis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data alat elektromedis tidak ditemukan'
                ], 404);
            }

            // Validasi input
            $validated = $request->validate([
                'nama_alat' => 'sometimes|required|string|max:255',
                'tipe_alat' => 'sometimes|required|string|max:255',
                'kondisi' => 'sometimes|required|in:Baik,Rusak Ringan,Rusak Berat',
                'lokasi_alat' => 'sometimes|required|string|max:255',
            ], [
                'nama_alat.required' => 'Nama alat wajib diisi',
                'tipe_alat.required' => 'Tipe alat wajib diisi',
                'kondisi.required' => 'Kondisi wajib diisi',
                'kondisi.in' => 'Kondisi harus: Baik, Rusak Ringan, atau Rusak Berat',
                'lokasi_alat.required' => 'Lokasi alat wajib diisi',
            ]);

            $alatElektromedis->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data alat elektromedis berhasil diubah',
                'data' => $alatElektromedis
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource (DELETE)
     */
    public function destroy($id): JsonResponse
    {
        try {
            $alatElektromedis = AlatElektromedis::find($id);

            if (!$alatElektromedis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data alat elektromedis tidak ditemukan'
                ], 404);
            }

            $alatElektromedis->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data alat elektromedis berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
