<?php

namespace App\Services;

use App\Models\Barang;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;

class BarangService
{
    // public function getAll(int $perPage = 10)
    // {
    //     return Barang::paginate($perPage);
    // }

    // page bisa lebih dari satu


    public function getAll(int $perPage = 10, int $page = 1, ?string $search = null)
    {
        Paginator::currentPageResolver(fn() => $page);

        $query = Barang::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jumlah', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }


    public function getById($id)
    {
        $barang = Barang::with('barangMasuk')->find($id);

        if (!$barang) {
            throw new ModelNotFoundException("Barang tidak ditemukan");
        }

        return $barang;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return Barang::create($data);
        });
    }
}