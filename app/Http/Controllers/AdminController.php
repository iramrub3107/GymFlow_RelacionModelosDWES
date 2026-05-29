<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Activity;
use App\Models\ClassSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Mostramos el panel de vista del administrador
    public function index()
    {
        // Traemos los datos clave del gimnasio para listarlos en el panel
        $users = User::orderBy('role')->orderBy('name')->get();
        $activities = Activity::all();
        $sessions = ClassSession::with(['activity', 'instructor'])->orderBy('start_at', 'desc')->get();

        return view('admin.dashboard', compact('users', 'activities', 'sessions'));
    }

    // Procesamos la creación de nuevos usuarios y profesores
    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,instructor,client'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return back()->with('success', "¡Usuario '{$data['name']}' registrado correctamente como " . ucfirst($data['role']) . "!");
    }
}