<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Events</h2>
            <a href="{{ route('admin.events.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm">New Event</a>
        </div>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left"><th class="p-2">Title</th><th class="p-2">Club</th><th class="p-2">Start</th><th class="p-2">Published</th><th class="p-2">Actions</th></tr></thead>
                    <tbody>
                    @foreach($events as $event)
                        <tr class="border-t">
                            <td class="p-2">{{ $event->title }}</td>
                            <td class="p-2">{{ $event->club->name }}</td>
                            <td class="p-2">{{ optional($event->starts_at)->format('Y-m-d H:i') }}</td>
                            <td class="p-2">{{ $event->is_published ? 'Yes' : 'No' }}</td>
                            <td class="p-2 space-x-2">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-blue-700">Edit</a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Delete event?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $events->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

