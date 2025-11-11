<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::all());
    }

    public function show($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        return response()->json($booking);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'in:pending,disetujui,ditolak',
            'keterangan' => 'nullable|string'
        ]);

        $booking = Booking::create($request->all());
        return response()->json(['message' => 'Booking berhasil ditambahkan', 'data' => $booking], 201);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $booking->update($request->all());
        return response()->json(['message' => 'Booking berhasil diupdate', 'data' => $booking]);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $booking->delete();
        return response()->json(['message' => 'Booking berhasil dihapus']);
    }
}
