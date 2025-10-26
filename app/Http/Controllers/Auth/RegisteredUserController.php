<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\BannedUser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
  public function store(Request $request): JsonResponse
{
    // Validación
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:50'],
        'last_name' => ['required_if:document_type,V,E','nullable','string', 'max:50'],
        'document' => ['required', 'string', 'regex:/^\d{6,20}$/', 'unique:users,document'],
        'document_type' => ['required', Rule::in(['V', 'E', 'G', 'J'])],
        'phone_number' => ['nullable', 'string', 'max:20'],
        'accept_terms' => ['required', 'boolean', 'in:1,true'],
            // Redes sociales como JSON (array de URLs)
        'social_links' => 'nullable|array',
        'social_links.*' => 'nullable|url|max:255',
        'gender' => ['nullable', Rule::in(['M', 'F', 'O'])],
            // Ubicación como JSON (array con campos específicos)
        'ubication'                 => 'nullable|array',
        'birth_date' => ['nullable', 'date', 'before:today'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ], [
        'name.required' => 'El nombre es obligatorio.',
        'document.required' => 'El documento es obligatorio ',
        'document_type.required' => 'El tipo de documento es obligatorio.',
        'document_type.in' => 'El tipo de documento debe ser V, E, G o J.',
        'phone_number.max' => 'El teléfono no puede exceder 20 caracteres.',
        'gender.in'        => 'El género debe ser M (masculino), F (femenino) o O (otro).',
        'birth_date.date'  => 'La fecha de nacimiento no es válida.',
        'birth_date.before'      => 'La fecha de nacimiento debe ser anterior a hoy.',
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'Debe ingresar un correo válido.',
        'email.unique' => 'Este correo ya está registrado.',
        'email.lowercase' => 'El correo electrónico debe estar en minúsculas.',
        'accept_terms.required' => 'Debe aceptar los términos y condiciones.',
        'accept_terms.in'       => 'Debe aceptar los términos y condiciones.',
        'ubication.string' => 'La ubicación debe ser una cadena de texto.',
        'password.required' => 'La contraseña es obligatoria.',
        'password.confirmed' => 'La confirmación de contraseña no coincide.',
        'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        'password.regex' => 'La contraseña debe contener al menos un número, una letra mayúscula y una letra minúscula.'
    ]);


    // Crear usuario
    $user = User::create([
        'name' => $validated['name'],
        'last_name' => $validated['last_name'],
        'document' => $validated['document'],
        'document_type' => $validated['document_type'],
        'phone_number'  => $validated['phone_number'] ?? null,
        'gender'        => $validated['gender'] ?? null,
        'birth_date'    => $validated['birth_date'] ?? null,
        'ubication'    => $validated['ubication'] ?? null,
        'social_links'  => $validated['social_links'] ?? null,
        'accept_terms' => $validated['accept_terms'],
        'email'         => strtolower($validated['email']),
        'password'      => $validated['password'], // se encripta con mutator, o usa Hash::make()
    ]);

    event(new Registered($user));

    // Generar token Sanctum
    $token = $user->createToken('auth_token')->plainTextToken;
    $user->tokens()->latest()->first()->update([
        'expires_at' => now()->addMinutes(60 * 24)
    ]);


    $minutes = $request->boolean('remember') ? 60 * 24 * 30 : 60 * 24;
    $isLocal = app()->environment('local');


    $cookie = cookie(
        'auth_token',
        $token,
        $minutes,
        '/', // path
        $isLocal ? null : '.radioamerica.com.ve', // domain
        true, // secure (solo HTTPS)
        true, // httpOnly
        false, // raw
        $isLocal ? 'Lax' : 'None' // sameSite
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Registro exitoso',
        'data' => [
            'user' => $user->only([
                'id', 'name', 'last_name', 'document', 'document_type',
                'phone_number', 'gender', 'birth_date', 'email', 'social_links', 'ubication', 'accept_terms',
            ]),
            'token' => $token,
        ],
    ], 201)->withCookie($cookie);
}

}
