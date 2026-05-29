<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ClassSession;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    // Gestionamos el panel de control (el dashboard) dependiendo del rol del usuario que entre
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'client') {
            $reservations = $user->classSessions()
                ->where('reservations.status', 'reserved')
                ->with(['activity', 'room.branch', 'instructor'])
                ->get();

            return view('dashboard.client', compact('user', 'reservations'));
        }
        
        if ($user->role === 'instructor') {
            $sessions = ClassSession::with(['activity', 'room'])
                ->where('instructor_id', $user->id)
                ->orderBy('start_at', 'asc')
                ->get();

            return view('dashboard.instructor', compact('user', 'sessions'));
        }

        if ($user->role === 'admin') {
            $totalClassesToday = ClassSession::whereDate('start_at', today())->count();
            $totalRooms        = Room::count();
            $totalInstructors  = User::where('role', 'instructor')->count();
            $recentSessions = ClassSession::with(['activity', 'instructor', 'room'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            return view('dashboard.admin', compact(
                'user', 
                'totalClassesToday', 
                'totalRooms', 
                'totalInstructors', 
                'recentSessions'
            ));
        }

        // Si por alguna razón el usuario que entra no tiene ningún rol de los que hay, no deja entrar
        abort(403, 'No tienes un rol válido asignado para acceder al panel.');
    }
}