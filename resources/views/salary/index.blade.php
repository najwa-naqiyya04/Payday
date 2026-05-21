@extends('layouts.app')

@section('content')

{{-- ===== HEADER ===== --}}
<div class="flex items-center justify-between mb-6">

    <div>

        <h1 class="text-2xl font-bold text-gray-900">
            Data Penggajian
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola slip gaji seluruh karyawan
        </p>

    </div>

</div>


{{-- ===== ALERT ===== --}}
@if (session('success'))

<div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-xl border border-green-200">
    {{ session('success') }}
</div>

@endif


{{-- ===== FILTER ===== --}}
<div class="bg-white rounded-xl border border-green-100 shadow-sm p-4 mb-6 flex flex-wrap items-center gap-3">

    <div class="flex items-center gap-2">

        <label class="text-sm text-gray-600 font-medium">
            Bulan
        </label>

        <select
            class="text-sm border border-green-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500"
        >

            <option>Januari</option>
            <option>Februari</option>
            <option>Maret</option>
            <option>April</option>
            <option selected>Mei</option>
            <option>Juni</option>
            <option>Juli</option>
            <option>Agustus</option>
            <option>September</option>
            <option>Oktober</option>
            <option>November</option>
            <option>Desember</option>

        </select>

    </div>


    <div class="flex items-center gap-2">

        <label class="text-sm text-gray-600 font-medium">
            Tahun
        </label>

        <select
            class="text-sm w-32 border border-green-200 rounded-lg px-4 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500"
        >

            <option>2023</option>
            <option>2024</option>
            <option selected>2025</option>

        </select>

    </div>


    <button
        class="px-5 py-2 bg-yellow-400 text-gray-900 text-sm font-semibold rounded-lg hover:bg-yellow-500 transition"
    >

        Tampilkan

    </button>

</div>


{{-- ===== TABLE ===== --}}
<div class="bg-white rounded-xl shadow-sm border border-green-100 overflow-hidden">


    {{-- TABLE HEADER --}}
    <div class="px-6 py-4 border-b border-green-100">

        <h2 class="text-base font-semibold text-black">
            Data Penggajian
        </h2>

    </div>


    {{-- TABLE --}}
    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead>

                <tr class="bg-green-50 text-green-700 text-xs uppercase tracking-wider">

                    <th class="px-6 py-3 text-left font-semibold">
                        No
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        Nama Karyawan
                    </th>

                    <th class="px-6 py-3 text-left font-semibold">
                        Jabatan
                    </th>

                    <th class="px-6 py-3 text-right font-semibold">
                        Gaji Pokok
                    </th>

                    <th class="px-6 py-3 text-right font-semibold">
                        Tunjangan
                    </th>

                    <th class="px-6 py-3 text-right font-semibold">
                        Potongan
                    </th>

                    <th class="px-6 py-3 text-right font-semibold">
                        Gaji Bersih
                    </th>

                    <th class="px-6 py-3 text-center font-semibold">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-green-100">

                @forelse ($salaries as $salary)

                <tr class="hover:bg-yellow-50 transition">

                    {{-- NO --}}
                    <td class="px-6 py-4 text-gray-500">
                        {{ $loop->iteration }}
                    </td>


                    {{-- NAMA --}}
                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold">

                                {{ strtoupper(substr($salary->employee->name, 0, 1)) }}

                            </div>

                            <span class="font-medium text-gray-800">

                                {{ $salary->employee->name }}

                            </span>

                        </div>

                    </td>


                    {{-- JABATAN --}}
                    <td class="px-6 py-4 text-gray-600">

                        {{ $salary->employee->position }}

                    </td>


                    {{-- GAJI POKOK --}}
                    <td class="px-6 py-4 text-right text-gray-700 font-medium">

                        Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}

                    </td>


                    {{-- TUNJANGAN --}}
                    <td class="px-6 py-4 text-right text-green-700 font-semibold">

                        + Rp {{ number_format($salary->tunjangan_makan + $salary->tunjangan_transportasi, 0, ',', '.') }}

                    </td>


                    {{-- POTONGAN --}}
                    <td class="px-6 py-4 text-right text-red-500 font-semibold">

                        - Rp {{ number_format($salary->potongan, 0, ',', '.') }}

                    </td>


                    {{-- GAJI BERSIH --}}
                    <td class="px-6 py-4 text-right font-bold text-yellow-600">

                        Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}

                    </td>


                    {{-- AKSI --}}
                    <td class="px-6 py-4">

                        <div class="flex items-center justify-center gap-2">


                            {{-- DETAIL --}}
                            <a
                                href="{{ route('gaji.show', $salary->id) }}"
                                class="px-3 py-1.5 text-xs font-medium text-green-700 bg-green-100 rounded-lg hover:bg-green-200 transition"
                            >

                                Detail

                            </a>


                            {{-- DELETE --}}
                            <form
                                action="{{ route('gaji.delete', $salary->id) }}"
                                method="POST"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition"
                                >

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center py-8 text-gray-400">

                        Belum ada data gaji

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection