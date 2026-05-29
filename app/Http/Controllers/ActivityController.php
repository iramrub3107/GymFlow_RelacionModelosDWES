<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $activities = Activity::withAvg('reviews', 'rating')->get();

        // Si la petición viniese de una consulta a una API o fuese un JSON, pasa por este condicional
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $activities
            ]);
        }

        // Si es un usuario normal navegando el sitio web:
        return view('activities.index', compact('activities'));
    }
}