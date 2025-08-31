<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">New Club</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('admin.clubs.store') }}" class="space-y-4">
                @csrf
                <x-input-label for="name" value="Name" />
                <x-text-input id="name" name="name" type="text" class="block w-full" required />

                <x-input-label for="slug" value="Slug (optional)" />
                <x-text-input id="slug" name="slug" type="text" class="block w-full" />

                <x-input-label for="contact_email" value="Contact Email" />
                <x-text-input id="contact_email" name="contact_email" type="email" class="block w-full" />

                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="4" class="block w-full border-gray-300 rounded-md"></textarea>

                <x-primary-button class="mt-4">Create</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>

