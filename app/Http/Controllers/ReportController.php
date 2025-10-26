<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Clasificado;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function store(Request $request, Clasificado $clasificado): JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $report = Report::create([
            'user_id' => $request->user()->id,
            'clasificado_id' => $clasificado->id,
            'reason' => $validated['reason'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Denuncia enviada correctamente',
            'report' => $report,
        ]);
    }

    public function index(): JsonResponse
    {
        // Solo admin/moderadores
        $reports = Report::with(['user', 'clasificado'])->latest()->get();

        return response()->json($reports);
    }

    public function update(Request $request, Report $report): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,dismissed',
        ]);

        $report->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 'success',
            'message' => 'Estado de la denuncia actualizado',
        ]);
    }
}
