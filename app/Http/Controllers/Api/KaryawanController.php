<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KaryawanRequest;
use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;

class KaryawanController extends Controller
{
    public function index(): JsonResponse
    {
        $karyawan = Karyawan::all();

        return response()->json([
            'status' => true,
            'message' => 'Daftar karyawan',
            'data' => $karyawan,
        ]);
    }

    public function show($id): JsonResponse
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'status' => false,
                'message' => 'Karyawan tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail karyawan',
            'data' => $karyawan,
        ]);
    }

    public function store(KaryawanRequest $request): JsonResponse
    {
        $karyawan = Karyawan::create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Karyawan berhasil ditambahkan',
            'data' => $karyawan,
        ], 201);
    }

    public function update(KaryawanRequest $request, $id): JsonResponse
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'status' => false,
                'message' => 'Karyawan tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $karyawan->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Karyawan berhasil diperbarui',
            'data' => $karyawan,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'status' => false,
                'message' => 'Karyawan tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $karyawan->delete();

        return response()->json([
            'status' => true,
            'message' => 'Karyawan berhasil dihapus',
            'data' => null,
        ]);
    }
}
