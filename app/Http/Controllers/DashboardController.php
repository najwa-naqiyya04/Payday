<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // total karyawan
        $totalEmployees = Employee::count();

        // total digaji bulan ini
        $paidThisMonth = Salary::where('bulan', now()->format('m'))
            ->where('tahun', now()->format('Y'))
            ->count();

        // total gaji bulan ini
        $totalSalary = Salary::where('bulan', now()->format('m'))
            ->where('tahun', now()->format('Y'))
            ->sum('gaji_bersih');

        // periode
        $period = now()->translatedFormat('F Y');

        // ambil data karyawan terbaru
        $employees = Employee::latest()->get();

        // ===== CHART TOTAL GAJI =====
        $salaryChart = Salary::select(
                'bulan',
                DB::raw('SUM(gaji_bersih) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $chartLabels = [];
        $chartData = [];

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        foreach ($salaryChart as $item) {

            $chartLabels[] = $namaBulan[(int)$item->bulan];
            $chartData[] = $item->total;
        }

        return view('dashboard', compact(
            'totalEmployees',
            'paidThisMonth',
            'totalSalary',
            'period',
            'employees',
            'chartLabels',
            'chartData'
        ));
    }
}