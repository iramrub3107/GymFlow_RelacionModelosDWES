<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\Activity;
use App\Models\Room;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class ManageSessionController extends Controller
{
    public function index()
    {
        $sessions = ClassSession::with(['activity', 'room.branch', 'instructor'])->orderBy('start_at', 'asc')->get();
        $activities = Activity::all();
        $rooms = Room::with('branch')->get();
        $branches = class_exists(Branch::class) ? Branch::all() : [];
        $instructors = User::where('role', 'instructor')->orderBy('name')->get();

        return view('manage.sessions', compact('sessions', 'activities', 'rooms', 'instructors', 'branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'instructor_id' => ['required', 'exists:users,id'],
            'capacity' => ['required', 'integer', 'min:1'],
            'start_at' => ['required', 'date', 'after:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
        ]);

        ClassSession::create($data);
        return back()->with('success', '¡La sesión de clase ha sido calendarizada con éxito!');
    }

    // Con esta función guardamos las actividades
    public function storeActivity(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        Activity::create($data);
        return back()->with('success', '¡Nueva actividad/disciplina registrada correctamente!');
    }

    // Guardamos una nueva sala
    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'integer'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        Room::create($data);
        return back()->with('success', '¡Nueva sala/instalación añadida con éxito!');
    }
}