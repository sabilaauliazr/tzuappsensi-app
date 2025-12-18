<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Attendance extends Model
{
use HasFactory;

// PERBAIKAN: time_in dan time_out HARUS ditambahkan ke $fillable
protected $fillable = [
    'employee_id',
    'date',
    'day', 
    'activity',
    'note',
    'status',
    'photo',
    'time_in', // <-- BARIS BARU
    'time_out' // <-- BARIS BARU
];


public function employee(){
    return $this->belongsTo(Employee::class);
}
}
