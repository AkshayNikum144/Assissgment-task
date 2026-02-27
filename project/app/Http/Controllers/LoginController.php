<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Seller; // <-- your sellers table

class LoginController extends Controller
{
    // Show admin login page
    public function showAdminLoginForm() {
        return view('admin.login');
    }

    // Show seller login page
    public function showSellerLoginForm() {
        return view('seller.login');
    }

    // Handle login
    public function authenticate(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|numeric', // only numbers
        ]);

        // --- Check Admins ---
        $admin = Admin::where('email', $request->email)
                      ->where('password', $request->password)
                      ->first();

        if ($admin) {
            Auth::login($admin); // login admin
            $request->session()->regenerate();

            return redirect()->route('admin.seller.form'); // show seller form
        }

        // --- Check Sellers ---
        $seller = Seller::where('email', $request->email)
                        ->where('password', $request->password)
                        ->first();

        if ($seller) {
            Auth::login($seller); // login seller
            $request->session()->regenerate();

            return redirect()->route('seller.dashboard'); // show seller dashboard
        }

        // Invalid credentials
        return back()->withErrors(['email' => 'Invalid email or password'])->withInput();
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // back to login select page
    }
}