<?php

namespace App\Http\Controllers\Clasificados;

use App\Models\Plan;
use App\Models\User;
use App\Models\Clasificado;
use Illuminate\Http\Request;
use function Illuminate\Log\log;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ClasificadoController extends Controller
{
    // GET /api/clasificados
    public function index(Request $request): JsonResponse
    {
        $query = Clasificado::with(['user', 'photos']);



        // TODO
        // Filtros dinámicos
        if ($request->has('title')) {
            $query->where('title', 'LIKE', '%' . $request->get('title') . '%');
        }

        if ($request->has('description')) {
            $query->where('description', 'LIKE', '%' . $request->get('description') . '%');
        }


        if ($request->has('texto')) {
            $query->where('texto', 'LIKE', '%' . $request->get('texto') . '%');
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->get('user_id'));
        }

        if ($request->has('subcategory')) {
            // Si hay subcategory, se ignoran los demás
            $subcategory = $request->get('subcategory');

            $query->whereHas('categories', function ($q) use ($subcategory) {
                $q->where('slug', $subcategory);
            });

        } elseif ($request->has('category') || $request->has('categories')) {
            $categories = [];

            if ($request->filled('category')) {
                $categories[] = $request->get('category');
            }

            if ($request->filled('categories')) {
                $categories = array_merge(
                    $categories,
                    explode(',', $request->get('categories'))
                );
            }

            if (!empty($categories)) {
                $query->whereHas('categories', function ($q) use ($categories) {
                    $q->whereIn('slug', $categories);
                });
            }
        }

        // Ordenar por fecha de creación descendente
        $sort = $request->get('sort') ?? 'desc';

        $query->orderBy('created_at', $sort);

        // Paginación: por defecto 20 por página
        $perPage = $request->get('per_page', 10);

        $clasificados = $query->where('state','approved')->paginate($perPage);

        // Validaciones de existencia
        if ($clasificados->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se encontraron clasificados con los filtros proporcionados.',
                'data' => $clasificados,
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Lista de clasificados obtenida correctamente.',
            'data' => $clasificados,
        ]);
    }

    public function show(Request $request, ?string $slug = null)
    {
        if (!$slug) {
            Log::info('No slug provided');
            return response()->json(['message' => 'Slug not provided'], 404);
        }

        $clasificado = Clasificado::where('slug', $slug)
            ->with(['user', 'rejected', 'photos'])
            ->first();

        if (!$clasificado) {
            Log::info('Clasificado not found for slug: ' . $slug);
            return response()->json(['message' => 'Clasificado not found'], 404);
        }

        $token = $request->bearerToken();

        if ($token) {
            $user = Auth::guard('sanctum')->user();
            $clasificado['user_is_author'] = ($user && $user->id == $clasificado->user_id);
        }

        // Chequear si está aprobado
        if ($clasificado->state !== 'approved') {
            Log::info('Clasificado status: ' . $clasificado->status);

            if ($user && $clasificado['user_is_author']) {

                return response()->json($clasificado, 200);
            }

            return response()->json(['message' => 'Forbidden: You do not have permission to view this clasificado'], 404);
        }

        Log::info('Paso Clasificado status: ' . $clasificado->status);


        return response()->json($clasificado, 200);
    }



  public function myClasificados(Request $request): JsonResponse
{
    $user = $request->user();

    $clasificados = Clasificado::with([
        'categories' => function ($query) {
            $query->select('categories.id', 'categories.name', 'categories.slug', 'categories.parent_id');
        },
        'categories.children' => function ($query) {
            $query->select('categories.id', 'categories.name', 'categories.slug', 'categories.parent_id');
        },
        'plan' => function ($query) {
            $query->select('id', 'name', 'price', 'limit_words', 'number_of_ads', 'duration', 'features');
        },
            'appeal' => function ($query) {
                $query->select('id', 'clasificado_id', 'reason', 'status', 'created_at');
            },
        'rejected',
        'photos'
    ])
        ->where('user_id', $user->id)
        ->get()
        ->groupBy('state');

    return response()->json([
        'status' => 'success',
        'message' => 'Clasificados del usuario obtenidos correctamente.',
        'data' => $clasificados,
    ]);
}





    public function relacionadosRandom(Request $request, $slug)
    {
        try {
            // Buscar clasificado base
            $clasificado = Clasificado::where('slug', $slug)->first();

            if (!$clasificado) {
                return response()->json([
                    'success' => false,
                    'message' => 'El clasificado solicitado no existe.',
                    'data' => []
                ], 404);
            }

            // Construir query de relacionados
            $query = Clasificado::query()
                ->where('id', '!=', $clasificado->id)
                ->where(function ($q) use ($clasificado) {
                    // Coincidencia por categorías
                    if ($clasificado->categories->isNotEmpty()) {
                        $q->whereHas('categories', function ($catQuery) use ($clasificado) {
                            $catQuery->whereIn('categories.id', $clasificado->categories->pluck('id'));
                        });
                    }

                    // Coincidencia por ubicación
                    if (!empty($clasificado->ubication)) {
                        $q->orWhere('ubication', $clasificado->ubication);
                    }
                })
                ->where('state', 'approved') // solo aprobados
                ->inRandomOrder();

            $relacionados = $query->take(5)->get();

            if ($relacionados->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'No se encontraron clasificados relacionados.',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Clasificados relacionados encontrados.',
                'data' => $relacionados
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error inesperado.',
                'data'    => []
            ], 500);
        }
    }



    // POST /api/clasificados
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:5000',
                'categories' => 'required|array|min:1',
                'categories.*' => 'integer|exists:categories,id',
                'plan_id' => 'required|integer|exists:plans,id',
                'phone' => 'nullable|string|max:20',
                'social_links' => 'nullable|array',
                'social_links.*' => 'nullable|url|max:255',
                'social_links.youtube' => 'nullable|string|max:255',
                'ubication' => 'nullable|string|max:255',
                'images' => 'nullable|array|max:2|',
                'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            ], [
                'title.required' => 'El título es obligatorio.',
                'description.required' => 'La descripción es obligatoria.',
                'categories.required' => 'La categoría es obligatoria.',
                'categories.array' => 'Las categorías deben enviarse como un arreglo.',
                'categories.min' => 'Debe seleccionar al menos una categoría.',
                'categories.*.exists' => 'Una o más categorías seleccionadas no existen.',
                'plan_id.required' => 'El plan es obligatorio.',
                'plan_id.exists' => 'El plan seleccionado no existe.',
                'phone.max' => 'El teléfono no debe exceder los 20 caracteres.',
                'social_links.array' => 'Los enlaces sociales deben enviarse como un arreglo.',
                'social_links.*.url' => 'Cada enlace social debe ser una URL válida.',
                'social_links.*.max' => 'Cada enlace social no debe exceder los 255 caracteres.',
                'social_links.youtube.max' => 'El enlace de YouTube no debe exceder los 255 caracteres.',
                'ubication.max' => 'La ubicación no debe exceder los 255 caracteres.',
                'images.array' => 'Las imágenes deben enviarse como un arreglo.',
                'images.max' => 'No se pueden subir más de 2 imágenes.',
                'images.*.image' => 'Cada archivo debe ser una imagen.',
            ]);

            $user = $request->user();
            $plan = Plan::findOrFail($validated['plan_id']);

            // 🔹 Validación si es un plan FREE
            if ($plan->price == 0) {
                // Reset mensual automático
                if (!$user->last_free_reset || $user->last_free_reset->lt(now()->subMonth())) {
                    $user->update([
                        'limit_free_clasificados' => 3,
                        'last_free_reset' => now(),
                    ]);
                }

                // Verificar límite
                if ($user->limit_free_clasificados <= 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Has alcanzado tu límite de clasificados gratuitos este mes.',
                    ], 403);
                }

                // Descontar 1
                $user->decrement('limit_free_clasificados');
            }

            $duration = $plan->duration;

            $socialLinks = $validated['social_links'] ?? [];

            if (isset($socialLinks['youtube'])) {
                $socialLinks['youtube'] = $this->convertYoutubeLink($socialLinks['youtube']);
            }

            // Crear el clasificado
            $clasificado = Clasificado::create([
                'user_id' => $request->user()->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'plan_id' => $plan->id,
                'phone' => $validated['phone'],
                'duration' => $duration,
                'state' => 'pending',
                'social_links' => $socialLinks ?? null,
                'ubication' => $request->input('ubication') ?? null,
            ]);

            // Asociar categorías en la tabla pivote
            $clasificado->categories()->sync($validated['categories']);

             if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('clasificados', 'public');
                    $clasificado->photos()->create(['path' => $path]);
                }
            }


            // Cargar relación para devolver
            $clasificado->load(['categories', 'plan', 'photos']);


            return response()->json([
                'status' => 'success',
                'message' => 'Clasificado creado correctamente.',
                'notification' =>[
                    'title' => 'Tu publicación está en revisión',
                    'body' => 'El equipo de moderación revisará tu publicación en breve. Te notificaremos una vez que haya sido aprobada o si necesitamos más información.',
                    'type' => 'info',
                ],
                'data' => $clasificado,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error en la validación de datos.',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /*
    private function convertYoutubeLink(string $url): string
    {
        // Caso normal https://www.youtube.com/watch?v=abcd1234
        if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Caso short https://youtu.be/abcd1234
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Si no coincide, regreso el original
        return $url;
    }
    */
    public function userWithClasificados(int $userId): JsonResponse
{
    $user = User::with([
        'clasificados' => function ($query) {
            $query->with(['categories', 'plan', 'appeal', 'rejected', 'photos'])
                  ->orderBy('created_at', 'desc');
        }
    ])->find($userId);

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Usuario no encontrado',
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Usuario y clasificados obtenidos correctamente.',
        'data' => $user,
    ]);
}


}
