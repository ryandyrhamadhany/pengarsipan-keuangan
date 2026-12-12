<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            <div class="overflow-hidden rounded-t-md bg-gradient-to-b from-[#003A8F] to-[#002766] shadow-md">
                <div class="flex items-center justify-between p-4">
                    <div class="ml-6">
                        <h1 class="mb-2 text-xl font-bold text-white">
                            Halo, {{ Auth::user()->name }}!
                        </h1>
                        <p class="text-xs text-blue-100">
                            Selamat datang di Sistem Pengajuan Keuangan
                        </p>
                    </div>
                    <div class="mb-2 flex items-center rounded-lg p-2">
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


        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            <div class="space-y-4 rounded-b-md border border-gray-200 bg-white p-4 shadow-md">

                {{-- ================= STATISTIK CARDS ================= --}}
                <div class="grid grid-cols-4 gap-4">

                    {{-- Total Pengajuan --}}
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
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
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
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
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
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
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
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

                {{-- main konten --}}
                <div class="flex gap-4">
                    <div class="w-[60%] rounded-md border border-gray-200 p-4">
                        <div class="mb-4 text-lg font-bold">
                            Pengajuan
                            <span
                                class="ml-2 inline-flex items-center rounded-md bg-orange-100 px-2 py-1 text-xs font-medium text-orange-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg>
                                Dikembalikan
                            </span>
                        </div>
                        @forelse ($return_submit_item as $index => $submit)
                            <a href="{{ route('submit.show', $submit->id) }}"
                                class="mt-2 inline-block w-full rounded-t-md border border-gray-200 p-4 hover:bg-gray-100">
                                <div class="flex items-center justify-between">
                                    <div class="truncate text-base font-semibold">
                                        {{ $submit->budget_submission_name }}
                                    </div>
                                    <div class="rounded-md bg-yellow-500 p-2 text-white">
                                        Perbaiki
                                    </div>
                                </div>
                            </a>

                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse text-left text-sm">
                                    <thead
                                        class="border-b border-l border-r border-gray-200 bg-gray-100 font-semibold text-gray-700">
                                        <tr>
                                            <th class="px-4 py-3">Syarat Belum Terpenuhi</th>
                                            <th class="w-44 px-4 py-3 text-center text-red-500">Dokumen Tidak Ada</th>
                                            <th class="w-44 px-4 py-3 text-center text-gray-600">Tanda Tangan Belum</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-b border-l border-r border-gray-200">
                                        @forelse ($invalidRuleValue[$index] as $item)
                                            <tr class="">
                                                <td class="px-4 py-2 text-xs text-gray-700">
                                                    {{ $item[0] }}
                                                </td>
                                                <td class="px-4 py-2 text-center">
                                                    @if (($item[1][0] ?? null) === 'Y')
                                                        <span
                                                            class="inline-block h-4 w-4 rounded-full border-2 border-white bg-red-600"></span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2 text-center">
                                                    @if (($item[1][1] ?? null) === 'Y')
                                                        <span
                                                            class="inline-block h-4 w-4 rounded-full border-2 border-white bg-gray-600"></span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                                    Tidak ada syarat yang bermasalah.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @empty
                            <div class="p-4 text-lg font-semibold text-gray-700">
                                Tidak ada pengajuan yang dikembalikan
                            </div>
                        @endforelse
                        <div>
                            {{ $return_submit_item->links() }}
                        </div>
                        {{-- ================= PENGAJUAN TERBARU ================= --}}
                        <div class="mt-8">
                            <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-4">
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
                                <a href="{{ route('submit.index') }}"
                                    class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                    Lihat Semua →
                                </a>
                            </div>

                            @forelse ($submission_new ?? [] as $submit)
                                <a href="{{ route('submit.show', $submit->id) }}"
                                    class="mb-2 flex items-center justify-between rounded-lg border border-gray-200 p-4 transition hover:-translate-y-1">
                                    <div class="flex flex-1 items-center gap-4">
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
                                    <div
                                        class="ml-4 flex-shrink-0 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white">
                                        Detail
                                    </div>
                                </a>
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
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Buat Pengajuan Pertama
                                    </a>
                                </div>
                            @endforelse

                            {{ $submission_new->links() }}
                        </div>
                    </div>
                    <div class="w-[40%]">
                        {{-- Kartu Penggunaan Dana --}}
                        <div class="mb-6 space-y-2 rounded-md border border-gray-200 p-4">
                            <div class="text-lg font-semibold text-gray-700">
                                Penggunaan Dana Anda
                            </div>
                            <div class="text-2xl font-semibold text-green-700">
                                Rp. {{ $TotalSpentBudget }}
                            </div>
                            <div class="text-xs text-gray-500">
                                Berdasarkan Nilai dari Pengajuan yang sudah diverifikasi tahun ini
                            </div>
                        </div>

                        {{-- Bagian Report --}}
                        <div class="mb-2 text-lg font-semibold text-gray-700">
                            Report
                        </div>

                        <div class="space-y-3">
                            {{-- Card 1 --}}
                            <a href="{{ route('report.submiter.all') }}"
                                class="group block rounded-md border border-blue-200 bg-white p-4 transition-all hover:border-blue-400 hover:shadow-sm">
                                <div class="flex items-start space-x-4">
                                    <div class="min-w-0 flex-1">
                                        <h4
                                            class="font-semibold text-blue-700 transition-colors group-hover:text-blue-600">
                                            Laporan Semua Pengajuan
                                        </h4>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Buat laporan dari semua pengajuan yang telah Anda buat
                                        </p>
                                    </div>
                                </div>
                            </a>

                            {{-- Card 2 --}}
                            <a href="{{ route('report.submiter.nominal') }}"
                                class="group block rounded-md border border-green-200 bg-white p-4 transition-all hover:border-green-400 hover:shadow-sm">
                                <div class="flex items-start space-x-4">
                                    <div class="min-w-0 flex-1">
                                        <h4
                                            class="font-semibold text-green-700 transition-colors group-hover:text-green-600">
                                            Laporan Total Biaya
                                        </h4>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Buat laporan penggunaan biaya dari semua pengajuan anda yang disetujui
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Tips --}}
                        <div class="rounded-md border border-green-200 p-4 mt-6">
                            <div class="mb-4 flex items-center gap-3">
                                <h4 class="font-semibold text-green-700">Tips Pengajuan</h4>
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
                        <div class="space-y-1 rounded-md border border-gray-200 p-4 mt-6">
                            <div class="mb-4 font-bold text-gray-700">
                                Tentang Status Pengajuan
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    Diverifikasi
                                </span>
                                <p class="text-xs text-gray-500">pengajuan sudah diverifikasi sesuai persyaratan
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Belum Diverifikasi
                                </span>
                                <p class="text-xs text-gray-500">pengajuan belum diverifikasi atau perlu perbaikan
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Lengkap
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan lengkap sesuai persyaratan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    Belum Lengkap
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan belum lengkap sesuai persyaratan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Belum Diperiksa
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan belum diperiksa oleh verifikator</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Selesai
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan selesai melalui proses administrasi</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <circle cx="10" cy="10" r="3" />
                                    </svg>
                                    Proses
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan dalam proses verifikasi</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-orange-100 px-2 py-1 text-xs font-medium text-orange-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                    </svg>
                                    Dikembalikan
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan dikembalikan perlu perbaikan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                    Diarsipkan
                                </span>
                                <p class="text-xs text-gray-500"> pengajuan diarsipkan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                    Belum Diarsipkan
                                </div>
                                <p class="text-xs text-gray-500"> pengajuan belum diarsipkan</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= QUICK ACTIONS ================= --}}
                {{-- <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-md">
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
                        Buat Pengajuan Baru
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

                        Lihat Semua Pengajuan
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
                </div> --}}

                {{-- ================= INFO & BANTUAN ================= --}}
                {{-- <div class="grid grid-cols-2 gap-4">

                    Tips
                    <div class="rounded-md border border-green-200 p-4">
                        <div class="mb-4 flex items-center gap-3">
                            <h4 class="font-semibold text-green-700">Tips Pengajuan</h4>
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

                    Status Info
                    <div class="space-y-1 rounded-md border border-gray-200 p-4">
                        <div class="mb-4 font-bold text-gray-700">
                            Tentang Status Pengajuan
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Diverifikasi
                            </span>
                            <p class="text-xs text-gray-500">pengajuan sudah diverifikasi sesuai persyaratan
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Belum Diverifikasi
                            </span>
                            <p class="text-xs text-gray-500">pengajuan belum diverifikasi atau perlu perbaikan
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Lengkap
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan lengkap sesuai persyaratan</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Belum Lengkap
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan belum lengkap sesuai persyaratan</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Belum Diperiksa
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan belum diperiksa oleh verifikator</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Selesai
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan selesai melalui proses administrasi</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                    <circle cx="10" cy="10" r="3" />
                                </svg>
                                Proses
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan dalam proses verifikasi</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-orange-100 px-2 py-1 text-xs font-medium text-orange-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg>
                                Dikembalikan
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan dikembalikan perlu perbaikan</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                Diarsipkan
                            </span>
                            <p class="text-xs text-gray-500"> pengajuan diarsipkan</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                Belum Diarsipkan
                            </div>
                            <p class="text-xs text-gray-500"> pengajuan belum diarsipkan</p>
                        </div>
                    </div>

                </div> --}}

            </div>
        </div>
    </div>
</x-app-layout>
