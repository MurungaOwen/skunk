@php
    use Illuminate\Support\Str;

    $user = Auth::user();
    $enrollments = $user->enrollments()->with(['course.modules.lessons'])->get();
    $activeCourses = $enrollments->where('status', 'active')->count();
    $completedLessons = $user->progresses()->where('completed', true)->count();
    $inProgressLessons = $user->progresses()->where('completed', false)->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm text-slate-500">Welcome back,</p>
                <h2 class="text-2xl font-bold text-slate-900 leading-tight">{{ $user->name }}</h2>
            </div>
            <a href="{{ route('courses.index', absolute: false) }}" class="primary-cta hidden sm:inline-flex items-center gap-2">
                <span>Browse courses</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8">
        <div class="soft-section">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="card relative overflow-hidden">
                    <div class="absolute right-3 top-3 inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">Learning</div>
                    <div class="text-3xl font-bold text-slate-900">{{ $activeCourses }}</div>
                    <p class="mt-1 text-sm text-slate-500">Active courses</p>
                </div>
                <div class="card relative overflow-hidden">
                    <div class="absolute right-3 top-3 inline-flex items-center gap-2 rounded-full bg-emerald-50 text-emerald-700 px-3 py-1 text-xs font-semibold">Completed</div>
                    <div class="text-3xl font-bold text-slate-900">{{ $completedLessons }}</div>
                    <p class="mt-1 text-sm text-slate-500">Lessons completed</p>
                </div>
                <div class="card relative overflow-hidden">
                    <div class="absolute right-3 top-3 inline-flex items-center gap-2 rounded-full bg-amber-50 text-amber-700 px-3 py-1 text-xs font-semibold">In progress</div>
                    <div class="text-3xl font-bold text-slate-900">{{ $inProgressLessons }}</div>
                    <p class="mt-1 text-sm text-slate-500">Lessons underway</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-4">
                <div class="card">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Your learning</p>
                            <h3 class="text-lg font-semibold text-slate-900">Enrolled courses</h3>
                        </div>
                        <a href="{{ route('courses.index', absolute: false) }}" class="secondary-button hidden sm:inline-flex">Explore more</a>
                    </div>

                    @if($enrollments->isEmpty())
                        <p class="text-slate-500">You haven't joined any courses yet. Browse the catalog to start learning.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($enrollments->take(4) as $enrollment)
                                <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-slate-50/80 border border-slate-100">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="pill">{{ $enrollment->status === 'active' ? 'Active' : ucfirst($enrollment->status) }}</span>
                                            @if($enrollment->course?->category)
                                                <span class="pill text-indigo-700 bg-indigo-50 border-indigo-100">{{ $enrollment->course->category }}</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('courses.show', ['course' => $enrollment->course], absolute: false) }}" class="text-base font-semibold text-slate-900 hover:text-indigo-700">
                                            {{ $enrollment->course?->title }}
                                        </a>
                                        <p class="text-sm text-slate-600 line-clamp-2">{{ Str::limit($enrollment->course?->description, 110) }}</p>
                                    </div>
                                    <div class="text-right text-sm text-slate-500 whitespace-nowrap">
                                        @php
                                            $lessonCount = $enrollment->course?->modules->flatMap(fn($m) => $m->lessons)->count() ?? 0;
                                        @endphp
                                        <div class="font-semibold text-slate-900">{{ $lessonCount }}</div>
                                        <div>Lessons</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <div class="card">
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">Quick actions</h3>
                    <div class="space-y-2">
                        <a href="{{ route('courses.index', absolute: false) }}" class="primary-cta w-full text-center justify-center inline-flex items-center gap-2">Keep learning</a>
                        <a href="{{ route('profile.edit', absolute: false) }}" class="secondary-button w-full justify-center inline-flex">Update profile</a>
                        @if($user->isAdmin())
                            <a href="{{ url('/admin', [], secure: request()->isSecure()) }}" class="secondary-button w-full justify-center inline-flex">Open admin dashboard</a>
                        @endif
                    </div>
                </div>
                <div class="card bg-gradient-to-br from-indigo-600 via-indigo-500 to-cyan-500 text-white shadow-xl">
                    <h3 class="text-lg font-semibold">Keep the momentum</h3>
                    <p class="mt-1 text-sm text-indigo-50">Finish one lesson today to unlock your next achievement.</p>
                    <div class="mt-4 inline-flex items-center gap-2 bg-white/15 border border-white/20 rounded-full px-3 py-2 text-sm font-semibold">
                        <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span>{{ $inProgressLessons > 0 ? 'You have lessons in progress' : 'Start a new lesson now' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
