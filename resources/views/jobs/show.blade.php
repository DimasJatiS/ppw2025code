<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Lowongan Kerja') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="space-y-4 text-gray-700">

                        @foreach (['title', 'company', 'location', 'salary', 'description'] as $field)
                            <div>
                                <h3 class="font-semibold text-lg">{{ ucfirst($field) }}:</h3>
                                <p class="mt-1">{{ $jobs->$field }}</p>
                            </div>
                        @endforeach
                        <div>
                            <h3 class="font-semibold text-lg">Logo Perusahaan:</h3>
                            @if($jobs->logo)
                                <img src="{{ asset('storage/' . $jobs->logo) }}"
                                     alt="Logo {{ $jobs->company }}"
                                     class="h-24 w-24 rounded object-cover mt-2" />
                            @else
                                <p class="mt-1 text-sm text-gray-400">Tidak ada logo tersedia.</p>
                            @endif
                        </div>
                    </div>
                    <!-- tombol Upload cv -->
                        <form action="{{ route('apply.store', $jobs->id) }}" method="POST" enctype="multipart/form-data"
                            class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                            @csrf
                            <div class="flex flex-col gap-1">
                                <label class="text-sm text-gray-400">Unggah CV (PDF, maks 2MB)</label>
                                <input type="file" name="cv" accept=".pdf" required
                                    class="text-sm text-gray-200 bg-gray-700 border border-gray-600 rounded-md px-3 py-2 cursor-pointer focus:ring-emerald-400 focus:outline-none">
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-md text-sm font-medium transition">
                                <i class="bi bi-send-fill"></i> Kirim Lamaran
                            </button>
                        </form>
                    </div>
                    <!-- Tombol Kembali -->
                    <div class="mt-6">
                        <a href="{{ route('jobs.index') }}"
                            class="inline-flex items-center rounded-md border border-transparent bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2">
                            Kembali ke Daftar Lowongan
                        </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>