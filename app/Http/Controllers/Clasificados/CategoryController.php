<?php

namespace App\Http\Controllers\Clasificados;

use App\Models\Category;
use Illuminate\Http\Request;
use Filament\Support\Assets\Js;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Casts\Json;
use Symfony\Component\HttpFoundation\JsonResponse;

class CategoryController extends Controller
{
    //GET /api/categories
public function index(): JsonResponse
{
    // Solo categorías raíz (sin padre) con sus subcategorías
    $categories = Category::whereNull('parent_id')
        ->with('children')
        ->get(['id', 'name', 'slug', 'parent_id']);

    return response()->json([
        'status' => 'success',
        'message' => 'Lista de categorías obtenida correctamente.',
        'data' => $categories,
    ]);
}

}
