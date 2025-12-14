<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EstudianteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'dni'          => $this->dni,
            'nombres'         => $this->nombres,
            'apellidos'       => $this->apellidos,
            'nombre_completo' => $this->nombres . ' ' . $this->apellidos,
            'email'           => $this->email,
            'telefono'        => $this->telefono,
            'fecha_nacimiento'=> $this->fecha_nacimiento?->format('Y-m-d'),
            'edad'            => $this->fecha_nacimiento?->age,
            'carrera'         => $this->carrera,
            'semestre'        => $this->semestre,
            'promedio'        => $this->promedio,
            'activo'          => $this->activo,
            'estado'          => $this->activo ? 'Activo' : 'Inactivo',
            'creado'          => $this->created_at?->format('d/m/Y H:i'),
            'actualizado'     => $this->updated_at?->format('d/m/Y H:i'),
        ];
    }
}
