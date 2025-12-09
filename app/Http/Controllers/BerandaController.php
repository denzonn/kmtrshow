<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;

class BerandaController extends Controller
{
    public function index()
    {
        $occupied = Pemesanan::pluck('kursi')->flatten()->unique()->values();

        return view('pages.beranda', [
            'occupiedSeats' => $occupied,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|unique:pemesanan,nama',
                'kursi' => 'required|array|min:1'
            ], [
                'nama.required' => 'Nama wajib diisi.',
                'nama.unique'   => 'Nama ini sudah terdaftar, silakan gunakan nama lain.',
                'kursi.required' => 'Pilih minimal satu kursi.',
                'kursi.min' => 'Pilih minimal satu kursi.'
            ]);

            Pemesanan::create([
                'nama'  => $request->nama,
                'kursi' => $request->kursi
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil memesan kursi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
