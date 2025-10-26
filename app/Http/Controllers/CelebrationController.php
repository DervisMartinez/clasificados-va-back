<?php

namespace App\Http\Controllers;

use App\Models\Celebration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CelebrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('image')->store('celebrations', 'public');

        $celebration = $request->user()->celebrations()->create([
            'type'        => 'birthday',
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image'       => $path,
            'expires_at'  => now()->addDay(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Felicitación creada correctamente.',
            'data'    => [
                'id'          => $celebration->id,
                'title'       => $celebration->title,
                'description' => $celebration->description,
                'image_url'   => Storage::url($celebration->image),
                'expires_at'  => $celebration->expires_at,
            ],
        ], 201);
    }

    public function index()
    {
        $celebrations = Celebration::active()
            ->with('user:id,name,last_name')
            ->select('id', 'user_id', 'title', 'description', 'image', 'expires_at', 'created_at')
            ->latest()
            ->paginate(10);

        // Transformar para devolver image_url
        $celebrations->getCollection()->transform(function ($celebration) {
            return [
                'id'          => $celebration->id,
                'user'        => $celebration->user,
                'title'       => $celebration->title,
                'description' => $celebration->description,
                'image_url'   => $celebration->image ? Storage::url($celebration->image) : null,
                'expires_at'  => $celebration->expires_at,
                'created_at'  => $celebration->created_at,
            ];
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Lista de felicitaciones públicas obtenida correctamente.',
            'data'    => $celebrations,
        ]);
    }
}
