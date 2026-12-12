<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Explore Courses') }}
            </h2>
            @auth
                <span class="text-sm text-gray-500">Welcome back, {{ auth()->user()->name }}!</span>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="page-shell space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700 rounded border border-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="soft-section space-y-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="pill">Featured learning paths</p>
                        <h3 class="section-title">Grow your skills like Coursera — fast</h3>
                        <p class="muted">Bite-sized lessons, progress tracking, and YouTube-powered videos so you can dive right in.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="#courses" class="primary-cta">Browse courses</a>
                        <a href="{{ route('profile.edit', absolute: false) }}" class="secondary-cta">Your profile</a>
                    </div>
                </div>
            </div>

            <div id="courses" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($courses as $course)
                    <div class="card overflow-hidden flex flex-col">
                        @if($course->image_url)
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }} cover" class="h-40 w-full object-cover">
                        @endif
                        <div class="p-6 flex-1 flex flex-col gap-3">
                            <div class="card-header">
                                <span class="pill">{{ $course->level }}</span>
                                @if($course->category)
                                    <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-2 py-1 rounded">{{ $course->category }}</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-semibold">{{ $course->title }}</h3>
                            <p class="muted line-clamp-3">{{ $course->description }}</p>
                            <div class="muted space-y-1 text-sm">
                                <p>Instructor: <span class="font-semibold text-slate-900">{{ $course->instructor->name ?? 'TBA' }}</span></p>
                                <p>Modules: {{ $course->modules_count }}</p>
                            </div>
                            <div class="mt-auto flex items-center gap-2 text-xs text-slate-500">
                                <span class="inline-flex items-center text-amber-500">★</span>
                                <span>Self-paced · Project friendly</span>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <a href="{{ route('courses.show', $course, absolute: false) }}" class="primary-cta w-full justify-center">View details</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center card border border-dashed border-slate-200 p-10 text-slate-500">
                        No courses yet. Stay tuned!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
