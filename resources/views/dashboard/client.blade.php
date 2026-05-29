@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Cabecera de bienvenida -->
    <div class="border-b border-gray-200 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">¡Hola de nuevo, {{ $user->name }}!</h1>
        <p class="text-sm text-gray-500">Este es tu panel de control personal. Gestiona tus entrenamientos y asistencias reservadas.</p>
    </div>

    <!-- Sección de entrenamiento diario -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
            Mis clases reservadas
        </h2>
        
        @if(isset($reservations) && count($reservations) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($reservations as $session)
                    <div class="border border-gray-100 p-4 rounded-xl bg-gray-50/50 flex justify-between items-center hover:border-indigo-100 transition">
                        <div>
                            <p class="font-bold text-gray-900">{{ $session->activity->name }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $session->room->name }}, con el profe {{ $session->instructor->name }}
                            </p>
                        </div>
                        <div class="text-right font-mono text-sm text-indigo-600 font-bold bg-white px-3 py-1.5 rounded-lg border border-gray-100">
                            {{ \Carbon\Carbon::parse($session->start_at)->format('d/m H:i') }}
                        </div>
                        <form action="{{ route('sessions.cancel', $session->id) }}" method="POST" 
                            onsubmit="return confirm('¿Estás seguro de que deseas cancelar tu reserva para esta clase?');" class="mt-2 m-0">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-2 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-xl transition cursor-pointer text-center">
                                Cancelar reserva
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 bg-gray-50/50 rounded-xl border border-dashed border-gray-200">
                <p class="text-sm text-gray-400 italic">No tienes ninguna clase reservada para los próximos días.</p>
                <div class="mt-3">
                    <a href="{{ url('/sessions') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white font-bold text-xs rounded-xl hover:bg-indigo-700 transition">
                        Ver horarios disponibles
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection