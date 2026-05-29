@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-200 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">Agenda de instructor: {{ $user->name }}</h1>
        <p class="text-sm text-gray-500">Aquí tienes tu planificación de clases asignadas y el control del aforo para tus sesiones.</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Próximas clases a impartir</h2>
            <a href="{{ route('manage.sessions') }}" class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-xl hover:bg-indigo-100 transition">
                Gestionar calendario
            </a>
        </div>
        
        @if(isset($sessions) && $sessions->count() > 0)
            <div class="space-y-3">
                @foreach($sessions as $session)
                    <div class="p-4 rounded-xl border border-indigo-50/60 bg-indigo-50/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="block text-base font-bold text-gray-900">{{ $session->activity->name }}</span>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs font-medium text-gray-500">
                                <span class="flex items-center gap-1">{{ $session->room->name }}</span>
                                <span class="flex items-center gap-1">Aforo máximo: {{ $session->capacity }} alumnos</span>
                            </div>
                        </div>
                        
                        <div class="bg-white px-4 py-2 rounded-xl border border-indigo-100 font-mono text-center shadow-sm min-w-[140px]">
                            <span class="block text-sm font-bold text-indigo-600">
                                {{ \Carbon\Carbon::parse($session->start_at)->format('d/m/Y') }}
                            </span>
                            <span class="block text-xs font-medium text-gray-500 mt-0.5">
                                {{ \Carbon\Carbon::parse($session->start_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_at)->format('H:i') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                <p class="text-sm text-gray-400 italic">No tienes clases asignadas a tu nombre en este momento.</p>
            </div>
        @endif
    </div>
</div>
@endsection