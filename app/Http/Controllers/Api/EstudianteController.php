<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Resources\EstudianteResource;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * GET /api/estudiantes
     * Listar todos los estudiantes
     */
    public function index()
    {
        $this->authorize('viewAny', Estudiante::class);
        
        $estudiantes = Estudiante::latest()->get();

        return response()->json([
            'message' => 'Listado de estudiantes',
            'total'   => $estudiantes->count(),
            'data'    => EstudianteResource::collection($estudiantes),
        ], 200);

        // Devuelve colección de estudiantes usando el Resource
        //return EstudianteResource::collection($estudiantes);

    }

    /**
     * POST /api/estudiantes
     * Crear estudiante
     */
    public function store(Request $request)
    {
        $this->authorize('create', Estudiante::class);
        
        $data = $request->validate([
            'dni'           => 'required|string|max:8|unique:estudiantes,dni',
            'nombres'          => 'required|string|max:255',
            'apellidos'        => 'required|string|max:255',
            'email'            => 'required|email|unique:estudiantes,email',
            'telefono'         => 'nullable|string|max:9',
            'fecha_nacimiento' => 'required|date',
            'carrera'          => 'required|string|max:255',
            'semestre'         => 'required|integer|min:1|max:12',
            'promedio'         => 'nullable|numeric|min:0|max:20',
            'activo'           => 'boolean',
        ]);

        $estudiante = Estudiante::create($data);



        return response()->json([
            'message'    => 'Estudiante creado correctamente',
            'estudiante' => new EstudianteResource($estudiante),
        ], 201);
    }

    /**
     * GET /api/estudiantes/{estudiante}
     * Mostrar un estudiante
     */
    public function show(Estudiante $estudiante)
    {
        $this->authorize('view', $estudiante);

        return response()->json([
            'message'    => 'Detalle de estudiante',
            'estudiante' => new EstudianteResource($estudiante),
        ], 200);
    }

    /**
     * PUT/PATCH /api/estudiantes/{estudiante}
     * Actualizar estudiante
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $this->authorize('update', $estudiante);
        
        $data = $request->validate([
            'dni'           => 'sometimes|string|max:8|unique:estudiantes,dni,' . $estudiante->id,
            'nombres'          => 'sometimes|string|max:255',
            'apellidos'        => 'sometimes|string|max:255',
            'email'            => 'sometimes|email|unique:estudiantes,email,' . $estudiante->id,
            'telefono'         => 'nullable|string|max:9',
            'fecha_nacimiento' => 'sometimes|date',
            'carrera'          => 'sometimes|string|max:255',
            'semestre'         => 'sometimes|integer|min:1|max:12',
            'promedio'         => 'nullable|numeric|min:0|max:20',
            'activo'           => 'sometimes|boolean',
        ]);

        $estudiante->update($data);

        return response()->json([
            'message'    => 'Estudiante actualizado correctamente',
            'estudiante' => new EstudianteResource($estudiante),
        ], 200);
    }

    /**
     * DELETE /api/estudiantes/{estudiante}
     * Eliminar estudiante
     */
    public function destroy(Estudiante $estudiante)
    {
        $this->authorize('delete', $estudiante);
        
        $estudiante->delete();

        return response()->json([
            'message' => 'Estudiante eliminado correctamente',
        ], 200);
    }
}
