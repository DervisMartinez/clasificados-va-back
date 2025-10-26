<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Clasificado;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AppealController extends Controller
{
    public function store(Request $request, $clasificadoId): JsonResponse
    {
        try {
            // Buscar clasificado con Eloquent
            $clasificado = Clasificado::find($clasificadoId);

            if (!$clasificado) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Clasificado no encontrado.',
                ], 404);
            }

            // Validar que el clasificado esté rechazado
            if ($clasificado->state !== 'rejected') {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'El clasificado no está en estado rechazado.',
                ], 400);
            }

            // Verificar si ya existe una apelación para este clasificado
            $alreadyAppealed = Appeal::where('clasificado_id', $clasificado->id)->exists();
            if ($alreadyAppealed) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Ya existe una apelación para este clasificado.',
                ], 400);
            }

            // Validación de datos
            $validated = $request->validate([
                'reason' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:5000',
                'categories' => 'required|array|min:1',
                'categories.*' => 'integer|exists:categories,id',
                'social_links' => 'nullable|array',
                'social_links.*' => 'nullable|url|max:255',
            ], [
                'reason.required' => 'El motivo es obligatorio.',
                'title.required' => 'El título es obligatorio.',
                'description.required' => 'La descripción es obligatoria.',
                'categories.required' => 'La categoría es obligatoria.',
                'categories.array' => 'Las categorías deben enviarse como un arreglo.',
                'categories.min' => 'Debe seleccionar al menos una categoría.',
                'categories.*.exists' => 'Una o más categorías seleccionadas no existen.',
            ]);

            /*
            // Sobrescribir datos del clasificado rechazado
            $clasificado->update([
                'title'       => $validated['title'],
                'description' => $validated['description'],
                'social_links' => !empty($validated['social_links'])
                    ? json_encode($validated['social_links'])
                    : null,
            ]); */

            // Actualizar categorías
            //$clasificado->categories()->sync($validated['categories']);

            // Crear la apelación (solo motivo y estado pendiente)
            $appeal = Appeal::create([
                'reason'         => $validated['reason'],
                'clasificado_id' => $clasificado->id,
                'user_id'        => $request->user()->id,
                'status'         => 'pending',
                'title'         => $validated['title'],
                'description'   => $validated['description'],
                'phone'         => $request->user()->phone,
                'social_links'  => !empty($validated['social_links'])
                    ? json_encode($validated['social_links'])
                    : null,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Apelación registrada correctamente y datos del clasificado actualizados.',
                'data'    => [
                    'appeal' => $appeal,
                    //'clasificado' => $clasificado,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error al registrar la apelación.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function myAppeals(Request $request): JsonResponse
    {
        $appeals = Appeal::with('clasificado')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'status' => 'success',
            'message'=> 'Lista de apelaciones del usuario',
            'data' => $appeals,
        ]);
    }
}
