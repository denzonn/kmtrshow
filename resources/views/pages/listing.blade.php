@extends('layouts.app')

@section('title', 'Christmas Movie Night — Daftar Pemesanan')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-b from-[#4b0000] via-[#7b0000] to-[#b00000] py-10 px-4 flex flex-col items-center text-white">

        <nav
            class="relative z-10 w-full max-w-5xl bg-[#300000]/60 backdrop-blur-md rounded-xl border border-red-900 shadow-md mb-8 px-6 py-3 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-yellow-300">🎄 Daftar Pemesanan Kursi</h1>
            <span class="text-sm text-yellow-200">Christmas Movie Night</span>
        </nav>

        <div class="w-full max-w-5xl bg-[#2a0000]/70 rounded-xl border border-red-900 p-6 shadow-lg">
            <table class="w-full text-sm text-left">
                <thead class="text-yellow-300 border-b border-red-800">
                    <tr>
                        <th class="py-2 px-3">No</th>
                        <th class="py-2 px-3">Nama</th>
                        <th class="py-2 px-3">Kursi</th>
                        <th class="py-2 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $item)
                        <tr class="border-b border-red-900/50 hover:bg-red-900/20">
                            <td class="py-2 px-3">{{ $index + 1 }}</td>
                            <td class="py-2 px-3">{{ $item->nama }}</td>
                            <td class="py-2 px-3">
                                {{ is_array($item->kursi) ? implode(', ', $item->kursi) : '-' }}
                            </td>
                            <td class="py-2 px-3">
                                <form action="{{ route('listing.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-300">
                                Belum ada data pemesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
