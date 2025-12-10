@extends('layouts.app')

@section('title', 'Christmas Movie Night — Pemesanan Kursi')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-b from-[#4b0000] via-[#7b0000] to-[#b00000] py-10 px-4 flex flex-col items-center text-white relative overflow-hidden">

        <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black/30 to-transparent"></div>

        <nav
            class="relative z-10 w-full bg-[#300000]/60 backdrop-blur-md rounded-xl border border-red-900 shadow-md mb-8 px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-red-700 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold">🎄</div>
                <h1 class="text-lg font-semibold text-yellow-300">Christmas Movie Night</h1>
            </div>
            <span class="text-sm text-yellow-200">10 Des 2025 | 18:30 | Gedung Balla Tamalanrea</span>
        </nav>

        <div class="relative z-10 text-center mb-6">
            <h1 class="text-3xl font-bold text-yellow-300 drop-shadow-lg">Pilih Kursi Anda</h1>
        </div>

        <div class="w-full mb-6 relative z-10">
            <div class="h-3 bg-gradient-to-r from-yellow-400 via-yellow-200 to-yellow-400 rounded-full shadow"></div>
            <p class="text-center text-xs text-yellow-100 mt-1">LAYAR</p>
        </div>

        <div class="relative z-10 w-full mb-4 flex justify-center gap-3">
            <button id="btnLantai1" class="px-4 py-2 bg-yellow-500/10 border border-yellow-400 rounded text-yellow-200">
                Lantai 1
            </button>
            <button id="btnLantai2" class="px-4 py-2 bg-yellow-500/10 border border-yellow-400 rounded text-yellow-200">
                Lantai 2
            </button>
        </div>

        <div
            class="w-full bg-white/10 border border-yellow-600/40 rounded-xl shadow-lg p-6 flex flex-col items-center backdrop-blur-sm relative z-10">
            <div id="seat-container" class="w-full overflow-auto mb-4 scroll-smooth">
                <div id="seat-map" class="inline-block"></div>
            </div>

            <div class="flex justify-center gap-6 mt-2 text-xs sm:text-sm text-yellow-200">
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 bg-slate-200 rounded"></div> Tersedia
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 bg-yellow-500 rounded"></div> Dipilih
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 bg-rose-500 rounded"></div> Terisi
                </div>
            </div>
        </div>

        <div
            class="relative z-10 mt-8 w-full max-w-3xl bg-white/10 border border-yellow-600/30 rounded-xl shadow p-5 backdrop-blur-sm">
            <h2 class="text-lg font-semibold text-yellow-300 mb-3">Konfirmasi Pemesanan</h2>
            <form id="booking-form" class="flex flex-col gap-4">
                <div>
                    <label for="nama" class="block text-sm font-medium text-yellow-100 mb-1">
                        Nama Pemesan
                    </label>
                    <input type="text" id="nama" required placeholder="Masukkan nama lengkap"
                        class="w-full border border-yellow-400/40 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none text-sm text-black">
                </div>

                <div class="text-yellow-100 text-sm">
                    Kursi dipilih:
                    <span id="selected-seats" class="font-semibold text-yellow-300">-</span>
                </div>
                <div class="text-yellow-100 text-sm mt-1">
                    Total kursi dipilih:
                    <span id="selected-count" class="font-semibold text-yellow-300">0</span>
                </div>


                <button id="btn-book"
                    class="bg-gradient-to-r from-yellow-500 to-red-600 hover:from-yellow-400 hover:to-red-500 text-white font-medium rounded-lg px-5 py-2 transition disabled:bg-slate-400 disabled:cursor-not-allowed"
                    disabled>
                    🎟️ Pesan Sekarang
                </button>
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        function isOccupied(label) {
            return occupiedSeats.includes(label);
        }

        const occupiedSeats = @json($occupiedSeats);

        const layoutLantai1 = {
            rows: [{
                    label: "Row Front",
                    blocks: [{
                            code: "A",
                            w: 5,
                            h: 9
                        },
                        {
                            code: "B",
                            w: 5,
                            h: 11
                        },
                        {
                            code: "C",
                            w: 5,
                            h: 11
                        },
                        {
                            code: "D",
                            w: 5,
                            h: 11
                        },
                        {
                            code: "E",
                            w: 5,
                            h: 11
                        },
                        {
                            code: "F",
                            w: 5,
                            h: 9
                        }
                    ]
                },
                {
                    label: "Row Back",
                    blocks: [{
                            code: "G",
                            patterned: [7, 6, 5, 4, 3]
                        },
                        {
                            code: "H",
                            w: 6,
                            h: 5
                        },
                        {
                            code: "H2",
                            w: 5,
                            h: 2
                        },
                        {
                            code: "I2",
                            w: 5,
                            h: 2
                        },
                        {
                            code: "I",
                            w: 6,
                            h: 5
                        },
                        {
                            code: "J",
                            patterned: [7, 6, 5, 4, 3]
                        }
                    ]
                }
            ]
        };

        const layoutLantai2 = {
            rows: [{
                    label: "Main Upper Row",
                    blocks: [{
                            code: "K",
                            w: 5,
                            h: 4
                        },

                        // L = 6x3 + 1 baris tambahan 3 kursi
                        {
                            code: "L",
                            w: 6,
                            h: 4
                        },

                        {
                            code: "M",
                            w: 6,
                            h: 2
                        },
                        {
                            code: "N",
                            w: 15,
                            h: 2
                        },
                        {
                            code: "P",
                            w: 6,
                            h: 3
                        },
                        {
                            code: "R",
                            w: 6,
                            h: 3
                        },
                        {
                            code: "S",
                            w: 15,
                            h: 2
                        },
                        {
                            code: "U",
                            w: 6,
                            h: 2
                        },

                        // V = 6x3 + 1 baris tambahan 3 kursi
                        {
                            code: "V",
                            w: 6,
                            h: 4
                        },

                        {
                            code: "W",
                            w: 5,
                            h: 4
                        }
                    ]
                },
                {
                    label: "Back Row",
                    blocks: [{
                            code: "O",
                            patterned: [13, 13, 13, 13, 7]
                        },

                        {
                            code: "Q",
                            w: 10,
                            h: 4
                        },

                        // T = 13x4 + extra 1 kursi
                        {
                            code: "T",
                            patterned: [13, 13, 13, 13, 7]
                        }
                    ]
                }
            ]
        };

        function renderSeatMap(data) {
            let html = "";
            let seatCounter = {}; // untuk menyimpan nomor berlanjut per grup block

            data.rows.forEach((row, rowIndex) => {
                const rowClass = rowIndex === 0 ?
                    "flex gap-8 justify-center items-start" :
                    "flex gap-8 justify-center items-start mt-7";

                html += `<div class="${rowClass}">`;

                row.blocks.forEach(block => {

                    // Tentukan group (contoh: H, H2 → group H)
                    let group = block.code.replace(/[0-9]/g, "");

                    // Jika belum ada counter grup, set 1
                    if (!seatCounter[group]) seatCounter[group] = 1;

                    html += `
            <div class="text-center origin-center transition-transform duration-200 ease-in-out">
                <div class="text-[0.9rem] font-bold mb-1">${group}</div>
            `;

                    // Jika patterned
                    if (block.patterned) {
                        block.patterned.forEach((count, idx) => {
                            html += `<div class="flex justify-center mb-1">`;

                            for (let i = 1; i <= count; i++) {
                                let id = `${group}${idx + 1}-${i}`;

                                html += `
                        <div class="w-[45px] h-[45px]
    inline-flex items-center justify-center rounded-md
    text-base font-semibold select-none
    bg-slate-200 hover:bg-yellow-500
    text-black border-none mx-0.5 transition"
    data-seat="${id}"
data-label="${group}${seatCounter[group]}"
>

                            ${seatCounter[group]}
                        </div>`;

                                seatCounter[group]++; // lanjutkan nomor grup
                            }
                            html += `</div>`;
                        });

                    } else {
                        // Jika block biasa (w × h)
                        for (let r = 1; r <= block.h; r++) {
                            html += `<div class="flex justify-center mb-1">`;

                            for (let c = 1; c <= block.w; c++) {
                                let id = `${group}${r}-${c}`;

                                html += `
                        <div class="w-[45px] h-[45px]
    inline-flex items-center justify-center rounded-md
    text-base font-semibold select-none
    bg-slate-200 hover:bg-yellow-500
    text-black border-none mx-0.5 transition"
    data-seat="${id}"
data-label="${group}${seatCounter[group]}"
>

                            ${seatCounter[group]}
                        </div>`;

                                seatCounter[group]++; // lanjut nomor grup
                            }

                            html += `</div>`;
                        }
                    }

                    html += `</div>`;
                });

                html += `</div>`;
            });

            document.getElementById("seat-map").innerHTML = html;
        }


        let selectedSeats = [];

        function activateSeatClicks() {
            document.querySelectorAll("[data-seat]").forEach(box => {
                box.onclick = () => {
                    let seatId = box.dataset.seat;
                    let seatLabel = box.dataset.label;

                    // ✅ CEK JIKA SUDAH TERISI
                    if (isOccupied(seatLabel)) {
                        Swal.fire({
                            icon: "info",
                            title: "Kursi Tidak Tersedia",
                            text: `Kursi ${seatLabel} sudah dipesan. Silakan pilih kursi lain.`,
                        });
                        return;
                    }

                    // cek apakah sudah dipilih
                    let exists = selectedSeats.find(s => s.id === seatId);

                    if (exists) {
                        // hapus dari list
                        selectedSeats = selectedSeats.filter(s => s.id !== seatId);
                        box.classList.remove("bg-yellow-500");
                        box.classList.add("bg-slate-200");
                    } else {
                        fetch("{{ route('kursi.lock') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({
                                    kursi: seatLabel
                                })
                            })
                            .then(res => res.json())
                            .then(res => {

                                if (res.status !== 'locked') {
                                    Swal.fire({
                                        icon: "warning",
                                        title: "Tidak Bisa Dipilih",
                                        text: res.message || "Kursi sedang dipilih orang lain"
                                    });
                                    return;
                                }

                                // ✅ LOCK BERHASIL → BARU MASUKKAN KE SELECTED
                                selectedSeats.push({
                                    id: seatId,
                                    label: seatLabel
                                });

                                box.classList.remove("bg-slate-200");
                                box.classList.add("bg-yellow-500");

                                document.getElementById("selected-seats").innerText =
                                    selectedSeats.map(s => s.label).join(", ");

                                document.getElementById("selected-count").innerText =
                                    selectedSeats.length;

                                document.getElementById("btn-book").disabled = false;
                            });
                    }

                    document.getElementById("selected-seats").innerText =
                        selectedSeats.length ?
                        selectedSeats.map(s => s.label).join(", ") :
                        "-";

                    document.getElementById("selected-count").innerText =
                        selectedSeats.length;

                    document.getElementById("btn-book").disabled =
                        selectedSeats.length === 0;
                };
            });
        }

        renderSeatMap(layoutLantai1);
        activateSeatClicks();
        markOccupiedSeats();

        document.getElementById("btnLantai1").addEventListener("click", () => {
            renderSeatMap(layoutLantai1);
            activateSeatClicks();
            markOccupiedSeats();
            restoreSelectedSeatStyles();
        });

        document.getElementById("btnLantai2").addEventListener("click", () => {
            renderSeatMap(layoutLantai2);
            activateSeatClicks();
            markOccupiedSeats();
            restoreSelectedSeatStyles();

            const sc = document.getElementById("seat-container");
            setTimeout(() => {
                sc.scrollLeft = (sc.scrollWidth - sc.clientWidth) / 2;
            }, 50);
        });

        function restoreSelectedSeatStyles() {
            selectedSeats.forEach(s => {
                let box = document.querySelector(`[data-seat="${s.id}"]`);
                if (box) {
                    box.classList.remove("bg-slate-200");
                    box.classList.add("bg-yellow-500");
                }
            });
        }

        document.getElementById("booking-form").addEventListener("submit", async function(e) {
            e.preventDefault();

            let nama = document.getElementById("nama").value;

            if (!selectedSeats.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Belum ada kursi dipilih",
                    text: "Silakan pilih kursi terlebih dahulu.",
                });
                return;
            }

            // === KONFIRMASI SWEETALERT ===
            const confirm = await Swal.fire({
                title: "Konfirmasi Pemesanan",
                html: `
            <div class='text-left text-lg'>
                <b>Nama:</b> ${nama} <br>
                <b>Kursi:</b> ${selectedSeats.map(s => s.label).join(", ")} <br>
                <b>Total Kursi:</b> ${selectedSeats.length}
            </div>
        `,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, Pesan",
                cancelButtonText: "Batal",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6"
            });

            if (!confirm.isConfirmed) return;



            // === PROSES SIMPAN ===
            fetch("{{ route('pemesanan.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        nama: nama,
                        kursi: selectedSeats.map(s => s.label)
                    })
                })
                .then(async res => {
                    let text = await res.text();
                    console.log("RAW RESPONSE:", text);

                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error("JSON PARSE ERROR:", text);

                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Terjadi kesalahan pada server. Periksa console."
                        });

                        throw e;
                    }
                })
                .then(res => {

                    if (res.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil Dipesan!",
                            text: "Pemesanan kursi berhasil.",
                            confirmButtonColor: "#28a745"
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal Memesan",
                            text: res.message || "Tidak dapat memproses pemesanan."
                        });
                    }

                })
                .catch(err => {
                    console.error("FINAL ERROR:", err);
                    Swal.fire({
                        icon: "error",
                        title: "Kesalahan",
                        text: "Terjadi kesalahan tak terduga."
                    });
                });
        });

        function markOccupiedSeats() {
            occupiedSeats.forEach(seat => {
                let box = document.querySelector(`[data-label="${seat}"]`);
                if (box) {
                    box.classList.remove(
                        "bg-slate-200",
                        "hover:bg-yellow-500",
                        "bg-yellow-500"
                    );
                    box.classList.add("bg-rose-500", "text-white");
                    box.style.cursor = "not-allowed";
                    box.style.pointerEvents = "none"; // ✅ PASTI GA BISA KLIK
                }
            });
        }
    </script>
@endpush
