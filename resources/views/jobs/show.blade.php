<x-layout>
    <x-slot:heading>
        Job Details
    </x-slot:heading>

    <a href="/jobs" class="text-blue-500 hover:underline">&larr; Back to Jobs</a>

    <div class="px-6 py-6 border border-gray-200 rounded-lg mt-6 bg-white shadow">
        <p class="text-sm text-gray-500">{{ $job->employer->name }}</p>
        <h2 class="font-bold text-lg">{{ $job->title }}</h2>
        <p class="mt-2">
            This job pays {{ $job->salary }} per year.
        </p>
        <p class="mt-2 text-gray-600">{{ $job->description }}</p>

        <div class="mt-4">
            @foreach($job->tags as $tag)
                <span class="bg-gray-200 text-gray-700 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded-full">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    <div class="mt-4">
        <a href="/jobs/{{ $job->id }}/edit"
           class="text-blue-600 hover:underline">Edit Job</a>
    </div>
</x-layout>
