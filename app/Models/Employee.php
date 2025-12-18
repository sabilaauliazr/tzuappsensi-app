<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    // Pastikan fillable atau guarded sudah diatur
    // protected $fillable = ['name', 'position']; 
    
    /**
     * Dapatkan semua catatan kehadiran untuk Karyawan ini.
     * Relasi One-to-Many: Satu karyawan memiliki banyak kehadiran (Attendance).
     */
    public function attendances(): HasMany
    {
        // Pastikan 'employee_id' adalah foreign key di tabel attendances Anda
        return $this->hasMany(Attendance::class);
    }
}
