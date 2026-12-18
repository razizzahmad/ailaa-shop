<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Show authenticated user's profile, protected address & bank details, and order history.
     */
    public function index(): View
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->latest()
            ->get();

        return view('shop.account', compact('user', 'orders'));
    }

    /**
     * Update authenticated user's protected profile (address & bank account).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:60',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        return back()->with('success', 'Data profil, alamat pengiriman, dan rekening bank Anda berhasil disimpan dengan aman!');
    }
}
