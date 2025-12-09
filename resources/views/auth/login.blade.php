@extends('layouts.app')

@section('title', 'Login Admin — BioskopKu')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-100 via-white to-sky-50 p-6">
        <div class="relative w-full max-w-md">
            <!-- background blur decoration -->
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-sky-200 rounded-full blur-3xl opacity-40"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-sky-100 rounded-full blur-3xl opacity-40"></div>

            <!-- card -->
            <div class="relative bg-white/80 backdrop-blur-sm rounded-xl shadow-lg p-8">
                <div class="text-center mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto w-16 h-16 mb-3">
                    <h1 class="text-2xl font-semibold text-slate-800">Login Administrator</h1>
                    <p class="text-sm text-slate-500">Panel Manajemen KMTr Show</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" id="email" required autofocus
                            class="w-full mt-1 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:ring-2 focus:ring-sky-200 focus:border-sky-400 outline-none"
                            placeholder="admin@bioskopku.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                        <input type="password" name="password" id="password" required
                            class="w-full mt-1 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:ring-2 focus:ring-sky-200 focus:border-sky-400 outline-none"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- remember -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="remember"
                                class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            <span class="text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <!-- button -->
                    <div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-sky-600 text-white font-semibold px-4 py-2.5 hover:bg-sky-700 transition shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                            Masuk
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center text-xs text-slate-400">
                    © {{ date('Y') }} KMTR Show • Panel Admin
                </div>
            </div>
        </div>
    </div>
@endsection
