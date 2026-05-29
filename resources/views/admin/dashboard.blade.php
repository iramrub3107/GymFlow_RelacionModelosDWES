@extends('layouts.app')

@section('content')
<div class="space-y-10">
    <div class="border-b border-gray-200 pb-5">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Panel de Control General</h1>
        <p class="text-sm text-gray-500 mt-1">Gestión global de usuarios, personal de entrenamiento y actividades de GymFlow.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Registrar Nuevo Perfil
            </h2>
            <form action="{{ url('/admin/users') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nombre completo</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Correo electrónico</label>
                    <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Contraseña</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Rol asignado</label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        <option value="client">Cliente</option>
                        <option value="instructor">Profesor</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition shadow-md shadow-indigo-600/10">
                    Crear nueva cuenta
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/70">
                <h2 class="text-base font-bold text-gray-900">Usuarios ya registrados</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/40">
                            <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Nombre</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Correo</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 text-center">Rol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900 text-sm">{{ $u->name }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $u->email }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider
                                        {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($u->role === 'instructor' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">Disciplinas vigentes</h3>
            <div class="space-y-3">
                @foreach($activities as $act)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <span class="text-sm font-semibold text-gray-800">{{ $act->activity_name ?? $act->name }}</span>
                        <span class="text-xs text-gray-400 max-w-[60%] truncate">{{ $act->description }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">Últimas sesiones planificadas</h3>
            <div class="space-y-3">
                @forelse($sessions->take(4) as $ses)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 text-sm flex justify-between items-center">
                        <div>
                            <span class="font-bold text-gray-900">{{ $ses->activity->activity_name ?? $ses->activity->name }}</span>
                            <span class="block text-xs text-gray-400">Profe: {{ $ses->instructor->name }}</span>
                        </div>
                        <span class="text-xs font-mono bg-white px-2 py-1 rounded-md border border-gray-100 text-gray-600">
                            {{ \Carbon\Carbon::parse($ses->start_at)->format('d/m H:i') }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 italic text-center py-4">Todavía no se ha creado ninguna sesión</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection