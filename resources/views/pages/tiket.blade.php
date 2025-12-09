@extends('layouts.app')

@section('title', '🎄 Christmas Movie Night 2025 — Tiket Anda')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-b from-[#4b0000] via-[#7b0000] to-[#b00000] flex items-center justify-center py-10 px-4 text-white relative overflow-hidden">

        <!-- Background dekoratif utama -->
        <div class="absolute inset-0 opacity-10 bg-[url('/images/christmas-bg.png')] bg-cover bg-center"></div>

        <!-- Tiket card -->
        <div
            class="relative bg-white/10 border border-yellow-600/40 backdrop-blur-md shadow-2xl rounded-2xl p-8 w-full max-w-lg text-center overflow-hidden">

            <!-- Dekorasi atas -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-red-500 to-yellow-400"></div>

            <!-- Ornamen popcorn (belakang isi) -->
            <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none z-0">
                <img src="{{ asset('images/popcorn.png') }}" alt="Popcorn Background" class="w-96 object-contain">
            </div>

            <!-- Isi tiket -->
            <div class="relative z-10">
                <h2 class="text-2xl font-bold mb-3 text-yellow-300 drop-shadow-md tracking-wide">
                    🎬 Christmas Movie Night 2025
                </h2>
                <p class="text-yellow-100 text-sm mb-1 font-medium">By PPGT Klasis Makassar Timur</p>
                <p class="text-xs text-yellow-200 italic mb-4">
                    "Allah Hadir untuk Menyelamatkan Keluarga" — Matius 1:1–24
                </p>

                <!-- Info tiket -->
                <div class="bg-white/10 border border-yellow-600/30 rounded-xl px-5 py-4 mb-5 text-left text-yellow-100">
                    <p class="text-sm"><span class="font-semibold text-yellow-300">📧 Email:</span> {{ $pemesanan->email }}
                    </p>
                    <p class="text-sm"><span class="font-semibold text-yellow-300">🎟️ Kursi:</span>
                        {{ implode(', ', $pemesanan->kursi) }}</p>
                    <p class="text-sm">
                        <span class="font-semibold text-yellow-300">🔖 Status:</span>
                        <span
                            class="{{ $pemesanan->status === 'confirmed' ? 'text-emerald-400' : 'text-rose-400' }} font-semibold">
                            {{ strtoupper($pemesanan->status) }}
                        </span>
                    </p>
                </div>

                <!-- QR Code -->
                <div class="flex flex-col items-center">
                    <div class="bg-white p-3 rounded-xl shadow-inner mb-3">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($pemesanan->qr_code) }}"
                            alt="QR Tiket" class="rounded-lg shadow-md">
                    </div>
                    <p class="text-xs text-yellow-200 italic">Tunjukkan QR ini kepada petugas saat masuk 🎁</p>
                </div>

                <!-- Dekorasi bawah -->
                <div class="mt-6 border-t border-yellow-600/30 pt-3 text-yellow-300 text-sm">
                    <p>📍 Gedung Balla Tamalanrea — Makassar</p>
                    <p>🕕 10 Desember 2025 | 18:30 WITA</p>
                </div>
            </div>

            <!-- Strip bawah -->
            <div class="absolute bottom-0 left-0 w-full h-3 bg-gradient-to-r from-red-500 via-yellow-500 to-red-500"></div>
        </div>
    </div>
@endsection
