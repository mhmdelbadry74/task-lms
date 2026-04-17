<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }} — Learn at your pace</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased">
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <span class="text-lg font-bold text-gray-900">{{ config('app.name') }}</span>
                <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">
                    <a href="{{ route('courses.index') }}" class="text-indigo-600 hover:text-indigo-500">Courses</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">Register</a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="grid gap-0 lg:grid-cols-2">
                    <div class="space-y-6 p-8 sm:p-12 lg:p-14">
                        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Mini LMS</p>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            Learn with structured courses, clear progress, and a simple student experience.
                        </h1>
                        <p class="text-lg leading-relaxed text-gray-600">
                            Browse the catalog, enroll when you are ready, follow lessons in order, and track your progress from your dashboard.
                        </p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a
                                href="{{ route('courses.index') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-sm transition hover:bg-indigo-500"
                            >
                                Browse courses
                            </a>
                            @guest
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-3 text-base font-semibold text-gray-700 transition hover:bg-gray-50"
                                >
                                    Sign in
                                </a>
                            @endguest
                        </div>
                    </div>
                    <div class="border-t border-gray-100 bg-gradient-to-br from-indigo-50 to-white p-8 sm:p-12 lg:border-s lg:border-t-0 lg:p-14">
                        <h2 class="text-lg font-semibold text-gray-900">What you can do</h2>
                        <ul class="mt-6 space-y-4 text-sm text-gray-600">
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">1</span>
                                <span><strong class="text-gray-900">Explore</strong> — filter and search courses; share links with filters preserved in the URL.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">2</span>
                                <span><strong class="text-gray-900">Enroll</strong> — create an account or sign in, then join courses in one click.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">3</span>
                                <span><strong class="text-gray-900">Study</strong> — watch lessons, mark them complete, and resume from your dashboard.</span>
                            </li>
                        </ul>
                        <p class="mt-8 text-xs text-gray-500">
                            Content team? Use the
                            <a href="{{ url('/admin') }}" class="font-medium text-indigo-600 hover:text-indigo-500">admin panel</a>
                            to manage courses and lessons.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="mx-auto max-w-6xl px-4 py-8 text-center text-sm text-gray-500 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </footer>
    </body>
</html>
