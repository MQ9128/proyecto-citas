<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'doctor_id',
        'user_id',
        'patient_name',
        'patient_email',
        'patient_phone',
        'start_datetime',
        'end_datetime',
        'status',
        'notes',
    ];

    // Crear UUID automático si no lo proporcionan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            if (empty($appointment->uuid)) {
                $appointment->uuid = (string) Str::uuid();
            }
        });
    }

    // Relación: 1 cita pertenece a 1 doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
}
}
