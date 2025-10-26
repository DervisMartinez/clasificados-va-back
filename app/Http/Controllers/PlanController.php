<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    public function index(){
        $plans = Plan::all();
        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

    public function active():JsonResponse{
        $plans = Plan::where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

}
