<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            <div class="overflow-hidden rounded-t-md bg-gradient-to-b from-[#003A8F] to-[#002766] shadow-md">
                <div class="p-4">
                    <div class="flex items-center justify-between">
                        <div class="ml-6">
                            <h1 class="mb-2 text-xl font-bold text-white">
                                Halo, {{ Auth::user()->name }}!
                            </h1>
                            <p class="text-xs text-blue-100">
                                Selamat datang di Sistem Pengajuan Keuangan
                            </p>
                        </div>
                        <div class="mb-2 flex items-center rounded-lg p-2">
                            {{-- <div class="flex items-center gap-4 rounded-md text-sm font-semibold">
                                <div class="w-52 text-xs text-white">Silahkan isi data yang diperlukan untuk
                                    membuat pengajuan</div>
                            </div> --}}
                            <a href="{{ route('submit.create') }}"
                                class="flex flex-col items-center gap-2 rounded-lg bg-blue-900 p-4 text-sm font-bold text-white shadow-md transition-all duration-300 hover:-translate-y-1 hover:bg-blue-800">
                                <svg class="fill-current text-white" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                    width="50" height="50" viewBox="0 0 24 24">
                                    <path
                                        d="M14,2H6C4.9,2,4,2.9,4,4v16c0,1.1,0.9,2,2,2h12c1.1,0,2-0.9,2-2V8L14,2z M16,18H8v-2h8V18z M16,14H8v-2h8V14z M13,9V3.5 L18.5,9H13z">
                                    </path>
                                </svg>
                                Buat Pengajuan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            <div class="space-y-4 rounded-b-md border border-gray-200 bg-white p-4 shadow-md">

                {{-- ================= HERO SECTION ================= --}}

                {{-- ================= STATISTIK CARDS ================= --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">

                    {{-- Total Pengajuan --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-sm text-gray-500">Total Pengajuan</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $all_submit ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-blue-100 p-4">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Belum Lengkap --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-sm text-gray-500">Dikembalikan</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ $belum_lengkap ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-yellow-100 p-4">
                                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Belum Diverifikasi --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-sm text-gray-500">Belum Diverifikasi</p>
                                <p class="text-3xl font-bold text-red-600">{{ $belum_diverifikasi ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-red-100 p-4">
                                <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Selesai --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-sm text-gray-500">Selesai</p>
                                <p class="text-3xl font-bold text-green-600">{{ $selesai ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-green-100 p-4">
                                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ================= QUICK ACTIONS ================= --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                    <div class="mb-6 flex items-center gap-3 border-b border-gray-200 pb-4">
                        <div class="rounded-lg bg-purple-100 p-2">
                            <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Aksi Cepat</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        {{-- Buat Pengajuan Baru --}}
                        <a href="{{ route('submit.create') }}"
                            class="flex items-center gap-4 rounded-lg border border-blue-200 bg-gradient-to-br from-blue-50 to-blue-100/50 p-5 transition-all hover:shadow-md">
                            <div class="rounded-lg bg-blue-500 p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Buat Pengajuan</p>
                                <p class="text-xs text-gray-600">Ajukan keuangan baru</p>
                            </div>
                        </a>

                        {{-- Lihat Semua Pengajuan --}}
                        <a href="{{ route('user.monitoring') }}"
                            class="flex items-center gap-4 rounded-lg border border-purple-200 bg-gradient-to-br from-purple-50 to-purple-100/50 p-5 transition-all hover:shadow-md">
                            <div class="rounded-lg bg-purple-500 p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Lihat Pengajuan</p>
                                <p class="text-xs text-gray-600">Kelola pengajuan Anda</p>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- ================= PENGAJUAN TERBARU ================= --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
                    <div class="mb-6 flex items-center justify-between border-b border-gray-200 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="rounded-lg bg-indigo-100 p-2">
                                <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Pengajuan Terbaru</h3>
                        </div>
                        <a href="{{ route('user.monitoring') }}"
                            class="text-sm font-medium text-blue-600 hover:text-blue-700">
                            Lihat Semua →
                        </a>
                    </div>

                    @forelse ($submission_new ?? [] as $submit)
                        <div
                            class="mb-3 flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4 transition last:mb-0 hover:shadow-sm">
                            <div class="flex flex-1 items-center gap-4">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 text-sm font-bold text-white">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-gray-800">
                                        {{ $submit->budget_submission_name }}
                                    </p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-xs text-gray-500">
                                            {{ $submit->created_at->diffForHumans() }}
                                        </span>
                                        @if ($submit->verification_status)
                                            <span
                                                class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">
                                                diverifikasi
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">
                                                Belum diverifikasi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('submit.show', $submit->id) }}"
                                class="ml-4 flex-shrink-0 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white">
                                Detail
                            </a>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <div
                                class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gray-200">
                                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-3-3v6m-2 10h4a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <p class="mb-4 text-sm text-gray-500">Belum ada pengajuan</p>
                            <a href="{{ route('pengajuan.index') }}"
                                class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Pengajuan Pertama
                            </a>
                        </div>
                    @endforelse

                    {{ $submission_new->links() }}
                </div>

                {{-- ================= INFO & BANTUAN ================= --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Tips --}}
                    <div
                        class="rounded-xl border border-green-200 bg-gradient-to-br from-green-50 to-emerald-100/50 p-6 shadow-md">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-lg bg-green-500 p-2">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-800">Tips Pengajuan</h4>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-green-600">✓</span>
                                <span>Pastikan dokumen lengkap sebelum mengajukan</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-green-600">✓</span>
                                <span>Gunakan format PDF untuk file pengajuan</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-green-600">✓</span>
                                <span>Periksa status pengajuan secara berkala</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Status Info --}}
                    <div
                        class="rounded-xl border border-blue-200 bg-gradient-to-br from-blue-50 to-indigo-100/50 p-6 shadow-md">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-lg bg-blue-500 p-2">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-800">Tentang Status</h4>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span
                                    class="rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-700">Belum
                                    Lengkap</span>
                                <span>Dokumen perlu dilengkapi</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span
                                    class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Belum
                                    Diverifikasi</span>
                                <span>Menunggu verifikasi</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span
                                    class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Selesai</span>
                                <span>Pengajuan telah selesai</span>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
