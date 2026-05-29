@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Cabecera de bienvenida -->
    <div class="border-b border-gray-200 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">Panel de control de dirección</h1>
        <p class="text-sm text-gray-500">Resumen operativo general de la infraestructura y planificación de actividades del club.</p>
    </div>

    <!-- Cuadro de mandos métrico rápido (KPIs) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Clases en el sistema</p>
            <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $totalClassesToday }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Salas de entrenamiento</p>
            <p class="text-3xl font-extrabold text-purple-600 mt-1">{{ $totalRooms }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Instructores activos</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalInstructors }}</p>
        </div>
    </div>

    <!-- Monitor de últimas incorporaciones / sesiones al calendario -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                Registro reciente de sesiones
            </h2>
            <a href="{{ route('manage.sessions') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                Ir al panel operativo
            </a>
        </div>
        
        <div class="divide-y divide-gray-100">
            @forelse($recentSessions as $session)
                <div class="py-3.5 flex justify-between items-center text-sm">
                    <div>
                        <span class="font-bold text-gray-800">{{ $session->activity->name }}</span> 
                        <span class="text-gray-400 text-xs mx-1">con el profesor</span> 
                        <span class="font-semibold text-gray-600">{{ $session->instructor->name }}</span>
                        <span class="text-gray-400 text-xs ml-2">({{ $session->room->name ?? 'Sin sala' }})</span>
                    </div>
                    <span class="text-xs font-mono bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-100 text-gray-500 font-bold">
                        {{ \Carbon\Carbon::parse($session->start_at)->format('d/m H:i') }}
                    </span>
                </div>
            @empty
                <div class="py-4 text-center text-sm text-gray-400 italic">
                    No se han configurado sesiones de clase todavía en este gimnasio.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection