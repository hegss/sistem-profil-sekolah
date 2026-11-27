<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Visitor;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        // jumlah siswa aktif
        // aturan MySQL
        // $activeStudents = Student::where('is_active', true)->count();
        // aturan PostgreSQL
        $activeStudents = Student::whereRaw('"is_active" = true')->count();

        // jumlah guru yang aktif
        // aturan MySQL
        // $activeTeacher = Teacher::where('is_active', true)->count();
        // aturan PostgreSQL
        $activeTeacher = Teacher::whereRaw('"is_active" = true')->count();

        // jumlah fasilitas yang tersedia
        $totalFacilities = Facility::count();

        // jumlah ekstrakurikuler yang tersedia
        $totalExtracurricular = Extracurricular::count();

        // grafik pengunjung web
        $currentYear = now()->year;

        // Ambil total pengunjung per bulan (kompatibel dengan PostgreSQL Supabase)
        $monthlyStats = Visitor::selectRaw('EXTRACT(MONTH FROM visit_date)::int as month, COUNT(*) as total')
            ->whereYear('visit_date', $currentYear)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM visit_date)'))
            ->pluck('total', 'month')
            ->toArray();

        // Susun array 12 bulan (Jan - Des), isi 0 jika bulan tersebut belum ada pengunjung
        $visitorData = [];
        for ($m = 1; $m <= 12; $m++) {
            $visitorData[] = $monthlyStats[$m] ?? 0;
        }

        // ambil 5 riwayat aktivitas terbaru beserta data admin (causer) & data yang diubah (subject)
        $recentActivities = Activity::with(['causer', 'subject'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'currentYear',
            'visitorData',
            'recentActivities',
            'activeStudents',
            'activeTeacher',
            'totalFacilities',
            'totalExtracurricular'));
    }
}
