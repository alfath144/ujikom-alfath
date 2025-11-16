<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Petugas;

class SettingsController extends Controller
{
    /**
     * Settings landing page
     */
    public function index()
    {
        $user = $this->currentUser();
        return view('admin.settings.index', compact('user'));
    }

    /**
     * Profile page
     */
    public function profile()
    {
        $user = $this->currentUser();
        return view('admin.settings.profile', compact('user'));
    }

    /**
     * Update profile (name/username)
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|min:2|max:100',
        ]);

        $user = $this->currentUser();
        if (!$user) {
            return back()->withErrors('Unauthorized');
        }

        // Update users table
        $user->nama = $request->nama;
        $user->save();

        // Keep petugas in sync (if exists by same email)
        if ($user->email) {
            $petugas = Petugas::where('email', $user->email)->first();
            if ($petugas) {
                $petugas->nama = $request->nama;
                $petugas->save();
            }
        }

        return redirect()->route('admin.settings.profile')->with('success', 'Profil diperbarui');
    }

    private function currentUser(): ?User
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        }
        if (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            return User::where('email', $petugas->email)->first();
        }
        return null;
    }
}


