<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('user.reports.index') }}"
                    class="mr-4 text-gray-400 hover:text-gray-600 transition-colors bg-white p-2 rounded-full shadow-sm"
                    title="Kembali ke Daftar">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Detail Laporan') }}
                </h2>
            </div>

            @if ($report->status === 'pending')
                <div class="flex gap-2">
                    <a href="{{ route('user.reports.edit', $report->id) }}"
                        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Edit Laporan
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="p-0 sm:p-8">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Informasi Laporan (Kiri, 2/3 lebar di desktop) -->
                        <div class="lg:col-span-2 order-2 lg:order-1 p-6 lg:p-0">

                            <div class="flex flex-wrap items-center gap-3 mb-6">
                                @if ($report->status === 'pending')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <span class="w-2 h-2 mr-2 bg-yellow-400 rounded-full"></span>
                                        Pending
                                    </span>
                                @elseif($report->status === 'diproses')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                                        <span class="w-2 h-2 mr-2 bg-blue-400 rounded-full"></span>
                                        Diproses
                                    </span>
                                @elseif($report->status === 'selesai')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                                        <span class="w-2 h-2 mr-2 bg-green-400 rounded-full"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800 border border-red-200">
                                        <span class="w-2 h-2 mr-2 bg-red-400 rounded-full"></span>
                                        Ditolak
                                    </span>
                                @endif

                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium bg-gray-100 text-gray-700">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    {{ $report->kategori }}
                                </span>

                                <span class="text-sm text-gray-500 flex items-center ml-auto">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Dilaporkan pada: {{ $report->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <h3 class="text-3xl font-extrabold text-gray-900 mb-6 leading-tight">{{ $report->judul }}
                            </h3>

                            <div class="mt-8 border-t border-gray-100 pt-8">
                                <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h7"></path>
                                    </svg>
                                    Deskripsi Lengkap
                                </h4>
                                <div
                                    class="bg-gray-50 p-6 rounded-xl border border-gray-100 prose prose-indigo max-w-none text-gray-700 text-base leading-relaxed whitespace-pre-line shadow-inner">
                                    {{ $report->deskripsi }}
                                </div>
                            </div>
                        </div>

                        <!-- Gambar / Foto Bukti (Kanan, 1/3 lebar di desktop) -->
                        <div
                            class="lg:col-span-1 order-1 lg:order-2 border-b lg:border-b-0 lg:border-l border-gray-100 p-6 lg:p-0 lg:pl-8">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Lampiran Foto Bukti
                            </h4>

                            @if ($report->gambar)
                                <a href="{{ asset('storage/' . $report->gambar) }}" target="_blank"
                                    class="block group relative rounded-xl overflow-hidden shadow-md border border-gray-200">
                                    <img src="{{ asset('storage/' . $report->gambar) }}" alt="Bukti Laporan"
                                        class="w-full h-auto object-cover transition duration-300 ease-in-out group-hover:scale-105 group-hover:opacity-75">
                                    <div
                                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 ease-in-out bg-black bg-opacity-30">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7">
                                            </path>
                                        </svg>
                                    </div>
                                </a>
                                <p class="text-xs text-center text-gray-500 mt-3 flex items-center justify-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Klik gambar untuk memperbesar
                                </p>
                            @else
                                <div
                                    class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-10 flex flex-col items-center justify-center text-gray-400 h-64 text-center">
                                    <div class="bg-white p-3 rounded-full shadow-sm mb-3">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-sm">Tidak ada foto dilampirkan</span>
                                    <span class="text-xs mt-1">Hanya bukti deskripsi teks</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
