<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('user.reports.index') }}"
                class="mr-4 text-gray-400 hover:text-gray-600 transition-colors bg-white p-2 rounded-full shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Edit Laporan Anda') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="p-8">

                    <div class="mb-8 border-b border-gray-100 pb-5">
                        <h3 class="text-xl font-bold text-gray-900">Perbarui Detail Laporan</h3>
                        <p class="text-sm text-gray-500 mt-1">Anda masih bisa merevisi isi laporan selama statusnya
                            masih <span class="font-semibold text-yellow-600">Pending</span>.</p>
                    </div>

                    <form method="POST" action="{{ route('user.reports.update', $report->id) }}"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Judul Laporan -->
                        <div>
                            <label for="judul" class="block text-sm font-semibold text-gray-700">Judul Singkat
                                Masalah</label>
                            <div class="mt-2">
                                <input type="text" name="judul" id="judul"
                                    class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors"
                                    value="{{ old('judul', $report->judul) }}" required>
                            </div>
                            @error('judul')
                                <p class="text-red-500 text-xs mt-2 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-gray-700">Pilih
                                Kategori</label>
                            <div class="mt-2 text-gray-700 relative">
                                <select name="kategori" id="kategori"
                                    class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors appearance-none cursor-pointer text-gray-700 font-medium"
                                    required>
                                    <option value="" disabled>-- Pilih Kategori Masalah --</option>
                                    <option value="Infrastruktur"
                                        {{ old('kategori', $report->kategori) == 'Infrastruktur' ? 'selected' : '' }}>
                                        Infrastruktur (Jalan Rusak, Jembatan)</option>
                                    <option value="Fasilitas Umum"
                                        {{ old('kategori', $report->kategori) == 'Fasilitas Umum' ? 'selected' : '' }}>
                                        Fasilitas Umum (Taman, Halte, Rambu)</option>
                                    <option value="Lingkungan"
                                        {{ old('kategori', $report->kategori) == 'Lingkungan' ? 'selected' : '' }}>
                                        Lingkungan (Sampah Menumpuk, Selokan Mampet)</option>
                                    <option value="Lainnya"
                                        {{ old('kategori', $report->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                    </option>
                                </select>
                            </div>
                            @error('kategori')
                                <p class="text-red-500 text-xs mt-2 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-sm font-semibold text-gray-700">Deskripsi Lengkap &
                                Lokasi Patokan</label>
                            <div class="mt-2">
                                <textarea name="deskripsi" id="deskripsi" rows="5"
                                    class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors"
                                    required>{{ old('deskripsi', $report->deskripsi) }}</textarea>
                            </div>
                            @error('deskripsi')
                                <p class="text-red-500 text-xs mt-2 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Gambar Pendukung -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Foto Bukti (Abaikan jika
                                tidak ingin mengubah)</label>

                            @if ($report->gambar)
                                <div class="mb-4 flex items-start p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('storage/' . $report->gambar) }}" alt="Foto Lama"
                                            class="h-20 w-20 object-cover rounded-md shadow-sm border border-gray-300">
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-700">Foto Saat Ini Tersimpan</p>
                                        <p class="text-xs text-gray-500 mt-1">Mengupload foto baru akan me-replace foto
                                            di samping.</p>
                                    </div>
                                </div>
                            @endif

                            <div
                                class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-lg border-gray-300 hover:border-indigo-400 hover:bg-indigo-50 transition-colors bg-gray-50 group">
                                <div class="space-y-2 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
                                        stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="gambar"
                                            class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 px-3 py-1.5 shadow-sm border border-gray-200">
                                            <span>Pilih File Gambar Baru</span>
                                            <input id="gambar" name="gambar" type="file" class="sr-only"
                                                accept="image/png, image/jpeg, image/jpg, image/gif">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">Mendukung format PNG, JPG, GIF hingga maksimal 2MB
                                    </p>
                                </div>
                            </div>
                            @error('gambar')
                                <p class="text-red-500 text-xs mt-2 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="pt-6 mt-8 flex items-center justify-end gap-3 border-t border-gray-100">
                            <a href="{{ route('user.reports.index') }}"
                                class="text-gray-700 bg-white hover:bg-gray-50 border border-gray-300 font-semibold rounded-lg text-sm px-6 py-2.5 text-center shadow-sm transition-all focus:ring-4 focus:ring-gray-100">
                                Batal
                            </a>
                            <button type="submit"
                                class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-semibold rounded-lg text-sm px-6 py-2.5 text-center shadow-sm transition-all flex items-center justify-center min-w-[160px]">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
