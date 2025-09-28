<x-layout>
    <x-slot:heading>
        Job Listings
    </x-slot:heading>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($jobs as $job)
        <div class="border border-gray-300 rounded-lg p-4 bg-white shadow">
            <div class="font-bold text-blue-600">{{ $job->employer->name ?? '—' }}</div>
            <div class="mt-2">
                <strong>{{ $job->title }}</strong> — {{ $job->salary }}
            </div>
            <div class="mt-2">
                @foreach($job->tags as $tag)
                <span class="bg-gray-200 text-gray-700 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded-full">
                    {{ $tag->name }}
                </span>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="{{ route('jobs.show', $job) }}" class="text-blue-500 hover:underline">View Details</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $jobs->links() }}
    </div>
</x-layout>
