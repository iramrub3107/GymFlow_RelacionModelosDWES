@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">¡Hola, {{ Auth::user()->name }}!</h1>
            <p class="text-gray-500 mt-1">Listo para tus entrenamientos de esta semana.</p>
        </div>
        
        <div class="p-4 rounded-lg {{ Auth::user()->currentPlan ? 'bg-emerald-50 border border-emerald-200' : 'bg-amber-50 border border-amber-200' }}">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Membresía actual</p>
            @if(Auth::user()->currentPlan)
                <p class="text-lg font-black text-emerald-800">{{ Auth::user()->currentPlan->name }}</p>
                <p class="text-xs text-emerald-600 mt-0.5">Límite: {{ Auth::user()->currentPlan->class_limit_per_month }} clases / mes</p>
            @else
                <p class="text-lg font-black text-amber-800">Sin plan activo</p>
                <p class="text-xs text-amber-600 mt-0.5">Suscríbete ahora y podrás reservar clases.</p>
            @endif
        </div>
    </div>

    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-4">Mis Próximas clases reservadas</h2>
        @if(Auth::user()->classSessions->where('pivot.status', 'reserved')->isEmpty())
            <div class="bg-white p-8 text-center rounded-lg border border-dashed border-gray-300">
                <p class="text-gray-500">Aún no tienes ninguna reserva activa para esta semana.</p>
                <a href="{{ url('/sessions') }}" class="mt-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-md text-sm shadow-sm transition">Buscar Clases Disponibles</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(Auth::user()->classSessions->where('pivot.status', 'reserved') as $session)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 text-xs font-bold rounded-md uppercase">{{ $session->activity->name }}</span>
                                <span class="text-xs text-gray-400 font-medium">Reserva: {{ \Carbon\Carbon::parse($session->pivot->reserved_at)->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mt-3">{{ $session->room->name }}</h3>
                            <p class="text-sm text-gray-600 font-medium mt-1">Sede: {{ $session->room->branch->name }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $session->start_at->format('d/m \a \l\a\s H:i') }} - {{ $session->end_at->format('H:i') }} hs</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection