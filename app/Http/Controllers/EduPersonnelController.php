<?php

namespace App\Http\Controllers;

use App\Models\EduPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EduPersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil keyword pencarian dari URL
        $search = $request->input('search');

        // Query data user dengan filter jika keyword search diisi
        $edu_personnels = EduPersonnel::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.edu_personnel.index', compact('edu_personnels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.edu_personnel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, EduPersonnel $eduPersonnel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            // format nama file
            $slugNames = Str::slug($request->name, '_');
            $extension = $file->getClientOriginalExtension();
            $fileName = 'edu_personnel_'.$slugNames.'_'.time().'.'.$extension;

            // simpan file di storage publik dengan custom name file
            // $validated['photo'] = $file->storeAs('edu_personnels-photo', $fileName, 'public');

            // simpan file di bucket supabase dengan custom nama file
            $validated['photo'] = $file->storeAs('edu_personnels-photo', $fileName);
        }

        EduPersonnel::create($validated);

        return redirect()->route('edu_personnels.index')
            ->with('success', 'Tenaga Administrasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EduPersonnel $eduPersonnel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EduPersonnel $eduPersonnel)
    {
        return view('admin.edu_personnel.edit', compact('eduPersonnel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EduPersonnel $eduPersonnel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        // jika foto baru diunggah
        if ($request->hasFile('photo')) {
            // hapus foto lama
            if ($eduPersonnel->photo && Storage::disk('public')->exists($eduPersonnel->photo)) {
                Storage::disk('public')->delete($eduPersonnel->photo);
            }

            $file = $request->file('photo');
            // format nama file
            $slugNames = Str::slug($request->name, '_');
            $extension = $file->getClientOriginalExtension();
            $fileName = 'edu_personnel_'.$slugNames.'_'.time().'.'.$extension;

            // simpan file di storage publik dengan custom name file
            // $validated['photo'] = $file->storeAs('edu_personnels-photo', $fileName, 'public');

            // simpan file di bucket supabase dengan custom nama file
            $validated['photo'] = $file->storeAs('edu_personnels-photo', $fileName);
        }

        $eduPersonnel->update($validated);

        return redirect()->route('edu_personnels.index')
            ->with('success', 'Tenaga Administrasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EduPersonnel $eduPersonnel)
    {
        // hapus foto dari storage publik (jika ada)
        // if ($eduPersonnel->photo && Storage::disk('public')->exists($eduPersonnel->photo)) {
        //     Storage::disk('public')->delete($eduPersonnel->photo);
        // }

        // hapus foto dari bucket supabase (jika ada)
        if ($eduPersonnel->photo && Storage::exists($eduPersonnel->photo)) {
            Storage::delete($eduPersonnel->photo);
        }

        $eduPersonnel->delete();

        return redirect()->route('edu_personnels.index')
            ->with('success', 'Tenaga Administrasi berhasil dihapus.');
    }
}
