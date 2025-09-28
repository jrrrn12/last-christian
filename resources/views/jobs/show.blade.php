<x-layout>
    <x-slot:heading>
        Job Details
    </x-slot:heading>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('jobs.index') }}" class="text-blue-500 hover:underline">&larr; Back to Jobs</a>

    <div class="px-6 py-6 border border-gray-200 rounded-lg mt-6 bg-white shadow">
        <p class="text-sm text-gray-500">{{ $job->employer->name ?? '—' }}</p>
        <h2 class="font-bold text-lg mt-1">{{ $job->title }}</h2>
        <p class="mt-2">
            This job pays {{ $job->salary }} per year.
        </p>
        @if(!empty($job->description))
        <p class="mt-2 text-gray-600">{{ $job->description }}</p>
        @endif

        <div class="mt-4">
            @foreach($job->tags as $tag)
                <span class="bg-gray-200 text-gray-700 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded-full">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    <div class="mt-4 flex gap-4">
        <a href="{{ route('jobs.edit', $job) }}" class="text-blue-600 hover:underline">Edit Job</a>
        <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:underline">Delete Job</button>
        </form>
    </div>
</x-layout>
