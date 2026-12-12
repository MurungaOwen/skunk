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

        <!-- Tailwind via CDN (per instructions) -->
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
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>

        <!-- Custom styles to match the Coursera-inspired UI -->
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

            h1, h2, h3, h4 {
                color: #0f172a;
                font-weight: 700;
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

            .card, .glass-panel {
                background: rgba(255, 255, 255, 0.9);
                border: 1px solid #e2e8f0;
                border-radius: 1rem;
                box-shadow: 0 16px 40px -24px rgba(15, 23, 42, 0.45), 0 8px 24px -18px rgba(15, 23, 42, 0.35);
                backdrop-filter: blur(8px);
            }

            .card-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
            }

            .soft-section {
                background: rgba(255, 255, 255, 0.92);
                border: 1px solid #e2e8f0;
                border-radius: 1rem;
                box-shadow: 0 12px 30px -16px rgba(15, 23, 42, 0.25), 0 6px 18px -12px rgba(15, 23, 42, 0.22);
                padding: 1.5rem;
            }

            @media (min-width: 768px) {
                .soft-section {
                    padding: 2rem;
                }
            }

            .section-title {
                font-size: 1.5rem;
                line-height: 2rem;
                font-weight: 700;
                color: #0f172a;
            }

            .muted {
                color: #475569;
                font-size: 0.95rem;
            }

            .pill {
                display: inline-flex;
                align-items: center;
                padding: 0.35rem 0.85rem;
                border-radius: 9999px;
                background: #eef2ff;
                color: #4338ca;
                font-weight: 700;
                font-size: 0.8rem;
            }

            .primary-cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.35rem;
                padding: 0.65rem 1.2rem;
                border-radius: 0.75rem;
                background: #4f46e5;
                color: #ffffff;
                font-weight: 700;
                box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2), 0 4px 6px -4px rgba(79, 70, 229, 0.25);
                transition: background-color 0.2s ease, transform 0.2s ease;
            }

            .primary-cta:hover {
                background: #4338ca;
            }

            .primary-cta:active {
                transform: translateY(1px);
            }

            .secondary-cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.6rem 1rem;
                border-radius: 0.75rem;
                background: #eef2ff;
                color: #4338ca;
                font-weight: 600;
                transition: background-color 0.2s ease;
            }

            .secondary-cta:hover {
                background: #e0e7ff;
            }

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 3;
                overflow: hidden;
            }

            .prose {
                color: #0f172a;
                max-width: 100%;
                line-height: 1.75;
            }

            .prose p {
                margin-bottom: 1em;
            }

            .prose h1, .prose h2, .prose h3 {
                font-weight: 700;
                margin-top: 1.5em;
                margin-bottom: 0.5em;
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

                <!-- Page Heading -->
                @isset($header)
                    <header class="relative isolate overflow-hidden">
                        <div class="page-shell py-8 sm:py-10">
                            <div class="glass-panel px-4 py-6 sm:px-6 sm:py-7">
                                {{ $header }}
                            </div>
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="page-shell pb-12 pt-6 sm:pb-16 sm:pt-10">
                    <div class="relative z-10">
                        {{ $slot }}
                    </div>
                </main>

                <footer class="border-t border-slate-200 bg-white/80 backdrop-blur">
                    <div class="page-shell py-6 text-sm text-slate-600 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div class="font-semibold text-slate-800">{{ config('app.name', 'Learning Platform') }}</div>
                        <div class="flex flex-wrap gap-4 text-slate-500">
                            <span>Curated courses, hands-on modules, and guided learning paths.</span>
                            <span class="hidden sm:inline">Built with Laravel &amp; Filament.</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>
