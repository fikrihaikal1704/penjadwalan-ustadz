<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Masjid;
use App\Models\Ustadz;
use App\Models\Kategori;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_masjid' => User::where('role', 'masjid')->count(),
            'total_ustadz' => User::where('role', 'ustadz')->count(),
            'pending_verification' => User::where('is_verified', false)->whereIn('role', ['masjid', 'ustadz'])->count(),
            'total_jadwal' => Jadwal::count(),
        ];

        $pendingUsers = User::where('is_verified', false)
            ->whereIn('role', ['masjid', 'ustadz'])
            ->with(['masjid', 'ustadz'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('stats', 'pendingUsers'));
    }

    /**
     * Show all users for verification
     */
    public function users()
    {
        $users = User::whereIn('role', ['masjid', 'ustadz'])
            ->with(['masjid', 'ustadz'])
            ->latest()
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * Verify user account
     */
    public function verifyUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => true]);

        return back()->with('success', 'Akun berhasil diverifikasi.');
    }

    /**
     * Reject user account (permanently delete)
     */
    public function rejectUser($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting admin users
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus akun admin.']);
        }

        // Permanently delete related records first
        if ($user->isUstadz() && $user->ustadz) {
            // Delete ustadz profile permanently
            $user->ustadz()->forceDelete();
        } elseif ($user->isMasjid() && $user->masjid) {
            // Delete masjid profile permanently
            $user->masjid()->forceDelete();
        }

        // Permanently delete user (force delete)
        $user->forceDelete();

        return back()->with('success', 'Akun berhasil ditolak dan dihapus permanen dari database.');
    }

    /**
     * Show all jadwals
     */
    public function jadwals()
    {
        $jadwals = Jadwal::with(['masjid', 'ustadz', 'kategori'])
            ->latest('tanggal')
            ->paginate(15);

        return view('admin.jadwals', compact('jadwals'));
    }

    /**
     * Show all profiles for moderation
     */
    public function profiles()
    {
        $masjids = Masjid::with('user')->latest()->paginate(10, ['*'], 'masjid_page');
        $ustadzs = Ustadz::with('user')->latest()->paginate(10, ['*'], 'ustadz_page');

        return view('admin.profiles', compact('masjids', 'ustadzs'));
    }
}
