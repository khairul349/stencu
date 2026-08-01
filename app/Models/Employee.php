<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_karyawan',
    'nama_karyawan',
    'jenis_kelamin',
    'tanggal_lahir',
    'alamat',
    'nomor_hp',
    'jabatan',
    'tanggal_masuk',
    'gaji',
    'status',
    'foto'
])]
class Employee extends Model
{
    protected static function booted()
    {
        static::creating(function ($employee) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $employee->kode_karyawan = 'EMP-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        });
    }

    public function schedules()
    {
        return $this->hasMany(EmployeeSchedule::class, 'employee_id');
    }
}
