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
     * Menampilkan daftar reservasi studio dengan relasi user dan room serta paginasi. Dapat diakses oleh admin dan customer.
     */
    public function index(): AnonymousResourceCollection
    {
        $bookings = Booking::with(['user', 'room'])->paginate(10);

        return BookingResource::collection($bookings);
    }

    /**
     * Detail reservasi studio
     *
     * Menampilkan detail satu reservasi berdasarkan ID. Dapat diakses oleh admin dan customer.
     */
    public function show(Booking $booking): BookingResource
    {
        $booking->load(['user', 'room']);

        return new BookingResource($booking);
    }

    /**
     * Buat reservasi studio
     *
     * Menambahkan data reservasi studio baru. Dapat diakses oleh customer.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $booking = Booking::create($request->validated());$booking->load(['user', 'room']);

        return (new BookingResource($booking))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Perbarui reservasi studio
     *
     * Mengubah data reservasi (PUT wajib lengkap, PATCH boleh sebagian). Dapat diakses oleh admin dan customer.
     */
    public function update(UpdateBookingRequest $request, Booking$booking): BookingResource
    {
        $booking->update($request->validated());$booking->load(['user', 'room']);

        return new BookingResource($booking);
    }

    /**
     * Hapus reservasi studio
     *
     * Menghapus data reservasi berdasarkan ID. Hanya dapat diakses oleh admin.
     */
    public function destroy(Booking $booking): Response
    {
        $booking->delete();

        return response()->noContent();
    }

    /**
     * Batalkan reservasi studio
     *
     * Membatalkan jadwal booking studio yang belum selesai atau belum dibatalkan. Dapat diakses oleh admin dan customer.
     */
    public function cancel(Booking $booking): BookingResource|JsonResponse
    {
        if (in_array($booking->status, ['completed', 'cancelled'], true)) {
            return response()->json([
                'message' => 'Booking yang sudah selesai atau dibatalkan tidak dapat dibatalkan lagi.',
            ], 422);
        }

        $booking->update(['status' => 'cancelled']);$booking->load(['user', 'room']);

        return new BookingResource($booking);
    }

    /**
     * Selesaikan reservasi studio
     *
     * Menandai sesi sewa studio sudah selesai. Hanya dapat diakses oleh admin.
     */
    public function complete(Booking $booking): BookingResource|JsonResponse
    {
        if ($booking->status === 'cancelled') {
            return response()->json([
                'message' => 'Booking yang sudah dibatalkan tidak dapat ditandai selesai.',
            ], 422);
        }

        $booking->update(['status' => 'completed']);$booking->load(['user', 'room']);

        return new BookingResource($booking);
    }
}