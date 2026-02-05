<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Tampilkan daftar notifikasi user
    public function index()
    {
        $notifications = Notifikasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pages.app.notifikasi', compact('notifications'));
    }

    // Tandai semua sebagai sudah dibaca
    public function markAllAsRead()
    {
        Notifikasi::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    // Tandai satu saja dan buka laporannya (kalau ada)
    public function read($id)
    {
        $notification = Notifikasi::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['is_read' => true]);

        // Kalau ada ID laporan terkait, lempar ke detail laporan
        if ($notification->related_id) {
            $report = \App\Models\Laporan::find($notification->related_id);
            if ($report) {
                return redirect()->route('report.show', $report->code);
            }
        }

        return redirect()->back();
    }

    // Hapus semua notifikasi user
    public function deleteAll()
    {
        Notifikasi::where('user_id', Auth::id())->delete();

        return redirect()->back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
