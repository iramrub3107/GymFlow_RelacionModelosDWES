@extends('layouts.app')

@section('content')
<div class="space-y-6">
    
    <div class="space-y-1">
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Horarios de clases</h1>
        <p class="text-sm text-gray-500">Reserva tu plaza al instante con un solo clic.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($sessions as $session)
            @php
                $maxCapacity = $session->capacity ?? ($session->room->capacity ?? 10);
                $isFull = $session->clients_count >= $maxCapacity;
            @endphp

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between space-y-4">
                
                <div>
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 font-extrabold text-[10px] uppercase tracking-wider rounded-md">
                            {{ $session->activity->name ?? 'Actividad' }}
                        </span>
                        <span class="text-xs font-bold {{ $isFull ? 'text-red-500' : 'text-gray-500' }}">
                            Plazas: {{ $session->clients_count }} / {{ $maxCapacity }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-1">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">
                            {{ $session->room->name ?? 'Sala Estándar' }}
                        </h3>
                        <p class="text-xs font-semibold text-gray-400 flex items-center gap-1">
                            Sede: {{ $session->room->branch->name ?? 'GymFlow Club' }}
                        </p>
                    </div>

                    <div class="mt-3">
                        <p class="text-xs font-medium text-gray-500">
                            Coach: <span class="font-bold text-gray-700">{{ $session->instructor->name ?? 'Profesor Asignado' }}</span>
                        </p>
                    </div>
                </div>

                <div class="space-y-4 pt-2">
                    <div class="bg-gray-50/50 rounded-xl p-3 flex items-center gap-4 border border-gray-100/50">
                        <div class="text-center bg-white border border-gray-100 px-3 py-1.5 rounded-lg shadow-2xs">
                            <span class="block text-[10px] font-black uppercase text-gray-400 tracking-wide leading-none">MAY</span>
                            <span class="block text-lg font-black text-gray-800 mt-0.5 leading-none">
                                {{ $session->start_at ? $session->start_at->format('d') : now()->format('d') }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-700">Horario</span>
                            <span class="block text-xs text-gray-500 mt-0.5">
                                {{ $session->start_at ? $session->start_at->format('H:i') : '00:00' }} - {{ $session->end_at ? $session->end_at->format('H:i') : '00:00' }} hs
                            </span>
                        </div>
                    </div>

                    @if($session->is_user_reserved > 0)
                        <button type="button" disabled 
                                class="w-full py-2.5 bg-emerald-50 text-emerald-600 text-xs font-extrabold uppercase tracking-wider rounded-xl cursor-not-allowed border border-emerald-200">
                            Ya estás inscrito
                        </button>
                    @elseif($isFull)
                        <button type="button" disabled 
                                class="w-full py-2.5 bg-gray-100 text-gray-400 text-xs font-extrabold uppercase tracking-wider rounded-xl cursor-not-allowed">
                            Aforo completo
                        </button>
                    @else
                        <form action="{{ url('/sessions/' . $session->id . '/reserve') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold uppercase tracking-wider rounded-xl transition shadow-xs hover:shadow-md cursor-pointer">
                                Reservar plaza
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full bg-white text-center py-12 rounded-2xl border border-gray-100 shadow-sm">
                <span class="text-3xl">🗓️</span>
                <p class="text-sm font-bold text-gray-800 mt-2">No hay sesiones disponibles en este momento</p>
                <p class="text-xs text-gray-400 mt-0.5">Vuelve a consultar más tarde para conocer la nueva parrilla horaria.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection