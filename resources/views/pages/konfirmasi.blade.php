@extends('layouts.app')

@section('title', 'Konfirmasi Tiket — Christmas Movie Night')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-b from-[#4b0000] via-[#7b0000] to-[#b00000] flex flex-col items-center justify-center text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('/images/christmas-bg.png')] bg-cover bg-center">
        </div>

        <div
            class="relative z-10 max-w-lg w-full bg-white/10 border border-yellow-600/30 rounded-2xl shadow-lg p-8 text-center backdrop-blur-sm">
            <div class="text-5xl mb-4">🎄</div>

            @if ($status === 'success')
                <h1 class="text-2xl font-bold text-yellow-300 mb-2">Konfirmasi Berhasil!</h1>
                <p class="text-yellow-100 mb-4">{{ $message }}</p>
                <div class="mt-6">
                    <a href="{{ url('/tiket/cek?data=' . urlencode($encryptedData)) }}"
                        class="inline-block bg-gradient-to-r from-yellow-500 to-red-600 hover:from-yellow-400 hover:to-red-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                        🎫 Cek Tiket Anda
                    </a>
                </div>
            @elseif ($status === 'expired')
                <h1 class="text-2xl font-bold text-red-400 mb-2">Waktu Habis 😢</h1>
                <p class="text-yellow-100 mb-4">{{ $message }}</p>
                <a href="{{ route('home') }}"
                    class="inline-block bg-red-600 hover:bg-red-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                    🔁 Pesan Ulang
                </a>
            @else
                <h1 class="text-2xl font-bold text-red-400 mb-2">Token Tidak Valid</h1>
                <p class="text-yellow-100 mb-4">Token konfirmasi tidak ditemukan atau sudah digunakan.</p>
                <a href="{{ route('home') }}"
                    class="inline-block bg-red-600 hover:bg-red-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                    ⬅️ Kembali
                </a>
            @endif
        </div>
    </div>
@endsection
