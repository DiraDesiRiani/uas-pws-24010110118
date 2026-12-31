<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    /**
     * Daftar alat
     *
     * Publik, tanpa login.
     */
    public function index()
    {
        return EquipmentResource::collection(Equipment::paginate(10));
    }

    /**
     * Detail alat
     *
     * Publik, tanpa login.
     */
    public function show(Equipment $equipment)
    {
        return new EquipmentResource($equipment);
    }

    /**
     * Tambah alat
     *
     * Khusus admin.
     */
    public function store(StoreEquipmentRequest $request)
    {
        $equipment = Equipment::create($request->validated());

        return (new EquipmentResource($equipment))->response()->setStatusCode(201);
    }

    /**
     * Ubah alat
     *
     * Khusus admin.
     */
    public function update(UpdateEquipmentRequest $request, Equipment $equipment)
    {
        $equipment->update($request->validated());

        return new EquipmentResource($equipment);
    }

    /**
     * Hapus alat
     *
     * Khusus admin.
     */
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return response()->noContent();
    }
}