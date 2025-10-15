<x-guest-layout>
    <x-auth-card>
        
        <x-slot name="logo">
            <a href="/">
                <img class="w-20 h-20" src="{{ asset('img/logo.svg')}} " alt="Logo">
            </a>
        </x-slot>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <div class="container mt-5">
            <div class="jumbotron text-center p-5 bg-light rounded shadow">
                <img src="{{ asset('img/logo.svg') }}" alt="Logo" class="mb-4" style="width: 100px;">
                <h1 class="display-5 fw-bold mb-3">Selamat Datang di Sistem Pengaduan Masyarakat</h1>
                <p class="lead text-muted mb-4">
                    Silakan pilih jenis pengguna untuk melanjutkan ke halaman login.
                </p>

                <div class="d-flex justify-content-center gap-4 mt-4">
                    <!-- Tombol Login Petugas -->
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">
                        Login sebagai Petugas
                    </a>

                    <!-- Tombol Login Masyarakat -->
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow">
                        Login sebagai Masyarakat
                    </a>
                </div>
            </div>
        </div>
        
    </x-auth-card>
</x-guest-layout>