<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm text-gray-500">{{ $course->category ?? 'Course' }}</p>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">{{ $course->title }}</h2>
                <p class="text-sm text-gray-500">Instructor: <span class="font-medium text-gray-700">{{ $course->instructor->name ?? 'TBA' }}</span></p>
            </div>
            <div class="flex items-center space-x-3">
                @if($enrolled)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Enrolled</span>
                @endif
                @auth
                    @if(!$enrolled)
                        <form action="{{ route('courses.enroll', $course, absolute: false) }}" method="POST">
                            @csrf
                            <x-primary-button>Enroll Now</x-primary-button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login', absolute: false) }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold">Log in to enroll</a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="page-shell space-y-6">
            <div class="soft-section space-y-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center gap-2">
                            <p class="pill">Level: {{ $course->level }}</p>
                            @if($course->category)
                                <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-2 py-1 rounded">{{ $course->category }}</span>
                            @endif
                        </div>
                        <p class="text-lg font-semibold">What you'll learn</p>
                        <p class="muted">{{ $course->description }}</p>
                    </div>
                    <div class="flex-1">
                        @if($course->image_url)
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }} cover" class="rounded-xl w-full h-56 object-cover shadow-sm">
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3 text-sm text-slate-700">
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <p class="text-xs uppercase font-semibold text-indigo-700">Modules</p>
                        <p class="text-2xl font-bold text-indigo-900">{{ $course->modules->count() }}</p>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <p class="text-xs uppercase font-semibold text-indigo-700">Lessons</p>
                        <p class="text-2xl font-bold text-indigo-900">{{ $course->modules->flatMap->lessons->count() }}</p>
                    </div>
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <p class="text-xs uppercase font-semibold text-indigo-700">Access</p>
                        <p class="text-base text-indigo-900">Self-paced • mobile friendly</p>
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course content</h3>
                    <div class="space-y-4">
                        @forelse($course->modules as $module)
                            <div class="border border-slate-100 rounded-xl overflow-hidden">
                                <div class="bg-slate-50 px-4 py-3 flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $module->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $module->lessons->count() }} lesson(s)</p>
                                    </div>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    @foreach($module->lessons as $lesson)
                                        <div class="px-4 py-3 flex items-center justify-between">
                                            <div>
                                                <p class="font-medium text-slate-800">{{ $lesson->title }}</p>
                                                <p class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($lesson->content, 80) }}</p>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                @if($enrolled)
                                                    <a href="{{ route('lessons.show', [$course, $lesson], absolute: false) }}" class="secondary-cta">Start</a>
                                                @else
                                                    <span class="text-xs text-slate-400">Enroll to access</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">Content coming soon.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
