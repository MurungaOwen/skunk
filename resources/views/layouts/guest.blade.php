<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Tailwind via CDN -->
        <script>
            window.tailwind = window.tailwind || {};
            window.tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Figtree"', 'Inter', 'system-ui', 'sans-serif'],
                        },
                        colors: {
                            brand: {
                                50: '#eef2ff',
                                100: '#e0e7ff',
                                500: '#4f46e5',
                                600: '#4338ca',
                                700: '#3730a3',
                            }
                        }
                    },
                },
            }
        </script>
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Shared styles to match the Coursera-inspired UI -->
        <style>
            :root {
                color: #0f172a;
            }

            body {
                background: radial-gradient(circle at 15% 20%, rgba(79, 70, 229, 0.08), transparent 35%),
                    radial-gradient(circle at 85% 10%, rgba(56, 189, 248, 0.08), transparent 30%),
                    linear-gradient(180deg, #f8fafc 0%, #eef2ff 50%, #f8fafc 100%);
                color: #0f172a;
            }

            .page-shell {
                max-width: 80rem;
                margin-left: auto;
                margin-right: auto;
                padding-left: 1rem;
                padding-right: 1rem;
            }

            @media (min-width: 640px) {
                .page-shell {
                    padding-left: 1.5rem;
                    padding-right: 1.5rem;
                }
            }

            @media (min-width: 1024px) {
                .page-shell {
                    padding-left: 2rem;
                    padding-right: 2rem;
                }
            }

            .glass-panel {
                background: rgba(255, 255, 255, 0.92);
                border: 1px solid #e2e8f0;
                border-radius: 1rem;
                box-shadow: 0 16px 40px -24px rgba(15, 23, 42, 0.45), 0 8px 24px -18px rgba(15, 23, 42, 0.35);
                backdrop-filter: blur(8px);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900">
        <div class="relative min-h-screen overflow-hidden">
            <div class="pointer-events-none absolute inset-0 opacity-70" aria-hidden="true">
                <div class="absolute -top-32 -left-24 h-72 w-72 rounded-full bg-indigo-200 blur-3xl"></div>
                <div class="absolute top-20 right-16 h-64 w-64 rounded-full bg-cyan-200 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/3 h-56 w-56 rounded-full bg-violet-100 blur-2xl"></div>
            </div>

            <div class="relative">
                @include('layouts.navigation')

                <main class="page-shell flex items-center justify-center py-10 sm:py-16">
                    <div class="w-full max-w-md">
                        <div class="glass-panel px-6 py-8 sm:px-8 sm:py-10">
                            <div class="flex flex-col items-center text-center mb-6">
                                <a href="{{ route('courses.index', absolute: false) }}" class="inline-flex items-center gap-3 text-indigo-700 font-semibold">
                                    <x-application-logo class="h-12 w-auto text-indigo-600" />
                                    <span class="hidden sm:inline text-lg">{{ config('app.name', 'Learning Platform') }}</span>
                                </a>
                                <p class="mt-3 text-sm text-slate-600">Unlock courses, modules, and guided lessons.</p>
                            </div>

                            {{ $slot }}
                        </div>

                        <p class="mt-6 text-center text-xs text-slate-500">
                            Use the seeded accounts: admin <strong>admin@example.com</strong>, student <strong>test@example.com</strong>, password <strong>password</strong>.
                        </p>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
