<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    //
    protected $table = "estudiantes";
    protected $fillable = [
        'user_id',
        'dni',
        'nombres',
        'apellidos',
        'telefono',
        'fecha_nacimiento',
        'carrera',
        'semestre',
        'promedio',
        'activo'];

    protected $casts = [
        'fecha_nacimiento'=> 'date',
        'promedio'=> 'decimal:2',
        'activo'=> 'boolean',
    ];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
