<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Room;
use App\Models\Activity;
use App\Models\Plan;
use App\Models\ClassSession;
use App\Models\Subscription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sedes
        $branch = Branch::create(['name' => 'GymFlow Central', 'address' => 'Calle Principal 123', 'phone' => '123456789']);
        $room = Room::create(['branch_id' => $branch->id, 'name' => 'Sala 1', 'capacity' => 10]);

        // Actividades
        $activity = Activity::create(['name' => 'Yoga', 'description' => 'Clase de Yoga relajante']);

        // Planes
        $plan = Plan::create(['name' => 'Plan Estándar', 'price' => 29.99, 'duration_days' => 30, 'class_limit_per_month' => 10]);

        // Usuarios creados manualmente para tener de cada rol por defecto
        $instructor = User::create([
            'name' => 'Profesor Uno',
            'email' => 'profe@gymflow.com',
            'password' => Hash::make('password'),
            'role' => 'instructor'
        ]);

        $client = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@gymflow.com',
            'password' => Hash::make('password'),
            'role' => 'client'
        ]);

        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@gymflow.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        // Suscripción
        Subscription::create([
            'user_id' => $client->id,
            'plan_id' => $plan->id,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(30),
            'status' => 'active'
        ]);

        // Creamos sesiones para los próximos 3 días
        for ($i = 0; $i < 3; $i++) {
            ClassSession::create([
                'activity_id' => $activity->id,
                'room_id' => $room->id,
                'instructor_id' => $instructor->id,
                'start_at' => Carbon::now()->addDays($i)->hour(10)->minute(0),
                'end_at' => Carbon::now()->addDays($i)->hour(11)->minute(0),
            ]);
        }
    }
}
