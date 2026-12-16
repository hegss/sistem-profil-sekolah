<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Employee extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'name',
        'photo',
        'position',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Konfigurasi Spatie Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'position', 'is_active']) // Kolom yang dipantau
            ->logOnlyDirty() // Hanya catat jika ada data yang berubah
            ->useLogName('employees') // Label log
            ->setDescriptionForEvent(fn (string $eventName) => match ($eventName) {
                'created' => 'Menambahkan Data Karyawan',
                'updated' => 'Memperbarui Data Karyawan',
                'deleted' => 'Menghapus Data Karyawan',
                default => "Karyawan {$eventName}",
            });
    }
}
