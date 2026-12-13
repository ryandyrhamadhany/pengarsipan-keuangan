<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Notification') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl sm:px-2 lg:px-4">
            <div class="min-h-screen overflow-hidden rounded-md bg-white p-4 shadow-md">
                <div class="mb-6 flex items-center justify-between">
                    <div class="flex gap-4">
                        <a href="" class="border-b-2 border-gray-200 p-2 text-xs text-gray-500">Semua</a>
                        <a href="" class="border-b-2 border-gray-200 p-2 text-xs text-gray-500">Belum dibaca</a>
                        <a href="" class="border-b-2 border-gray-200 p-2 text-xs text-gray-500">Sudah dibaca</a>
                    </div>
                    <div class="flex gap-2">
                        <a href="" class="rounded-md bg-blue-500 px-2 py-1 text-sm text-white">Tandai sudah
                            dibaca</a>
                        <a href="" class="rounded-md bg-red-500 px-2 py-1 text-sm text-white">Hapus semua
                            notifikasi</a>
                    </div>
                </div>

                @forelse ($notification as $notif)
                    <div class="mb-4 flex justify-between rounded-md border border-gray-200 p-2">
                        <a href="">
                            <div class="text-lg font-semibold text-gray-700">
                                {{ $notif->title }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $notif->message }}
                            </div>
                        </a>
                        <div class="flex gap-2">
                            <a href="">lihat</a>
                            <a href="">hapus</a>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-500">
                        Tidak ada notifikasi...
                    </div>
                @endforelse
                <div>
                    {{ $notification->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
