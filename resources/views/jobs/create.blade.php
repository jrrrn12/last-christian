<x-layout>
    <x-slot:heading>
        Create Job
    </x-slot:heading>

    <form method="POST" action="{{ route('jobs.store') }}">
        @csrf
        <div class="space-y-6 bg-white p-6 rounded shadow">
            <div>
                <label for="title" class="block text-sm font-medium">Title</label>
                <input type="text" name="title" id="title"
                       value="{{ old('title') }}"
                       class="w-full border px-3 py-2 rounded" required>
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="salary" class="block text-sm font-medium">Salary</label>
                <input type="text" name="salary" id="salary"
                       value="{{ old('salary') }}"
                       class="w-full border px-3 py-2 rounded" required>
                @error('salary')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2">Tags</label>
                @foreach($tags as $tag)
                    <label class="inline-flex items-center mr-4">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                        <span class="ml-1">{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('jobs.index') }}" class="text-gray-600">Cancel</a>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500">
                    Save
                </button>
            </div>
        </div>
    </form>
</x-layout>
