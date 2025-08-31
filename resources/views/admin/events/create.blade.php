<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">New Event</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.events.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="club_id" value="Club" />
                    <select id="club_id" name="club_id" class="block w-full border-gray-300 rounded-md">
                        @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="block w-full" required />
                </div>
                <div>
                    <x-input-label for="slug" value="Slug (optional)" />
                    <x-text-input id="slug" name="slug" type="text" class="block w-full" />
                </div>
                <div>
                    <x-input-label for="starts_at" value="Starts at" />
                    <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="block w-full" required />
                </div>
                <div>
                    <x-input-label for="ends_at" value="Ends at" />
                    <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="block w-full" />
                </div>
                <div>
                    <x-input-label for="location" value="Location" />
                    <x-text-input id="location" name="location" type="text" class="block w-full" />
                </div>
                <div>
                    <x-input-label for="capacity" value="Capacity" />
                    <x-text-input id="capacity" name="capacity" type="number" min="1" class="block w-full" />
                </div>
                <div>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_published" class="rounded border-gray-300">
                        <span class="ms-2">Published</span>
                    </label>
                </div>
                <div>
                    <x-input-label for="description" value="Description" />
                    <textarea id="description" name="description" rows="4" class="block w-full border-gray-300 rounded-md"></textarea>
                </div>
                <x-primary-button class="mt-4">Create</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>

