<?php

namespace App\Http\Controllers;

use App\Models\KursiLock;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        $occupied = Pemesanan::pluck('kursi')->flatten()->unique()->values();

        return view('pages.beranda', [
            'occupiedSeats' => $occupied,
        ]);
    }

    public function lockSeat(Request $request)
    {
        $request->validate([
            'kursi' => 'required|string'
        ]);

        // hapus lock expired
        KursiLock::where('expired_at', '<', now())->delete();

        // cek sudah terpesan
        $sudahDipesan = Pemesanan::whereJsonContains('kursi', $request->kursi)->exists();
        if ($sudahDipesan) {
            return response()->json([
                'status' => 'occupied',
                'message' => 'Kursi ini sudah dipesan'
            ], 409);
        }

        try {
            KursiLock::create([
                'kode_kursi' => $request->kursi,
                'session_id' => session()->getId(),
                'expired_at' => now()->addMinutes(3)
            ]);

            return response()->json(['status' => 'locked']);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'locked_by_other',
                'message' => 'Kursi sedang dipilih orang lain'
            ], 409);
        }
    }

    /* ===============================
       STATUS KURSI (POLLING)
    =================================*/
    public function seatStatus()
    {
        KursiLock::where('expired_at', '<', now())->delete();

        return response()->json([
            'locked' => KursiLock::pluck('kode_kursi'),
            'occupied' => Pemesanan::pluck('kursi')->flatten()
        ]);
    }

    /* ===============================
       SIMPAN PEMESANAN
    =================================*/
    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|unique:pemesanan,nama',
            'kursi' => 'required|array|min:1'
        ], [
            'nama.unique'   => 'Nama sudah digunakan, silakan pakai nama lain.',
            'kursi.min'    => 'Pilih minimal satu kursi.'
        ]);

        try {
            DB::beginTransaction();

            // 🔒 HAPUS LOCK KADALUARSA DULU
            KursiLock::where('expired_at', '<', now())->delete();

            // 🚨 CEK ULANG: APAKAH ADA KURSI SUDAH TERPESAN?
            $alreadyTaken = Pemesanan::where(function ($q) use ($request) {
                foreach ($request->kursi as $kursi) {
                    $q->orWhereJsonContains('kursi', $kursi);
                }
            })->exists();

            if ($alreadyTaken) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Salah satu kursi sudah dipesan orang lain. Silakan pilih kursi lain.'
                ], 409);
            }

            // ✅ SIMPAN PEMESANAN
            Pemesanan::create([
                'nama'   => $request->nama,
                'kursi'  => $request->kursi,
                'status' => 'completed'
            ]);

            // ✅ HAPUS LOCK MILIK SESSION INI SAJA
            KursiLock::where('session_id', session()->getId())->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil memesan kursi.'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            \Log::error('Gagal simpan pemesanan', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ], 500);
        }
    }

    public function list()
    {
        $data = Pemesanan::all();

        return view('pages.list', compact('data'));
    }

    public function listing()
    {
        $data = Pemesanan::all();

        return view('pages.listing', compact('data'));
    }

    public function listingDestroy($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->delete();

        return redirect()
            ->route('list')
            ->with('toast_success', 'Pemesanan berhasil dihapus.');
    }
}
