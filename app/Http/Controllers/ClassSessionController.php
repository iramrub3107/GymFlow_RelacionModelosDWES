<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class ClassSessionController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $userId = Auth::id();

        // Iniciamos la consulta cargando relaciones y contando las reservas totales de cada clase
        $query = ClassSession::with(['activity', 'room.branch', 'instructor'])
            ->withCount(['clients as clients_count' => function ($q) {
                $q->where('reservations.status', 'reserved');
            }]);

        // Miramos si el usuario con la sesión iniciada ya se ha registrado en la clase
        $query->select('*')->selectSub(
            Reservation::selectRaw('count(*)')
                ->whereColumn('class_session_id', 'class_sessions.id')
                ->where('user_id', $userId)
                ->where('status', 'reserved'),
            'is_user_reserved'
        );

        // Aplicamos filtros dinámicos si existen en la URL (por ejemplo, desde el catálogo)
        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->integer('activity_id'));
        }

        if ($request->filled('branch_id')) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('branch_id', $request->integer('branch_id'));
            });
        }

        // Traemos las clases de la semana
        $query->inWeek(now()->toDateString());

        $sessions = $query->get();

        // Soportamos tanto una vista como un JSON
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $sessions
            ]);
        }

        return view('sessions.index', compact('sessions'));
    }

    public function reserve(ClassSession $session)
    {
        $user = Auth::user();

        // Revisamos si ya hay una clase reservada para evitar que se duplique
        $alreadyReserved = $user->classSessions()
            ->where('class_session_id', $session->id)
            ->where('reservations.status', 'reserved')
            ->exists();

        if ($alreadyReserved) {
            return back()->with('error', 'Ya tienes una reserva activa para esta sesión de clase.');
        }

        // Contamos el aforo que habrá en la clase
        $currentReservations = $session->clients()
            ->where('reservations.status', 'reserved')
            ->count();

        // Determinamos capacidad límite
        $maxCapacity = $session->capacity ?? ($session->room->capacity ?? 10);

        if ($currentReservations >= $maxCapacity) {
            return back()->with('error', 'Lo sentimos, no quedan plazas disponibles para esta sesión (Aforo completo).');
        }

        // Usamos syncWithoutDetaching para blindar la inserción contra duplicados SQL de forma segura
        $user->classSessions()->syncWithoutDetaching([
            $session->id => [
                'status' => 'reserved',
                'reserved_at' => now(),
                'updated_at' => now() 
            ]
        ]);

        return redirect('/dashboard')->with('success', '¡Clase reservada con éxito! Ya aparece en tu panel personal.');
    }

    /**
     * Cancela la reserva eliminando el registro (detach) para liberar aforo y permitir re-inscripción.
     */
    public function cancel(ClassSession $session)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Verificamos si realmente el usuario está apuntado y activo en esta clase
        $hasReservation = $user->classSessions()
            ->where('class_session_id', $session->id)
            ->where('reservations.status', 'reserved')
            ->exists();

        if (!$hasReservation) {
            return back()->with('error', 'No se encontró ninguna reserva activa para esta clase.');
        }

        // 2. Eliminamos físicamente la relación de la tabla pivote 'reservations'
        // Esto soluciona el UniqueConstraintViolation y hace que desaparezca del Dashboard al instante
        $user->classSessions()->detach($session->id);

        return back()->with('success', 'Tu reserva ha sido cancelada correctamente y tu plaza ha sido liberada.');
    }
}