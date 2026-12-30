<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookingController extends Controller
{
    /**
     * Daftar reservasi studio
     *
     * Menampilkan daftar reservasi studio dengan relasi user dan room serta paginasi.
     */
    public function index(): AnonymousResourceCollection
    {
        $bookings = Booking::with(['user', 'room'])->paginate(10);

        return BookingResource::collection($bookings);
    }

    /**
     * Detail reservasi studio
     *
     * Menampilkan detail satu reservasi berdasarkan ID.
     */
    public function show(Booking $booking): BookingResource
    {
        $booking->load(['user', 'room']);

        return new BookingResource($booking);
    }

    /**
     * Buat reservasi studio
     *
     * Menambahkan data reservasi studio baru.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $booking = Booking::create($request->validated());
        $booking->load(['user', 'room']);

        return (new BookingResource($booking))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Perbarui reservasi studio
     *
     * Mengubah data reservasi (PUT wajib lengkap, PATCH boleh sebagian).
     */
    public function update(UpdateBookingRequest $request, Booking $booking): BookingResource
    {
        $booking->update($request->validated());
        $booking->load(['user', 'room']);

        return new BookingResource($booking);
    }

    /**
     * Hapus reservasi studio
     *
     * Menghapus data reservasi berdasarkan ID.
     */
    public function destroy(Booking $booking): Response
    {
        $booking->delete();

        return response()->noContent();
    }
}