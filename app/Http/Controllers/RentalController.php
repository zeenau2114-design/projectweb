<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    public function index()
    {
        $cars = Car::where('status', 'available')->get();

        return view('cars.index', compact('cars'));
    }

    public function store(Request $request, Car $car)
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'payment_proof' => ['nullable', 'file', 'image', 'max:2048'],
        ]);

        if ($car->status !== 'available') {
            return back()->withErrors(['car' => 'Mobil ini sedang tidak tersedia.']);
        }

        $startDate = now()->parse($validated['start_date']);
        $endDate = now()->parse($validated['end_date']);
        $days = max(1, $startDate->diffInDays($endDate));
        $totalAmount = $days * $car->price_per_day;

        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        }

        $rental = Rental::create([
            'user_id' => $request->user()->id,
            'car_id' => $car->id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'total_days' => $days,
            'total_amount' => $totalAmount,
            'payment_proof_path' => $paymentProofPath,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        $car->update(['status' => 'reserved']);

        return redirect()->back()->with('success', 'Pemesanan berhasil dibuat. Silakan tunggu verifikasi pembayaran.');
    }
}
