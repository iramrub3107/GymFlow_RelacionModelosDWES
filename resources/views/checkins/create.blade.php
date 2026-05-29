@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 mt-6">
    <div class="text-center mb-6">
        <div class="bg-indigo-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 20h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2m-4-8V4a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2h2m4 14h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2m-4 0H6a2 2 0 00-2 2v2a2 2 0 002 2h2"></path></svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Simulador de acceso mediante QR</h1>
        <p class="text-sm text-gray-500 mt-1">Emula el comportamiento del hardware del gimnasio</p>
    </div>

    <form action="{{ url('/checkin') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-gray-700">¿Qué tipo de código QR estás escaneando?</label>
            <select name="checkable_type" required class="mt-2 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="class_session">QR de la clase programada (Te marcará la asistencia automáticamente)</option>
                <option value="branch">QR de la puerta principal de la sede (Registro de acceso general)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">ID del elemento físico (Código QR)</label>
            <input type="number" name="checkable_id" required value="1" class="mt-2 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-4 rounded-lg shadow-sm transition flex items-center justify-center space-x-2">
            <span>Simular escaneo</span>
        </button>
    </form>
</div>
@endsection