<?php

namespace App\Http\Controllers;

use App\Models\AcademicInfo;
use App\Models\Banner;
use App\Models\EduPersonnel;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Greeting;
use App\Models\News;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        // banner aktif
        $activeBanner = Banner::with(['photos'])
            ->latest()
            ->first();

        $heroImages = [];

        if ($activeBanner && $activeBanner->photos && $activeBanner->photos->isNotEmpty()) {
            foreach ($activeBanner->photos as $photo) {
                // Ganti 'foto_path' dengan nama kolom foto di tabel banner_photos kamu (misal: 'foto', 'path', atau 'file_path')
                $path = $photo->photos ?? $photo->photos ?? $photo->photos;

                if ($path) {
                    $heroImages[] = Storage::url($path);
                }
            }
        }

        // Jika data dari DB kosong, gunakan fallback gambar online
        if (empty($heroImages)) {
            $heroImages = [
                'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1200',
                'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1200',
            ];
        }

        // ringkasan jumlah data statistik
        $totalStudents = class_exists(Student::class) ? Student::count() : 1250;
        $totalTeachers = class_exists(Teacher::class) ? Teacher::count() : 45;
        $totalEkskul = Extracurricular::count();

        // sambutan kepala sekolah
        $activeGreeting = Greeting::with('teacher')
            ->whereRaw('"is_active" = true')
            ->first();

        // highlight fasilitas sekolah
        $activeFacilities = Facility::latest()->take(6)->get();

        // ekstrakurikuler aktif
        $activeExtracurricular = Extracurricular::latest()->take(6)->get();

        // kegiatan sekolah
        $schoolEvents = Event::latest()->take(6)->get();

        // berita aktif
        $latestInfos = AcademicInfo::whereRaw('"is_active" = true')
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('home', compact(
            'heroImages',
            'activeBanner',
            'activeGreeting',
            'activeFacilities',
            'activeExtracurricular',
            'schoolEvents',
            'totalStudents',
            'totalTeachers',
            'totalEkskul',
            'latestInfos',
        ));
    }

    // Halaman Profil Sekolah
    public function profile()
    {
        // ambil data kepala sekolah
        $headmaster = Teacher::where(function ($query) {
            $query->where('position', 'like', '%Kepala Sekolah%')
                ->where('position', 'not like', '%Wakil %');
        })->first();

        // ambil data wakil kepala sekolah
        $viceheadmasters = Teacher::where('position', 'like', '%Wakil %')->get();
        $viceheadmaster = $viceheadmasters->first();
        $viceheadmaster2 = $viceheadmasters->get(1);

        // ambil daftar guru selain kepsek dan wakepsek
        $leadershipIds = $viceheadmasters->pluck('id')->all();
        if ($headmaster) {
            $leadershipIds[] = $headmaster->id;
        }

        $teachers = Teacher::whereNotIn('id', $leadershipIds)
            ->get();

        $edu_personnels = EduPersonnel::all();

        $employees = Employee::all();

        return view('school-profile', compact('headmaster', 'viceheadmaster', 'viceheadmaster2', 'teachers', 'edu_personnels', 'employees'));
    }

    // Halaman Fasilitas
    public function facilities()
    {
        $facilities = Facility::with(['photos' => function ($query) {
            $query->latest();
        }])->latest()->paginate(9);

        return view('facilities', compact('facilities'));
    }

    // Halaman Ekstrakurikuler
    public function extracurriculars()
    {
        $extracurriculars = Extracurricular::with(['photos' => function ($query) {
            $query->latest();
        }])->latest()->get();

        return view('extracurriculars', compact('extracurriculars'));
    }

    // Halaman Event Sekolah
    public function events()
    {
        $events = Event::with(['photos' => function ($query) {
            $query->latest();
        }])->latest()->get();

        return view('events', compact('events'));
    }

    // Halaman Informasi Akademik
    public function academicInfos()
    {
        $academicInfos = AcademicInfo::where('is_active', true)
            ->latest()
            ->get();

        return view('academic-info', compact('academicInfos'));
    }

    public function academicInfoDetail($id)
    {
        $infos = AcademicInfo::where('is_active', true)->findOrFail($id);

        // ambil 3 berita lainnya untuk rekomendasi
        $recentInfos = AcademicInfo::where('is_active', true)
            ->where('id', '!=', $id)
            ->latest('publish_date')
            ->take(3)
            ->get();

        return view('academic-info-detail', compact('infos', 'recentInfos'));
    }

    // Halaman Berita
    public function newsIndex(Request $request)
    {
        $search = $request->input('search');

        // Query data berita dengan filter jika keyword search diisi
        $allNews = News::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('news-index', compact('allNews'));
    }

    // Halaman Detail Berita
    public function newsDetail($id)
    {
        $news = News::where('is_active', true)->findOrFail($id);

        // ambil 3 berita lainnya untuk rekomendasi
        $recentNews = News::where('is_active', true)
            ->where('id', '!=', $id)
            ->latest('publish_date')
            ->take(3)
            ->get();

        return view('news-detail', compact('news', 'recentNews'));
    }
}
