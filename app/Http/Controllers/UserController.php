<?php

namespace App\Http\Controllers;

use App\Models\Jacket;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Show user dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $myRentals = $user->rentals()->with('jacket')->latest()->get();
        $activeRentals = $user->rentals()->where('status', 'Disewa')->count();

        return view('user.dashboard', compact('myRentals', 'activeRentals'));
    }

    /**
     * Show available jackets
     */
    public function jackets()
    {
        $jackets = Jacket::where('stock', '>', 0)->paginate(12);
        return view('user.jackets.index', compact('jackets'));
    }

    /**
     * Show jacket detail
     */
    public function jacketDetail($id)
    {
        $jacket = Jacket::findOrFail($id);
        return view('user.jackets.show', compact('jacket'));
    }

    /**
     * Show rental form
     */
    public function rentalCreate($jacketId)
    {
        $jacket = Jacket::findOrFail($jacketId);
        
        if ($jacket->stock <= 0) {
            return redirect()->back()->with('error', 'Jaket ini tidak tersedia.');
        }

        return view('user.rentals.create', compact('jacket'));
    }

    /**
     * Store rental
     */
    public function rentalStore(Request $request)
    {
        $validated = $request->validate([
            'jacket_id' => 'required|exists:jackets,id',
            'rental_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:rental_date',
        ]);

        $jacket = Jacket::findOrFail($validated['jacket_id']);

        if ($jacket->stock <= 0) {
            return redirect()->back()->with('error', 'Jaket ini tidak tersedia.');
        }

        $rentalDate = Carbon::parse($validated['rental_date']);
        $returnDate = Carbon::parse($validated['return_date']);
        $days = $returnDate->diffInDays($rentalDate);
        $totalPrice = $jacket->rental_price * $days;

        $rental = Rental::create([
            'user_id' => Auth::id(),
            'jacket_id' => $validated['jacket_id'],
            'rental_date' => $validated['rental_date'],
            'return_date' => $validated['return_date'],
            'total_price' => $totalPrice,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Pesanan berhasil dibuat! Tunggu konfirmasi admin.');
    }

    /**
     * Show my rentals
     */
    public function myRentals()
    {
        $user = Auth::user();
        $rentals = $user->rentals()->with('jacket')->latest()->paginate(10);
        return view('user.rentals.index', compact('rentals'));
    }

    /**
     * Show rental detail
     */
    public function rentalDetail($id)
    {
        $rental = Rental::with('jacket')->findOrFail($id);

        // Check if user owns this rental
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.rentals.show', compact('rental'));
    }

    /**
     * Cancel rental
     */
    public function rentalCancel($id)
    {
        $rental = Rental::findOrFail($id);

        // Check if user owns this rental
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        // Can only cancel if status is 'Menunggu'
        if ($rental->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Tidak dapat membatalkan penyewaan dengan status ini.');
        }

        $rental->delete();

        return redirect()->route('user.myrentals')->with('success', 'Pesanan berhasil dibatalkan!');
    }
}
