@php
    $role = auth()->user()->role ?? '';
@endphp

<div class="bg-primary text-white w-full min-h-screen flex flex-col shadow-lg">
    <!-- Logo -->
    <div class="flex flex-col text-center items-center justify-center border-b border-white/20">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-auto w-[40%]">
        <div>Pengurus PPGT Klasis Makassar Timur</div>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-3 py-4 space-y-2 text-lg">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md transition
            {{ request()->routeIs('dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gauge"></i>
            Dashboard
        </a>
        <a href="{{ route('bidang') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md transition
            {{ request()->routeIs('bidang') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gauge"></i>
            Bidang
        </a>
        <a href="{{ route('pengurus') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md transition
            {{ request()->routeIs('pengurus') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gauge"></i>
            Pengurus
        </a>
        <a href="{{ route('presensi') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md transition
            {{ request()->routeIs('presensi') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gauge"></i>
            History Presensi
        </a>
    </nav>

    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}" class="p-3 mt-auto border-t border-white/20">
        @csrf
        <button type="submit"
            class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-md bg-red-500 text-white hover:bg-red-400 transition">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>
    </form>
</div>

<!-- Script Dropdown -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggles = document.querySelectorAll('.dropdown-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const menu = toggle.parentElement.querySelector('.dropdown-menu');
                const icon = toggle.querySelector('.dropdown-icon');
                menu.classList.toggle('hidden');
                icon.classList.toggle('fa-chevron-down');
                icon.classList.toggle('fa-chevron-up');
            });
        });
    });
</script>
