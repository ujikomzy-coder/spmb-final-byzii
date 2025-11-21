<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pendaftar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Notifikasi::with(['user', 'pendaftar'])
                          ->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            if ($request->status === 'read') {
                $query->whereNotNull('read_at');
            } else {
                $query->whereNull('read_at');
            }
        }

        if ($request->type && $request->type !== 'all') {
            $query->where('tipe_notifikasi', $request->type);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('pesan', 'LIKE', '%' . $request->search . '%');
            });
        }

        $notifikasis = $query->paginate(25);
        $types = Notifikasi::distinct('tipe_notifikasi')->pluck('tipe_notifikasi');

        $stats = [
            'total' => Notifikasi::count(),
            'unread' => Notifikasi::whereNull('read_at')->count(),
            'read' => Notifikasi::whereNotNull('read_at')->count(),
            'pending' => Notifikasi::where('tipe_notifikasi', 'PENDING')->count(),
            'approved' => Notifikasi::where('tipe_notifikasi', 'APPROVED')->count(),
        ];

        return view('admin.notifikasi.index', compact('notifikasis', 'types', 'stats'));
    }

    public function show(Notifikasi $notifikasi)
    {
        if (!$notifikasi->read_at) {
            $notifikasi->update(['read_at' => now()]);
        }
        
        $notifikasi->load(['user', 'pendaftar']);
        return view('admin.notifikasi.show', compact('notifikasi'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'tipe_notifikasi' => 'required|string',
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'recipient_type' => 'required|in:user,pendaftar',
            'recipient_id' => 'required|integer',
        ]);

        try {
            if ($request->recipient_type === 'user') {
                $user = User::findOrFail($request->recipient_id);
                
                Notifikasi::create([
                    'user_id' => $user->id,
                    'tipe_notifikasi' => $request->tipe_notifikasi,
                    'judul' => $request->judul,
                    'pesan' => $request->pesan,
                ]);

                return back()->with('success', 'Notifikasi berhasil dikirim');
            } elseif ($request->recipient_type === 'pendaftar') {
                $pendaftar = Pendaftar::findOrFail($request->recipient_id);
                
                Notifikasi::create([
                    'pendaftar_id' => $pendaftar->id,
                    'user_id' => $pendaftar->user_id,
                    'tipe_notifikasi' => $request->tipe_notifikasi,
                    'judul' => $request->judul,
                    'pesan' => $request->pesan,
                ]);

                return back()->with('success', 'Notifikasi berhasil dikirim');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'tipe_notifikasi' => 'required|string',
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'broadcast_to' => 'required|in:all_users,all_pendaftars',
        ]);

        try {
            $count = 0;

            if ($request->broadcast_to === 'all_users') {
                $users = User::all();
                foreach ($users as $user) {
                    Notifikasi::create([
                        'user_id' => $user->id,
                        'tipe_notifikasi' => $request->tipe_notifikasi,
                        'judul' => $request->judul,
                        'pesan' => $request->pesan,
                    ]);
                    $count++;
                }
            } else {
                $pendaftars = Pendaftar::all();
                foreach ($pendaftars as $pendaftar) {
                    Notifikasi::create([
                        'pendaftar_id' => $pendaftar->id,
                        'user_id' => $pendaftar->user_id,
                        'tipe_notifikasi' => $request->tipe_notifikasi,
                        'judul' => $request->judul,
                        'pesan' => $request->pesan,
                    ]);
                    $count++;
                }
            }

            return back()->with('success', "Notifikasi dikirim ke $count penerima");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function markAsRead(Notifikasi $notifikasi)
    {
        if (!$notifikasi->read_at) {
            $notifikasi->update(['read_at' => now()]);
        }

        return back()->with('success', 'Notifikasi ditandai dibaca');
    }

    public function delete(Notifikasi $notifikasi)
    {
        $notifikasi->delete();
        return back()->with('success', 'Notifikasi dihapus');
    }

    public function deleteRead()
    {
        $count = Notifikasi::whereNotNull('read_at')->delete();
        return back()->with('success', "$count notifikasi dihapus");
    }
}
