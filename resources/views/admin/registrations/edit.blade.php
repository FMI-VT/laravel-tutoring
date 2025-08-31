<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Registration</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="text-sm text-gray-600">Event: <strong>{{ $registration->event->title }}</strong></div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="name" value="Name" />
                        <x-text-input id="name" name="name" type="text" class="block w-full" disabled value="{{ $registration->name }}" />
                    </div>
                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" class="block w-full" disabled value="{{ $registration->email }}" />
                    </div>
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="block w-full border-gray-300 rounded-md">
                        @foreach(['pending','confirmed','cancelled'] as $s)
                            <option value="{{ $s }}" @selected($registration->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="notes" value="Notes" />
                    <textarea id="notes" name="notes" rows="4" class="block w-full border-gray-300 rounded-md">{{ old('notes', $registration->notes) }}</textarea>
                </div>
                <x-primary-button class="mt-4">Save</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>

