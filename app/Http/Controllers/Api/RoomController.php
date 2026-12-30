<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class RoomController extends Controller
{
    /**
     * Daftar ruangan studio
     *
     * Menampilkan daftar ruangan studio dengan paginasi. Dapat diakses oleh semua role.
     */
    public function index(): AnonymousResourceCollection
    {
        $rooms = Room::query()->paginate(10);

        return RoomResource::collection($rooms);
    }

    /**
     * Detail ruangan studio
     *
     * Menampilkan detail satu ruangan studio berdasarkan ID. Dapat diakses oleh semua role.
     */
    public function show(Room $room): RoomResource
    {
        return new RoomResource($room);
    }

    /**
     * Tambah ruangan studio
     *
     * Menambahkan ruangan studio baru. Hanya dapat diakses oleh admin/petugas.
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $room = Room::create($request->validated());

        return (new RoomResource($room))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Perbarui ruangan studio
     *
     * Mengubah data ruangan studio (PUT wajib lengkap, PATCH boleh sebagian). Hanya dapat diakses oleh admin/petugas.
     */
    public function update(UpdateRoomRequest $request, Room $room): RoomResource
    {
        $room->update($request->validated());

        return new RoomResource($room);
    }

    /**
     * Hapus ruangan studio
     *
     * Menghapus ruangan studio berdasarkan ID. Hanya dapat diakses oleh admin.
     */
    public function destroy(Room $room): Response
    {
        $room->delete();

        return response()->noContent();
    }
}