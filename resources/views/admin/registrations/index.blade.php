<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Registrations</h2></x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left"><th class="p-2">Event</th><th class="p-2">Name</th><th class="p-2">Email</th><th class="p-2">Status</th><th class="p-2">Actions</th></tr></thead>
                    <tbody>
                    @foreach($registrations as $r)
                        <tr class="border-t">
                            <td class="p-2">{{ $r->event->title }}</td>
                            <td class="p-2">{{ $r->name }}</td>
                            <td class="p-2">{{ $r->email }}</td>
                            <td class="p-2">{{ ucfirst($r->status) }}</td>
                            <td class="p-2 space-x-2">
                                <a href="{{ route('admin.registrations.edit', $r) }}" class="text-blue-700">Edit</a>
                                <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}" class="inline" onsubmit="return confirm('Delete registration?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $registrations->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

