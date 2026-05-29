@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Nuestras Actividades</h1>
        <p class="text-gray-500 mt-2">Explora las disciplinas disponibles y descubre por qué nuestros clientes nos eligen.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($activities as $activity)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition-shadow duration-300">
                <div class="p-6 flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="bg-indigo-100 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        
                        <div class="flex items-center">
                            @if($activity->average_rating)
                                <div class="flex text-amber-400 mr-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= round($activity->average_rating) ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-gray-500">{{ number_format($activity->average_rating, 1) }}</span>
                            @else
                                <span class="text-xs text-gray-300 font-medium italic">Sin reseñas</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $activity->activity_name ?? $activity->name }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $activity->description }}
                    </p>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <a href="{{ url('/sessions?activity_id=' . $activity->id) }}" class="flex items-center justify-center space-x-2 text-indigo-600 font-bold hover:text-indigo-800 transition">
                        <span>Ver horarios disponibles</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400">No hay actividades registradas en el sistema todavía.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection