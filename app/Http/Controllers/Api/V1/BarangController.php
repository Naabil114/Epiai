<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\ValidasiStoreBarang;
use App\Http\Resources\BarangResource;
use App\Services\BarangService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class BarangController extends BaseApiController
{
    protected $barangService;

    public function __construct(BarangService $barangService)
    {
        $this->barangService = $barangService;
    }

    //   public function index()
    // {
    //     $perPage = request()->query('per_page', 3);
    //     $barang = $this->barangService->getAll($perPage);

    //     return $this->success(
    //         BarangResource::collection($barang),
    //         'List barang'
    //     );
    // }

    // page bisa lebih dari satu
    public function index(Request $request)
{
    $perPage = request()->query('per_page', 10);

  $perPage = $request->query('per_page', 10);
        $page    = $request->query('page', 1);
        $search  = $request->query('search', null);


    $barang = $this->barangService->getAll($perPage, $page, $search);

    return $this->success(
        BarangResource::collection($barang),
        'List barang'
    );
}

    public function show($id)
    {
        try {
            $barang = $this->barangService->getById($id);

            return $this->success(
                new BarangResource($barang),
                'Detail barang'
            );

        } catch (ModelNotFoundException $e) {
            return $this->error($e->getMessage(), 404);
        }
    }

    public function store(ValidasiStoreBarang $request)
    {
        try {
            $barang = $this->barangService->create($request->validated());

            return $this->success(
                new BarangResource($barang),
                'Barang berhasil dibuat',
                201
            );

        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}