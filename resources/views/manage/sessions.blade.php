@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="border-b border-gray-200 pb-5">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Módulo Operativo de Gimnasio</h1>
        <p class="text-sm text-gray-500 mt-1">Alta de disciplinas, configuración de salas físicas y programación del calendario de clases.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-5 space-y-6">
            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                    Panel de altas e infraestructura
                </h2>

                <div class="space-y-6">
                    
                    <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                        <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-wide mb-3 flex items-center gap-1">
                            Programar clase
                        </h3>
                        <form action="{{ url('/manage/sessions') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Actividad / Disciplina</label>
                                <select name="activity_id" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-white outline-none focus:border-indigo-500">
                                    <option value="">Seleccione una actividad...</option>
                                    @foreach($activities as $act)
                                        <option value="{{ $act->id }}">{{ $act->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Profesor</label>
                                    <select name="instructor_id" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-white outline-none focus:border-indigo-500">
                                        @foreach($instructors as $inst)
                                            <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Aforo máximo</label>
                                    <input type="number" name="capacity" min="1" placeholder="Ej: 20" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-indigo-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Sala / Recinto</label>
                                <select name="room_id" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-white outline-none focus:border-indigo-500">
                                    <option value="">Seleccione una sala...</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">{{ $room->name }} (Sede: {{ $room->branch->name ?? 'Principal' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-3 bg-white p-3 rounded-xl border border-gray-100">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Hora de inicio de la clase</label>
                                    <input type="datetime-local" name="start_at" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Hora de cierre de la clase</label>
                                    <input type="datetime-local" name="end_at" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition">
                                Publicar turno en horarios
                            </button>
                        </form>
                    </div>
                @if(auth()->user()->role === 'admin')
                    <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                        <h3 class="text-sm font-bold text-emerald-600 uppercase tracking-wide mb-3 flex items-center gap-1">
                            Crear una actividad / disciplina
                        </h3>
                        <form action="{{ url('/manage/activities') }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <input type="text" name="name" placeholder="Nombre (Ej: CrossFit, Zumba, Pilates)" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <textarea name="description" rows="2" placeholder="Breve descripción del enfoque de la actividad..." required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-emerald-500"></textarea>
                            </div>
                            <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                                Guardar disciplina
                            </button>
                        </form>
                    </div>

                    <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                        <h3 class="text-sm font-bold text-purple-600 uppercase tracking-wide mb-3 flex items-center gap-1">
                            Dar de alta una sala
                        </h3>
                        <form action="{{ url('/manage/rooms') }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <input type="text" name="name" placeholder="Nombre de la Sala (Ej: Zona Box, Sala Spinning)" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-purple-500">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Sede del club</label>
                                <select name="branch_id" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-white outline-none focus:border-purple-500">
                                    @forelse($branches as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                                    @empty
                                        <option value="1">Sede Central Principal</option>
                                    @endforelse
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Capacidad máxima de la sala</label>
                                <input type="number" name="capacity" min="1" placeholder="Ej: 30 personas" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-purple-500">
                            </div>

                            <button type="submit" class="w-full py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                                Registrar sala
                            </button>
                        </form>
                    </div>
                @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-4">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                Parrilla horario 
            </h3>
            
            @forelse($sessions as $session)
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:border-indigo-100 transition-all">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-base font-bold text-gray-900">{{ $session->activity->name }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $session->capacity }} plazas
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">
                            Instructor: <span class="font-medium text-gray-800">{{ $session->instructor->name }}</span>
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $session->room->name ?? 'Sala' }} — {{ $session->room->branch->name ?? 'Principal' }}
                        </p>
                    </div>
                    
                    <div class="text-left sm:text-right bg-gray-50 sm:bg-transparent p-3 sm:p-0 rounded-xl w-full sm:w-auto font-mono">
                        <span class="block text-sm font-bold text-indigo-600">
                            📅 {{ \Carbon\Carbon::parse($session->start_at)->format('d/m/Y') }}
                        </span>
                        <span class="block text-xs font-semibold text-gray-500 mt-0.5">
                            ⏰ {{ \Carbon\Carbon::parse($session->start_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_at)->format('H:i') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 text-center py-12 rounded-2xl border border-dashed border-gray-200">
                    <p class="text-sm text-gray-500 italic">No hay clases programadas en el sistema todavía.</p>
                </div>
            @endforelse
        </div>
        
    </div>
</div>
@endsection