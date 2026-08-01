<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Koma') }}</title>

    {{-- Tailwind CSS via CDN — no build step required --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine (bundled with Livewire) hides [x-cloak] once booted; this rule hides it before that --}}
    <style>[x-cloak] { display: none !important; }</style>

    {{-- Livewire styles --}}
    @livewireStyles

    @stack('styles')
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">

    {{-- Navigation principale --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center gap-4">

                {{-- Logo / nom de l'app --}}
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600 shrink-0">
                    {{ config('app.name', 'Koma') }}
                </a>

                {{-- Liens + recherche (desktop) --}}
                <div class="hidden md:flex items-center gap-4 flex-1 justify-end">
                    <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">Accueil</a>
                    <a href="{{ route('search', ['category' => 'anime']) }}" class="text-sm text-gray-600 hover:text-gray-900">Anime</a>
                    <a href="{{ route('search', ['category' => 'manga']) }}" class="text-sm text-gray-600 hover:text-gray-900">Manga</a>

                    @livewire('nav-search')

                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 shrink-0">
                            Ma Liste
                        </a>
                        <span class="text-sm text-gray-600 shrink-0">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 shrink-0">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 shrink-0">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded shrink-0 hover:bg-indigo-700">
                            Inscription
                        </a>
                    @endauth
                </div>

                {{-- Bouton menu mobile --}}
                <button
                    type="button"
                    x-on:click="mobileOpen = ! mobileOpen"
                    class="md:hidden text-gray-600 hover:text-gray-900"
                    aria-label="Ouvrir le menu"
                >
                    <svg x-show="! mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Menu mobile --}}
            <div x-show="mobileOpen" x-cloak class="md:hidden pb-4 flex flex-col gap-3">
                @livewire('nav-search')

                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">Accueil</a>
                <a href="{{ route('search', ['category' => 'anime']) }}" class="text-sm text-gray-600 hover:text-gray-900">Anime</a>
                <a href="{{ route('search', ['category' => 'manga']) }}" class="text-sm text-gray-600 hover:text-gray-900">Manga</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Ma Liste</a>
                    <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-gray-700">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Connexion</a>
                    <a href="{{ route('register') }}" class="text-sm text-indigo-600 font-medium">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Contenu principal --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Messages flash --}}
        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Livewire scripts --}}
    @livewireScripts

    @stack('scripts')
</body>
</html>
