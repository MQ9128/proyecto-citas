<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'specialty_id',
        'user_id',
        'name',
        'slug',
        'bio',
        'email',
        'phone',
        'active',
    ];

    // Un doctor pertenece a una especialidad
    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    // Un doctor tiene muchos horarios de disponibilidad
    public function availabilities()
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    // Un doctor tiene muchas citas
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
}
}
