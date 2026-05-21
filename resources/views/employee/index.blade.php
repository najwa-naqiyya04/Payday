@extends('layouts.app')

@section('content')


{{-- ===== HEADER ===== --}}
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Data Karyawan
    </h1>

    <p class="text-gray-500">
        Kelola informasi karyawan dan data lengkap mereka
    </p>
</div>

{{-- Alert Message --}}
@if (session('success'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif


{{-- ===== TABLE SECTION ===== --}}
<div class="bg-white rounded-xl shadow-sm border border-green-100 overflow-hidden">


    {{-- Header dengan Tombol Tambah --}}
    <div class="px-6 py-4 border-b border-green-100 flex items-center justify-between">

        <h2 class="text-base font-semibold text-black">
            Daftar Karyawan
        </h2>

        <a href="{{ route('karyawan.create') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-700 text-white text-sm font-medium rounded-lg hover:bg-green-800 transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>

            Tambah Karyawan

        </a>

    </div>


    {{-- Search & Filter --}}
    <div class="px-6 py-4 border-b border-green-100 flex gap-3">

        <div class="flex-1">

            <input
                type="text"
                placeholder="Cari nama atau NIK karyawan..."
                class="w-full px-4 py-2 border border-green-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >

        </div>

        <button class="px-4 py-2 bg-yellow-400 text-gray-900 text-sm font-medium rounded-lg hover:bg-yellow-500 transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                />

            </svg>

        </button>

    </div>


    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead>

                <tr class="bg-green-50 text-green-700 text-xs uppercase tracking-wider">

                    <th class="px-6 py-3 text-left font-semibold">
                        No
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        Nama
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        NIP
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        Jabatan
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        Gaji Pokok
                    </th>

                    <th class="px-6 py-3 text-center font-semibold">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-green-100">

                @forelse ($employees as $employee)

                <tr class="hover:bg-yellow-50 transition">

                    <td class="px-6 py-4 text-gray-500">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $employee->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->nip }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->position }}
                    </td>

                    <td class="px-6 py-4 font-semibold text-green-700">
                        Rp {{ number_format($employee->salary, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center justify-center gap-2">


                            {{-- Tambah Gaji --}}
                            <a href="{{ route('gaji.create', $employee->id) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-green-700 bg-green-100 rounded-lg hover:bg-green-200 transition text-xs font-medium">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />

                                </svg>

                            </a>


                            {{-- Edit --}}
                            <a href="{{ route('karyawan.edit', $employee->id) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-yellow-700 bg-yellow-100 rounded-lg hover:bg-yellow-200 transition text-xs font-medium">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />

                                </svg>

                            </a>


                            {{-- Delete --}}
                            <form
                                action="{{ route('karyawan.destroy', $employee->id) }}"
                                method="POST"
                                onsubmit="return confirm('yakin ingin hapus data ini?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition text-xs font-medium"
                                >

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />

                                    </svg>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-6 text-gray-400">
                        Data karyawan belum tersedia.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ===== END TABLE SECTION ===== --}}

@endsection