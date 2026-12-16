<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil keyword pencarian dari URL
        $search = $request->input('search');

        // Query data user dengan filter jika keyword search diisi
        $employees = Employee::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
            $fileName = 'employees_'.$slugNames.'_'.time().'.'.$extension;

            // simpan file di storage publik dengan custom name file
            // $validated['photo'] = $file->storeAs('employees-photo', $fileName, 'public');

            // simpan file di bucket supabase dengan custom nama file
            $validated['photo'] = $file->storeAs('employees-photo', $fileName);
        }

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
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
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $file = $request->file('photo');
            // format nama file
            $slugNames = Str::slug($request->name, '_');
            $extension = $file->getClientOriginalExtension();
            $fileName = 'employees_'.$slugNames.'_'.time().'.'.$extension;

            // simpan file di storage publik dengan custom name file
            // $validated['photo'] = $file->storeAs('employees-photo', $fileName, 'public');

            // simpan file di bucket supabase dengan custom nama file
            $validated['photo'] = $file->storeAs('employees-photo', $fileName);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        // hapus foto dari storage publik (jika ada)
        // if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
        //     Storage::disk('public')->delete($employee->photo);
        // }

        // hapus foto dari bucket supabase (jika ada)
        if ($employee->photo && Storage::exists($employee->photo)) {
            Storage::delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
