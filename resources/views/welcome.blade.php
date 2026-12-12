@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-12 lg:py-16 text-gray-900">
    <div class="grid lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-6">
            <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-blue-100 bg-white/10 px-3 py-1 rounded-full shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-300"></span>
                Learn without limits
            </p>
            <div class="space-y-4">
                <h1 class="text-3xl lg:text-4xl font-bold text-white leading-tight">
                    Build real-world skills with our curated courses, taught by industry pros.
                </h1>
                <p class="text-lg text-blue-50/80 max-w-2xl">
                    Join immersive programs with hands-on lessons, guided learning paths, and progress tracking. Start as a guest, log in to continue, and manage everything from a modern Filament admin.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('courses.index', absolute: false) }}" class="px-5 py-3 rounded-xl font-semibold bg-gradient-to-r from-cyan-400 via-blue-500 to-indigo-500 text-white shadow-lg shadow-blue-900/30 hover:translate-y-[-1px] transition transform">
                    Browse courses
                </a>
                @guest
                    <a href="{{ route('login', absolute: false) }}" class="px-5 py-3 rounded-xl font-semibold bg-white/90 text-blue-800 shadow hover:bg-white">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register', absolute: false) }}" class="px-5 py-3 rounded-xl font-semibold border border-white/50 text-white hover:bg-white/10">
                            Create account
                        </a>
                    @endif
                @else
                    <a href="{{ route('dashboard', absolute: false) }}" class="px-5 py-3 rounded-xl font-semibold bg-white/90 text-blue-800 shadow hover:bg-white">Go to dashboard</a>
                @endguest
            </div>
            <div class="flex flex-wrap gap-6 text-white/80">
                <div>
                    <p class="text-3xl font-bold">12</p>
                    <p class="text-sm">Curated courses</p>
                </div>
                <div>
                    <p class="text-3xl font-bold">48</p>
                    <p class="text-sm">Lessons & projects</p>
                </div>
                <div>
                    <p class="text-3xl font-bold">4</p>
                    <p class="text-sm">Expert instructors</p>
                </div>
            </div>
        </div>

        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-2xl border border-white/50 p-6 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center text-white font-bold">EL</div>
                <div>
                    <p class="text-sm text-blue-900/70 font-semibold">E-Learning Platform</p>
                    <p class="text-xl font-bold text-blue-900">{{ config('app.name', 'Laravel') }}</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-100">
                    <p class="text-sm font-semibold text-blue-800">Learning paths</p>
                    <p class="text-sm text-blue-800/80 mt-1">Enroll, resume lessons, and track completion with progress badges.</p>
                </div>
                <div class="p-4 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 border border-indigo-100">
                    <p class="text-sm font-semibold text-indigo-800">Filament admin</p>
                    <p class="text-sm text-indigo-800/80 mt-1">Manage courses, modules, lessons, users, enrollments, and progress.</p>
                </div>
                <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100">
                    <p class="text-sm font-semibold text-emerald-800">Team-ready UX</p>
                    <p class="text-sm text-emerald-800/80 mt-1">Beautiful navigation, responsive layouts, and secure auth flows.</p>
                </div>
                <div class="p-4 rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-100">
                    <p class="text-sm font-semibold text-amber-800">Seeded content</p>
                    <p class="text-sm text-amber-800/80 mt-1">Demo courses and sample users ready to explore immediately.</p>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-sm text-slate-700">
                <p class="font-semibold mb-2">Quick start credentials</p>
                <ul class="space-y-1">
                    <li><span class="font-medium">Admin:</span> admin@example.com / password</li>
                    <li><span class="font-medium">Student:</span> test@example.com / password</li>
                    <li><span class="font-medium">Instructors:</span> alex@demo.com, jamie@demo.com / password</li>
                </ul>
            </div>

            <div class="flex flex-wrap gap-3 text-sm text-blue-900/80">
                <a class="underline" href="{{ route('courses.index', absolute: false) }}">Explore the catalog</a>
                <a class="underline" href="{{ route('login', absolute: false) }}">Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection
