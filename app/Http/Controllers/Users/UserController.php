<?php

namespace App\Http\Controllers\Users;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;


class UserController extends Controller
{
    public function show(Request $request)
    {

        return $request->user();
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'          => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255|nullable',
            'phone_number'  => 'sometimes|string|max:20',
            'email'         => 'sometimes|email|unique:users,email,' . $user->id,
            'gender'        => 'sometimes|in:M,F,O',
            'social_links'  => 'nullable|array',
            'social_links.*' => 'nullable|url|max:255',
            'birth_date'    => 'nullable|sometimes|date|before:today',
            'document'      => 'sometimes|string|max:50|unique:users,document,' . $user->id,
            'receive_newsletter'      => 'sometimes',

            // Ubicación como JSON (array con campos específicos)
            'ubication'                 => 'nullable|array',
            'ubication.state'           => 'nullable|string|max:255',
            'ubication.city'            => 'nullable|string|max:255',
            'ubication.municipality'    => 'nullable|string|max:255',
            'ubication.others'          => 'nullable|string|max:255',

            'document_type' => 'sometimes|string|max:50',
            'password'      => 'sometimes|string|min:8|confirmed',
        ], [
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'last_name.max' => 'El apellido no puede exceder 255 caracteres.',
            'phone_number.max' => 'El teléfono no puede exceder 20 caracteres.',
            'email.email' => 'Debe ingresar un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'gender.in' => 'El género debe ser M (masculino), F (femenino) o O (otro).',
            'birth_date.date' => 'La fecha de nacimiento no es válida.',
            'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'birth_date.null' => 'La fecha de nacimiento es obligatoria.',
            'document.max' => 'El documento no puede exceder 50 caracteres.',
            'document.unique' => 'Este documento ya está registrado.',
            'document_type.max' => 'El tipo de documento no puede exceder 50 caracteres.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos un número, una letra mayúscula y una letra minúscula.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'ubication.max' => 'La ubicación no puede exceder 255 caracteres.',
            'ubication.string' => 'La ubicación debe ser una cadena de texto.',
            'ubication.state' => 'El estado de la ubicación es obligatorio.',
            'ubication.city' => 'La ciudad de la ubicación es obligatoria.',
            'ubication.municipality' => 'El municipio de la ubicación es obligatorio.',
            'ubication.others' => 'El campo "otros" de la ubicación es obligatorio.',
            'social_links.array' => 'Los enlaces sociales deben ser un array.',
            'social_links.*.url' => 'Cada enlace social debe ser una URL válida.',
            'social_links.*.max' => 'Cada enlace social no puede exceder 255 caracteres.',
        ]);


        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Perfil de usuario actualizado correctamente.',
            'data'    => $user,
        ]);
    }


    public function destroy(Request $request)
    {
        $user = $request->user();
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cuenta de usuario eliminada correctamente.',
        ]);
    }


    public function userWithClasificados(Request $request, int $userId): JsonResponse
    {
        // 1. Validar que userId sea válido
        if (!is_numeric($userId) || $userId <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'El ID de usuario debe ser un número entero positivo.',
            ], 422);
        }

        // 2. Buscar el usuario y cargar solo los campos necesarios
        $user = User::select(['id', 'name', 'last_name', 'email','document_type','ubication','phone_number','created_at'])
            ->with([
                'clasificados' => function ($query) {
                    $query->select([
                        'id',
                        'user_id',
                        'title',
                        'description',
                        'ubication',
                        'slug',
                        'phone',
                        'social_links',
                        'date_start'
                    ])->where('state','approved')->with('categories:id,name');
                }
            ])->find($userId);

        // 3. Validar si no existe
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado.',
            ], 404);
        }

        // 4. Respuesta exitosa
        return response()->json([
            'status' => 'success',
            'message' => 'Usuario y clasificados obtenidos correctamente.',
            'data' => $user,
        ], 200);
    }


    public function updateNewsletter(Request $request): JsonResponse
{
    $user = $request->user();

    // Validación: solo aceptar true/false
    $validated = $request->validate([
        'receive_newsletter' => 'required|boolean',
    ], [
        'receive_newsletter.required' => 'El campo de suscripción al boletín es obligatorio.',
        'receive_newsletter.boolean' => 'El campo de suscripción debe ser verdadero o falso.',
    ]);

    // Actualizar el campo
    $user->update([
        'receive_newsletter' => $validated['receive_newsletter'],
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => $validated['receive_newsletter']
            ? 'Te has suscrito al boletín correctamente.'
            : 'Has cancelado tu suscripción al boletín.',
        'data'    => [
            'user_id' => $user->id,
            'receive_newsletter' => $user->receive_newsletter,
        ],
    ]);
}


}
