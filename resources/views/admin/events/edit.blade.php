<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Event</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.events.update', $event) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="club_id" value="Club" />
                    <select id="club_id" name="club_id" class="block w-full border-gray-300 rounded-md">
                        @foreach($clubs as $club)
                            <option value="{{ $club->id }}" @selected($club->id === $event->club_id)>{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="block w-full" required value="{{ old('title', $event->title) }}" />
                </div>
                <div>
                    <x-input-label for="slug" value="Slug" />
                    <x-text-input id="slug" name="slug" type="text" class="block w-full" required value="{{ old('slug', $event->slug) }}" />
                </div>
                <div>
                    <x-input-label for="starts_at" value="Starts at" />
                    <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="block w-full" required value="{{ old('starts_at', optional($event->starts_at)->format('Y-m-d\TH:i')) }}" />
                </div>
                <div>
                    <x-input-label for="ends_at" value="Ends at" />
                    <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="block w-full" value="{{ old('ends_at', optional($event->ends_at)->format('Y-m-d\TH:i')) }}" />
                </div>
                <div>
                    <x-input-label for="location" value="Location" />
                    <x-text-input id="location" name="location" type="text" class="block w-full" value="{{ old('location', $event->location) }}" />
                </div>
                <div>
                    <x-input-label for="capacity" value="Capacity" />
                    <x-text-input id="capacity" name="capacity" type="number" min="1" class="block w-full" value="{{ old('capacity', $event->capacity) }}" />
                </div>
                <div>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_published" class="rounded border-gray-300" @checked($event->is_published)>
                        <span class="ms-2">Published</span>
                    </label>
                </div>
                <div>
                    <x-input-label for="description" value="Description" />
                    <textarea id="description" name="description" rows="4" class="block w-full border-gray-300 rounded-md">{{ old('description', $event->description) }}</textarea>
                </div>
                <x-primary-button class="mt-4">Save</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>

