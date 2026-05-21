@extends('layouts.app')

@section('content')


{{-- welcome card dashnoard --}}
<div class="mb-10 relative overflow-hidden">

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-10">

        {{-- LEFT --}}
        <div>

            <h1 class="text-3xl md:text-2xxl font-bold text-gray-900 leading-[1.1] tracking-tight">
                Welcome back,
                {{ auth()->user()->name }}
            </h1>

            <p class="mt-6 text-gray-500 text-lg leading-relaxed max-w-2xl">
                Kelola data karyawan, penggajian,
                dan laporan payroll perusahaan
                dengan lebih cepat dan modern.
            </p>

        </div>

    </div>

</div>

{{-- ===== STAT CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">


    {{-- CARD --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-green-100 hover:-translate-y-1 transition">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm text-gray-500 font-medium">
                    Total Karyawan
                </p>

                <h2 class="text-4xl font-bold text-black mt-2">
                    {{ $totalEmployees }}
                </h2>

            </div>


        </div>

    </div>


    {{-- CARD --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-yellow-100 hover:-translate-y-1 transition">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm text-gray-500 font-medium">
                    Digaji Bulan Ini
                </p>

                <h2 class="text-4xl font-bold text-black mt-2">
                    {{ $paidThisMonth }}
                </h2>

            </div>



        </div>

    </div>


    {{-- CARD --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-green-100 hover:-translate-y-1 transition">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm text-gray-500 font-medium">
                    Total Gaji
                </p>

                <h2 class="text-2xl font-bold text-black mt-2">
                    Rp {{ number_format($totalSalary,0,',','.') }}
                </h2>

            </div>


        </div>

    </div>


    {{-- CARD --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-yellow-100 hover:-translate-y-1 transition">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm text-gray-500 font-medium">
                    Periode
                </p>

                <h2 class="text-3xl font-bold text-black mt-2">
                    {{ $period }}
                </h2>

            </div>


        </div>

    </div>

</div>


{{-- ===== CHART ===== --}}
<div class="bg-white rounded-3xl shadow-xl p-6 border border-green-100 mb-8">

    <div class="flex items-center justify-between mb-6">

        <div>

            <h2 class="text-2xl font-bold text-black">
                Statistik Penggajian
            </h2>

            <p class="text-sm text-gray-500">
                Total pengeluaran gaji setiap bulan
            </p>

        </div>

        <div class="px-4 py-2 rounded-xl bg-yellow-100 text-yellow-700 font-semibold text-sm">
            Payroll Analytics
        </div>

    </div>

    <div class="h-[350px]">
        <canvas id="salaryChart"></canvas>
    </div>

</div>


{{-- ===== TABLE ===== --}}
<div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden">

    {{-- HEADER --}}
    <div class="px-6 py-5 border-b border-green-100 flex items-center justify-between ">

        <div>

            <h2 class="text-xl font-bold text-black">
                Daftar Karyawan
            </h2>

            <p class="text-sm text-gray-500">
                Data seluruh employee PAYDAY
            </p>

        </div>

        <a href="{{ route('karyawan.create') }}"
           class="px-5 py-3 bg-green-700 hover:bg-green-800 text-white rounded-2xl font-semibold shadow-lg transition">

            Tambah Karyawan

        </a>

    </div>


    {{-- TABLE --}}
    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead>

                <tr class="bg-green-50 text-green-800 uppercase text-xs tracking-wider">

                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama</th>
                    <th class="px-6 py-4 text-left">Jabatan</th>
                    <th class="px-6 py-4 text-left">Gaji</th>
                    <th class="px-6 py-4 text-left">Join Date</th>
                    <th class="px-6 py-4 text-left">Aksi</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-green-50">

                @foreach ($employees as $employee)

                <tr class="hover:bg-yellow-50 transition">

                    <td class="px-6 py-4 text-gray-500">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>

                            <span class="font-semibold text-gray-800">
                                {{ $employee->name }}
                            </span>

                        </div>

                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->position }}
                    </td>

                    <td class="px-6 py-4 font-bold text-green-700">
                        Rp {{ number_format($employee->salary,0,',','.') }}
                    </td>

                    <td class="px-6 py-4 text-gray-500">
                        {{ \Carbon\Carbon::parse($employee->join_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-2">

                            <a href="{{ route('karyawan.edit', $employee->id) }}"
                               class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-xl font-semibold hover:bg-yellow-200 transition">
                                Edit
                            </a>

                            <form action="{{ route('karyawan.destroy', $employee->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin hapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 bg-green-700 text-white rounded-xl font-semibold hover:bg-green-800 transition">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const ctx = document.getElementById('salaryChart').getContext('2d');

    // gradient warna
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);

    gradient.addColorStop(0, 'rgba(34,197,94,0.45)');
    gradient.addColorStop(1, 'rgba(250,204,21,0.02)');

    new Chart(ctx, {

        type: 'line',

        data: {

            labels: @json($chartLabels),

            datasets: [{

                label: 'Total Gaji',

                data: @json($chartData),

                borderColor: '#16a34a',

                backgroundColor: gradient,

                fill: true,

                tension: 0.45,

                borderWidth: 4,

                pointRadius: 5,

                pointHoverRadius: 8,

                pointBackgroundColor: '#facc15',

                pointBorderColor: '#15803d',

                pointBorderWidth: 3,

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    backgroundColor: '#14532d',

                    padding: 12,

                    titleColor: '#fff',

                    bodyColor: '#fff',

                    callbacks: {

                        label: function(context) {

                            return 'Rp ' +
                                context.raw.toLocaleString('id-ID');

                        }

                    }

                }

            },

            scales: {

                x: {

                    grid: {
                        display: false
                    },

                    ticks: {
                        color: '#6b7280'
                    }

                },

                y: {

                    beginAtZero: true,

                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },

                    ticks: {

                        color: '#6b7280',

                        callback: function(value) {
                            return 'Rp ' +
                                value.toLocaleString('id-ID');
                        }

                    }

                }

            }

        }

    });

</script>

@endsection