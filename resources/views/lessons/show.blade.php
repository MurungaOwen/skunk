<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-xs uppercase text-gray-500 tracking-wide">{{ $course->title }}</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $lesson->title }}</h2>
                <p class="text-sm text-gray-500">Module: {{ $lesson->module->title }}</p>
            </div>
            <div class="flex items-center space-x-2">
                @if($isCompleted)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Completed</span>
                @endif
                <a href="{{ route('courses.show', $course, absolute: false) }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold">Back to course</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="page-shell space-y-6">
            <div class="card overflow-hidden">
                <div class="p-6 text-slate-900 space-y-6">
                    @if($lesson->video_url)
                        <div class="aspect-video w-full rounded-xl overflow-hidden shadow border border-slate-100">
                            <iframe src="{{ $lesson->video_url }}" title="Lesson video" class="w-full h-full" allowfullscreen></iframe>
                        </div>
                    @endif

                    <div class="prose prose-indigo max-w-none">
                        {!! nl2br(e($lesson->content)) !!}
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="text-sm text-slate-600">
                        Mark this lesson as complete to track your progress.
                    </div>
                    @if(!$isCompleted)
                        <form action="{{ route('lessons.complete', [$course, $lesson], absolute: false) }}" method="POST">
                            @csrf
                            <x-primary-button>Mark Complete</x-primary-button>
                        </form>
                    @else
                        <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                            Completed at {{ optional($progress?->completed_at)->format('M j, Y g:i a') ?? 'now' }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
