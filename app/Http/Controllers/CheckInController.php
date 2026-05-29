<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Cambiamos JsonResponse por RedirectResponse
use Illuminate\Http\RedirectResponse; 
use App\Models\ClassSession;
use App\Models\Branch;
use App\Models\CheckIn;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckInController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // Primero validamos la información
        $data = $request->validate([
            'checkable_id' => ['required', 'integer'],
            'checkable_type' => ['required', 'string', 'in:class_session,branch'],
        ]);

        $user = $request->user();

        $modelMap = [
            'class_session' => ClassSession::class,
            'branch' => Branch::class,
        ];

        $modelClass = $modelMap[$data['checkable_type']];
        $checkable = $modelClass::findOrFail($data['checkable_id']);

        // Luego, la procesamos en la BD
        DB::transaction(function () use ($user, $checkable) {
            CheckIn::create([
                'user_id' => $user->id,
                'checkable_id' => $checkable->id,
                'checkable_type' => $checkable->getMorphClass(),
                'registered_at' => Carbon::now(),
            ]);

            if ($checkable instanceof ClassSession) {
                $user->classSessions()
                    ->where('class_session_id', $checkable->id)
                    ->updateExistingPivot($checkable->id, [
                        'status' => 'attended'
                    ]);
            }
        });

        // Redirecciona con un mensaje de éxito en el caso 
        // de que todo funcione correctamente
        return redirect()->back()->with('success', '¡Código QR escaneado! Acceso registrado correctamente en el sistema.');
    }
}
