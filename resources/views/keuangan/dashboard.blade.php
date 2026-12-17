<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Dashboard Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            {{-- ================= HERO SECTION ================= --}}
            <div class="overflow-hidden rounded-t-md bg-gradient-to-b from-[#003A8F] to-[#002766] shadow-md">
                <div class="p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="mb-2 text-xl font-bold text-white">
                                Dashboard Verifikasi Keuangan
                            </h1>
                            <p class="text-xs text-emerald-100">
                                Kelola dan verifikasi pengajuan keuangan dengan mudah
                            </p>
                        </div>
                        {{-- <div class="hidden md:block">
                            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="rounded-b-md border border-gray-200 bg-white p-4 shadow-md">


                {{-- ================= STATISTIK CARDS ================= --}}
                <div class="grid grid-cols-4 gap-4">

                    {{-- Total Pengajuan --}}
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-xs text-gray-500">Diperbaiki oleh divisi</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $repair ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-gray-100 p-4">
                                <svg class="h-8 w-8 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Perlu Diperiksa --}}
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-xs text-gray-500">Dikembalikan</p>
                                <p class="text-3xl font-bold text-orange-600">{{ $return ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg bg-orange-100 p-4">
                                <svg class="h-8 w-8 text-orange-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Belum Diverifikasi --}}
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-xs text-gray-500">Belum Diverifikasi</p>
                                <p class="text-3xl font-bold text-red-600">{{ $not_verify ?? 0 }}</p>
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

                    {{-- Sudah Diverifikasi --}}
                    <div class="rounded-md border border-gray-200 bg-white p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="mb-1 text-xs text-gray-500">Diverifikasi Bulan Ini</p>
                                <p class="text-3xl font-bold text-green-600">{{ $is_verify ?? 0 }}</p>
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

                <div class="mt-4 flex gap-4">
                    <div class="w-[60%] space-y-4">
                        <div class="rounded-md border border-gray-200 p-4">
                            <div class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-700">
                                Pengajuan <span class="text-blue-500">Diperbaiki</span>
                            </div>
                            @forelse ($item_is_repair as $item)
                                <div
                                    class="mb-4 rounded-md border border-gray-200 transition-all duration-200 hover:-translate-y-1">
                                    <a href="" class="flex justify-between gap-4 p-2 px-4">
                                        <div class="min-w-0 flex-1 truncate text-base text-gray-700">
                                            {{ $item->budget_submission_name }}
                                        </div>
                                        <div class="shrink-0 text-base font-semibold text-blue-500">
                                            {{ $item->user->role }}
                                        </div>
                                        <div class="shrink-0 text-yellow-500">
                                            Lihat
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <div class="rounded-md border border-gray-200 p-2 text-gray-500">
                                    Tidak ada pengajuan yang diperbaiki...
                                </div>
                            @endforelse
                            <div>
                                {{ $item_is_repair->links() }}
                            </div>
                        </div>
                        <div class="rounded-md border border-gray-200 p-4">
                            <div class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-700">
                                Pengajuan yang Anda <span class="text-orange-500">Kembalikan</span>
                            </div>
                            @forelse ($item_is_return as $item)
                                <div
                                    class="mb-4 rounded-md border border-gray-200 transition-all duration-200 hover:-translate-y-1">
                                    <a href="" class="flex justify-between gap-4 p-2 px-4">
                                        <div class="min-w-0 flex-1 truncate text-base text-gray-700">
                                            {{ $item->budget_submission_name }}
                                        </div>
                                        <div class="shrink-0 text-base font-semibold text-blue-500">
                                            {{ $item->user->role }}
                                        </div>
                                        <div class="shrink-0 text-yellow-500">
                                            Lihat
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <div class="rounded-md border border-gray-200 p-2 text-gray-500">
                                    Tidak ada pengajuan yang dikembalikan...
                                </div>
                            @endforelse
                            <div>
                                {{ $item_is_return->links() }}
                            </div>
                        </div>
                        <div class="rounded-md border border-gray-200 p-4">
                            <div class="mb-4 flex justify-between border-b border-gray-200 pb-2">
                                <div class="text-lg font-semibold text-gray-700">
                                    Pengajuan Terbaru
                                </div>
                                <a href=""
                                    class="text-sm text-blue-500 transition-all duration-200 hover:-translate-x-1 hover:text-blue-700">
                                    Lihat Semua
                                </a>
                            </div>
                            @forelse ($item_new as $item)
                                <div
                                    class="mb-4 rounded-md border border-gray-200 transition-all duration-200 hover:-translate-y-1">
                                    <a href="" class="flex justify-between gap-4 p-2 px-4">
                                        <div class="min-w-0 flex-1 truncate text-base text-gray-700">
                                            {{ $item->budget_submission_name }}
                                        </div>
                                        <div class="shrink-0 text-base font-semibold text-blue-500">
                                            {{ $item->user->role }}
                                        </div>
                                        <div class="shrink-0 text-yellow-500">
                                            Lihat
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <div class="rounded-md border border-gray-200 p-2 text-gray-500">
                                    Tidak ada pengajuan terbaru...
                                </div>
                            @endforelse
                            <div>
                                {{ $item_new->links() }}
                            </div>
                        </div>
                        <div class="rounded-md border border-gray-200 p-4">
                            <div class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-700">
                                Jumlah Pengajuan Per Divisi Bulan ini
                            </div>
                            <div>
                                <div style="width: 70%; margin: auto;">
                                    <canvas id="grafikBatang"></canvas>
                                </div>

                                <!-- Tag script CDN dihapus karena Chart.js sudah dimuat lewat Vite -->

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const ctx = document.getElementById('grafikBatang');

                                        const labels = @json($role);
                                        const dataTotals = @json($total);

                                        new Chart(ctx, {
                                            type: 'bar',
                                            data: {
                                                labels: labels,
                                                datasets: [{
                                                    label: 'Total Pengajuan per Role',
                                                    data: dataTotals,
                                                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                                    borderColor: 'rgba(54, 162, 235, 1)',
                                                    borderWidth: 1,
                                                    borderRadius: 4
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                scales: {
                                                    y: {
                                                        beginAtZero: true,
                                                        ticks: {
                                                            stepSize: 1
                                                        }
                                                    }
                                                }
                                            }
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="w-[40%] space-y-4">
                        <div class="space-y-2">
                            <div class="rounded-md border border-gray-200 p-4">
                                <div class="mb-4 text-lg font-semibold text-gray-700">
                                    Penjelasan Singkat
                                </div>
                                <ul class="list-disc space-y-2 pl-4 text-xs text-gray-500">
                                    <li>
                                        Silahkan pilih Pengajuan dengan status <span
                                            class="font-bold text-gray-300">Belum
                                            diperiksa</span>
                                        <span class="font-bold text-yellow-500">Belum Lengkap</span> <span
                                            class="font-bold text-red-500">Belum Diverifikasi</span>
                                    </li>
                                    <li>
                                        Buka Pengajuan dan lihat <span class="font-bold">file pdf</span> dalam
                                        pengajuan
                                    </li>
                                    <li>
                                        Jika ada bagian dokumen yang belum ada atau belum memenuhi persyaratan, tandai
                                        bagian yang
                                        belum ada di tabel dibawahnya
                                    </li>
                                    <li>
                                        Klik Selesaikan Pengecekan untuk mengirim hasil Check Pengajuan
                                    </li>
                                </ul>
                            </div>
                            <div class="text-lg font-semibold text-gray-700">
                                Report
                            </div>
                            <a href="{{ route('report.keuangan.all') }}"
                                class="inline-block w-full rounded-md border-2 border-gray-300 bg-white p-4 transition-all duration-200 hover:border-blue-500">
                                <div class="font-semibold text-gray-800 transition-colors">
                                    Laporan Semua Pengajuan</div>
                                <div class="mt-1 text-sm text-gray-500">Buat laporan semua pengajuan yang dibuat UM
                                </div>
                            </a>

                            <a href="{{ route('report.keuangan.verify') }}"
                                class="inline-block w-full rounded-md border-2 border-gray-300 bg-white p-4 transition-all duration-200 hover:border-green-500">
                                <div class="font-semibold text-gray-800 transition-colors">
                                    Laporan Pengajuan Diverifikasi</div>
                                <div class="mt-1 text-sm text-gray-500">Laporan yang sudah diverifikasi</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
