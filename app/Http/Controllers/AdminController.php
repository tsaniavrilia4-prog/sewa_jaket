<?php

namespace App\Http\Controllers;

use App\Models\Jacket;
use App\Models\User;
use App\Models\Rental;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalJackets = Jacket::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalRentals = Rental::count();
        $activeRentals = Rental::where('status', 'Disewa')->count();

        return view('admin.dashboard', compact('totalJackets', 'totalUsers', 'totalRentals', 'activeRentals'));
    }

    // ===== JACKET MANAGEMENT =====

    /**
     * Show all jackets
     */
    public function jacketIndex()
    {
        $jackets = Jacket::paginate(10);
        return view('admin.jackets.index', compact('jackets'));
    }

    /**
     * Show create jacket form
     */
    public function jacketCreate()
    {
        return view('admin.jackets.create');
    }

    /**
     * Store new jacket
     */
    public function jacketStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|in:S,M,L,XL,XXL',
            'color' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'rental_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('jackets', 'public');
            $validated['photo'] = $path;
        }

        Jacket::create($validated);

        return redirect()->route('admin.jackets.index')->with('success', 'Jaket berhasil ditambahkan!');
    }

    /**
     * Show edit jacket form
     */
    public function jacketEdit($id)
    {
        $jacket = Jacket::findOrFail($id);
        return view('admin.jackets.edit', compact('jacket'));
    }

    /**
     * Update jacket
     */
    public function jacketUpdate(Request $request, $id)
    {
        $jacket = Jacket::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|in:S,M,L,XL,XXL',
            'color' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'rental_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('jackets', 'public');
            $validated['photo'] = $path;
        }

        $jacket->update($validated);

        return redirect()->route('admin.jackets.index')->with('success', 'Jaket berhasil diperbarui!');
    }

    /**
     * Delete jacket
     */
    public function jacketDestroy($id)
    {
        $jacket = Jacket::findOrFail($id);
        $jacket->delete();

        return redirect()->route('admin.jackets.index')->with('success', 'Jaket berhasil dihapus!');
    }

    // ===== USER MANAGEMENT =====

    /**
     * Show all users (penyewa)
     */
    public function userIndex()
    {
        $users = User::where('role', 'user')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show create user form
     */
    public function userCreate()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     */
    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'required|min:6|confirmed',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'user';

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Penyewa berhasil ditambahkan!');
    }

    /**
     * Show edit user form
     */
    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Penyewa berhasil diperbarui!');
    }

    /**
     * Delete user
     */
    public function userDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Penyewa berhasil dihapus!');
    }

    // ===== RENTAL MANAGEMENT =====

    /**
     * Show all rentals
     */
    public function rentalIndex()
    {
        $rentals = Rental::with('user', 'jacket')->paginate(10);
        return view('admin.rentals.index', compact('rentals'));
    }

    /**
     * Show rental detail
     */
    public function rentalShow($id)
    {
        $rental = Rental::with('user', 'jacket')->findOrFail($id);
        return view('admin.rentals.show', compact('rental'));
    }

    /**
     * Update rental status
     */
    public function rentalUpdateStatus(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Disewa,Dikembalikan',
        ]);

        $rental->update($validated);

        return redirect()->back()->with('success', 'Status penyewaan berhasil diperbarui!');
    }

    /**
     * Delete rental
     */
    public function rentalDestroy($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->delete();

        return redirect()->route('admin.rentals.index')->with('success', 'Penyewaan berhasil dihapus!');
    }
}
