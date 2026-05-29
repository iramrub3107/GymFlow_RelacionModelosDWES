<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymFlow - Gestión de Gimnasio</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                <div class="flex gap-8 items-center">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-1 text-xl font-black text-indigo-600 tracking-tight">
                        <span>Gym<span class="text-gray-400 font-medium">Flow</span></span>
                    </a>

                    @auth
                        <div class="hidden md:flex items-center gap-2">
                            
                            <a href="{{ url('/dashboard') }}" 
                               class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                Mi panel
                            </a>

                            @if(Auth::user()->role === 'client')
                                <a href="{{ url('/sessions') }}" 
                                   class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('sessions') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                    Reservar clases
                                </a>
                                <a href="{{ url('/activities') }}" 
                                   class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('activities') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                    Actividades
                                </a>
                                <a href="{{ url('/checkin') }}" 
                                   class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('checkin') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                    Simular QR
                                </a>
                            @endif

                            @if(in_array(Auth::user()->role, ['instructor', 'admin']))
                                <a href="{{ url('/manage/sessions') }}" 
                                   class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('manage/sessions') ? 'bg-purple-50 text-purple-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                    Gestionar clases
                                </a>
                            @endif

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ url('/admin/users') }}" 
                                   class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->is('admin/users') ? 'bg-amber-50 text-amber-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition">
                                    Gestionar personal
                                </a>
                            @endif

                        </div>
                    @endauth
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <div class="flex items-center gap-3">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-bold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                            </div>
                            
                            <form action="{{ route('logout') }}" method="POST" class="m-0 inline">
                                @csrf
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition" title="Cerrar sesión">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-sm transition">
                            Iniciar Sesión
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl shadow-sm mb-4" role="alert">
                <p class="font-bold">¡Éxito!</p>
                <p class="text-sm mt-0.5">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-xl shadow-sm mb-4" role="alert">
                <p class="font-bold">Hubo un problema</p>
                <p class="text-sm mt-0.5">{{ session('error') ?? $errors->first() }}</p>
            </div>
        @endif
    </div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

</body>
</html>